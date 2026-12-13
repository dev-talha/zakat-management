<?php

namespace App\Services;

use App\Models\Beneficiary;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Bangladesh Government Social Safety Net / DSS Allowance Lookup Service.
 *
 * Supports dual drivers:
 *  - 'api': Calls an external BD Gov / DSS MIS REST API by NID when available.
 *  - 'mock': Deterministic academic simulator for demonstrating how NID-linked
 *            government allowances (বয়স্ক ভাতা, বিধবা ভাতা, প্রতিবন্ধী ভাতা, VGD)
 *            are surfaced alongside Zakat applications.
 */
class GovAllowanceService
{
    protected string $driver;
    protected string $apiUrl;
    protected string $apiKey;

    public function __construct()
    {
        $this->driver = (string) (Setting::getValue('gov_allowance', 'driver') ?: config('gov_allowance.driver', 'mock'));
        $this->apiUrl = (string) (Setting::getValue('gov_allowance', 'api_url') ?: config('gov_allowance.api_url', ''));
        $this->apiKey = (string) (Setting::getValue('gov_allowance', 'api_key') ?: config('gov_allowance.api_key', ''));
    }

    public function getDriver(): string
    {
        return $this->driver;
    }

    /**
     * Look up active BD Government allowances for a given NID and optionally persist to Beneficiary.
     */
    public function checkAndSave(Beneficiary $beneficiary): array
    {
        $nid = trim((string) ($beneficiary->nid ?? ''));
        if ($nid === '') {
            return [
                'status'     => 'no_nid',
                'driver'     => $this->driver,
                'allowances' => [],
                'total_bdt'  => 0,
                'checked_at' => now()->toIso8601String(),
            ];
        }

        $result = $this->driver === 'api' && $this->apiUrl !== ''
            ? $this->fetchFromGovApi($nid)
            : $this->simulateGovLookup($nid, $beneficiary);

        $beneficiary->update([
            'gov_allowances_json'      => $result,
            'gov_allowance_checked_at' => now(),
        ]);

        return $result;
    }

    protected function fetchFromGovApi(string $nid): array
    {
        try {
            $req = Http::timeout((int) config('gov_allowance.timeout', 10))
                ->acceptJson();

            if ($this->apiKey !== '') {
                $req = $req->withToken($this->apiKey);
            }

            $response = $req->post($this->apiUrl, ['nid' => $nid]);

            if (! $response->successful()) {
                Log::warning('GovAllowanceService API non-200', ['status' => $response->status()]);
                return [
                    'status'     => 'api_error',
                    'driver'     => 'api',
                    'allowances' => [],
                    'total_bdt'  => 0,
                    'message'    => 'Gov API returned HTTP ' . $response->status(),
                    'checked_at' => now()->toIso8601String(),
                ];
            }

            $data = $response->json() ?? [];
            $allowances = $data['allowances'] ?? $data['data'] ?? [];
            $total = collect($allowances)->sum(fn ($a) => (float) ($a['monthly_amount_bdt'] ?? 0));

            return [
                'status'     => count($allowances) > 0 ? 'found' : 'none',
                'driver'     => 'api',
                'allowances' => $allowances,
                'total_bdt'  => $total,
                'checked_at' => now()->toIso8601String(),
            ];
        } catch (\Throwable $e) {
            Log::error('GovAllowanceService API exception: ' . $e->getMessage());
            return [
                'status'     => 'api_unreachable',
                'driver'     => 'api',
                'allowances' => [],
                'total_bdt'  => 0,
                'message'    => 'External Gov Allowance API unreachable.',
                'checked_at' => now()->toIso8601String(),
            ];
        }
    }

    /**
     * Deterministic academic demo lookup based on NID digits & beneficiary profile.
     */
    protected function simulateGovLookup(string $nid, Beneficiary $beneficiary): array
    {
        $digits = preg_replace('/\D/', '', $nid);
        $lastDigit = $digits !== '' ? (int) substr($digits, -1) : 0;

        $allowances = [];

        if ($beneficiary->disability_flag) {
            $allowances[] = [
                'program_en'         => 'Disability Allowance',
                'program_bn'         => 'অসচ্ছল প্রতিবন্ধী ভাতা',
                'ministry'           => 'Department of Social Services (DSS)',
                'monthly_amount_bdt' => 850,
                'status'             => 'Active',
                'payment_cycle'      => 'Quarterly (G2P / bKash)',
            ];
        } elseif ($lastDigit % 3 === 1) {
            $allowances[] = [
                'program_en'         => 'Old Age Allowance',
                'program_bn'         => 'বয়স্ক ভাতা',
                'ministry'           => 'Department of Social Services (DSS)',
                'monthly_amount_bdt' => 600,
                'status'             => 'Active',
                'payment_cycle'      => 'Quarterly (G2P)',
            ];
        } elseif ($lastDigit % 5 === 0) {
            $allowances[] = [
                'program_en'         => 'Widow & Deserted Women Allowance',
                'program_bn'         => 'বিধবা ও স্বামী নিগৃহীতা ভাতা',
                'ministry'           => 'Department of Social Services (DSS)',
                'monthly_amount_bdt' => 550,
                'status'             => 'Active',
                'payment_cycle'      => 'Quarterly (G2P)',
            ];
        } elseif ($lastDigit === 8) {
            $allowances[] = [
                'program_en'         => 'VWB / Vulnerable Women Benefit (Food Aid)',
                'program_bn'         => 'ভিজিডি / ভালনারেবল উইমেন বেনিফিট',
                'ministry'           => 'Ministry of Women and Children Affairs',
                'monthly_amount_bdt' => 1200,
                'status'             => 'Active',
                'payment_cycle'      => 'Monthly (30 kg Rice Equivalent)',
            ];
        }

        $total = collect($allowances)->sum('monthly_amount_bdt');

        return [
            'status'     => count($allowances) > 0 ? 'found' : 'none',
            'driver'     => 'mock',
            'allowances' => $allowances,
            'total_bdt'  => $total,
            'checked_at' => now()->toIso8601String(),
        ];
    }
}
