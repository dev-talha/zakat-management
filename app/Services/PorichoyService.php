<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Optional Porichoy.gov.bd NID Verification Service.
 * Controlled via Super Admin Settings (group: 'porichoy') or .env.
 */
class PorichoyService
{
    protected bool $enabled;
    protected bool $sandbox;
    protected string $apiUrl;
    protected string $apiKey;

    public function __construct()
    {
        $dbEnabled = Setting::getValue('porichoy', 'enabled', null);
        $this->enabled = $dbEnabled !== null ? (bool) $dbEnabled : (bool) config('porichoy.enabled', false);

        $dbSandbox = Setting::getValue('porichoy', 'sandbox', null);
        $this->sandbox = $dbSandbox !== null ? (bool) $dbSandbox : (bool) config('porichoy.sandbox', true);

        $this->apiUrl = (string) (Setting::getValue('porichoy', 'api_url') ?: config('porichoy.api_url'));
        $this->apiKey = (string) (Setting::getValue('porichoy', 'api_key') ?: config('porichoy.api_key', ''));
    }

    public function isEnabled(): bool
    {
        return $this->enabled;
    }

    public function verifyNid(string $nid, ?string $dob = null): array
    {
        if (! $this->enabled) {
            return [
                'status'   => 'disabled',
                'verified' => false,
                'message'  => 'Porichoy.gov.bd NID verification is currently disabled (optional).',
            ];
        }

        $digits = preg_replace('/\D/', '', $nid);
        $validLength = in_array(strlen($digits), [10, 13, 17], true);

        if ($this->sandbox || $this->apiKey === '') {
            return [
                'status'   => $validLength ? 'verified' : 'invalid_format',
                'driver'   => 'sandbox',
                'verified' => $validLength,
                'nid'      => $digits,
                'message'  => $validLength
                    ? 'NID format verified in Porichoy Sandbox mode.'
                    : 'Invalid BD NID length (expected 10, 13, or 17 digits).',
            ];
        }

        try {
            $response = Http::timeout((int) config('porichoy.timeout', 10))
                ->withHeaders(['x-api-key' => $this->apiKey])
                ->acceptJson()
                ->post($this->apiUrl, array_filter([
                    'nidNumber'   => $digits,
                    'dateOfBirth' => $dob,
                ]));

            if (! $response->successful()) {
                return [
                    'status'   => 'api_error',
                    'driver'   => 'live',
                    'verified' => false,
                    'message'  => 'Porichoy API returned HTTP ' . $response->status(),
                ];
            }

            $data = $response->json() ?? [];
            $passed = (bool) ($data['passKyc'] ?? $data['status'] === 'YES');

            return [
                'status'   => $passed ? 'verified' : 'mismatch',
                'driver'   => 'live',
                'verified' => $passed,
                'data'     => $data,
            ];
        } catch (\Throwable $e) {
            Log::error('PorichoyService API exception: ' . $e->getMessage());
            return [
                'status'   => 'api_unreachable',
                'driver'   => 'live',
                'verified' => false,
                'message'  => 'Porichoy API is currently unreachable.',
            ];
        }
    }
}
