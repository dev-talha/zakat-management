<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class BkashService
{
    protected string $baseUrl;
    protected string $username;
    protected string $password;
    protected string $appKey;
    protected string $appSecret;
    protected bool $isSandbox;

    public function __construct()
    {
        // 1. Check Super Admin Setting from Database first, fallback to .env/config
        $dbSandbox = Setting::getValue('payment', 'bkash_sandbox_mode', null);
        if ($dbSandbox === null) {
            $dbSandbox = Setting::getValue('payment', 'sandbox_mode', null);
        }
        $this->isSandbox = $dbSandbox !== null ? (bool) $dbSandbox : (bool) config('bkash.sandbox', true);

        $this->baseUrl = $this->isSandbox
            ? 'https://tokenized.sandbox.bka.sh/v1.2.0-beta'
            : 'https://tokenized.pay.bka.sh/v1.2.0-beta';

        $dbUsername = Setting::getValue('payment', 'bkash_username');
        $this->username = ! empty($dbUsername) ? trim($dbUsername) : (string) config('bkash.username');

        $dbPassword = Setting::getValue('payment', 'bkash_password');
        $this->password = ! empty($dbPassword) ? trim($dbPassword) : (string) config('bkash.password');

        $dbAppKey = Setting::getValue('payment', 'bkash_app_key');
        $this->appKey = ! empty($dbAppKey) ? trim($dbAppKey) : (string) config('bkash.app_key');

        $dbAppSecret = Setting::getValue('payment', 'bkash_app_secret');
        $this->appSecret = ! empty($dbAppSecret) ? trim($dbAppSecret) : (string) config('bkash.app_secret');
    }

    /**
     * Get or generate bKash id_token
     */
    public function grantToken()
    {
        $cacheKey = 'bkash_id_token_' . md5($this->appKey . $this->username);
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        $response = Http::withHeaders([
            'username' => $this->username,
            'password' => $this->password,
            'app_key'  => $this->appKey,
        ])->post("{$this->baseUrl}/tokenized/checkout/token/grant", [
            'app_key'    => $this->appKey,
            'app_secret' => $this->appSecret,
        ]);

        if ($response->successful() && isset($response['id_token'])) {
            // Token expires in 3600 seconds (1 hour). We cache it for 55 minutes.
            Cache::put($cacheKey, $response['id_token'], now()->addMinutes(55));
            return $response['id_token'];
        }

        Log::error('bKash grantToken failed', ['body' => $response->body()]);
        throw new \Exception('Failed to generate bKash token: ' . $response->body());
    }

    /**
     * Create a payment intent
     */
    public function createPayment(float $amount, string $invoiceNo)
    {
        $idToken = $this->grantToken();

        $response = Http::withHeaders([
            'Authorization' => $idToken,
            'X-APP-Key'     => $this->appKey,
        ])->post("{$this->baseUrl}/tokenized/checkout/create", [
            'mode'                  => '0011',
            'payerReference'        => ' ',
            'callbackURL'           => route('payment.bkash.callback'),
            'amount'                => $amount,
            'currency'              => 'BDT',
            'intent'                => 'sale',
            'merchantInvoiceNumber' => $invoiceNo,
        ]);

        if ($response->successful() && isset($response['bkashURL'])) {
            return $response->json();
        }

        Log::error('bKash createPayment failed', ['body' => $response->body()]);
        throw new \Exception('Failed to create bKash payment: ' . $response->body());
    }

    /**
     * Execute the payment after callback
     */
    public function executePayment(string $paymentId)
    {
        $idToken = $this->grantToken();

        $response = Http::withHeaders([
            'Authorization' => $idToken,
            'X-APP-Key'     => $this->appKey,
        ])->post("{$this->baseUrl}/tokenized/checkout/execute", [
            'paymentID' => $paymentId,
        ]);

        if ($response->successful()) {
            return $response->json();
        }

        Log::error('bKash executePayment failed', ['body' => $response->body()]);
        throw new \Exception('Failed to execute bKash payment: ' . $response->body());
    }

    public function isSandbox(): bool
    {
        return $this->isSandbox;
    }
}
