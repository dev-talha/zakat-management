<?php

namespace App\Services;

use App\Models\Collection;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SSLCommerzService
{
    protected string $storeId;
    protected string $storePassword;
    protected string $apiDomain;
    protected bool $isSandbox;

    public function __construct()
    {
        // 1. Check Super Admin Setting from Database first, fallback to .env/config
        $dbSandbox = Setting::getValue('payment', 'ssl_sandbox_mode', null);
        if ($dbSandbox === null) {
            $dbSandbox = Setting::getValue('payment', 'sandbox_mode', null);
        }
        $this->isSandbox = $dbSandbox !== null ? (bool) $dbSandbox : (bool) config('sslcommerz.sandbox', true);

        $dbStoreId = Setting::getValue('payment', 'ssl_store_id');
        $this->storeId = ! empty($dbStoreId) ? trim($dbStoreId) : config('sslcommerz.store_id', 'testbox');

        $dbStorePass = Setting::getValue('payment', 'ssl_store_password');
        $this->storePassword = ! empty($dbStorePass) ? trim($dbStorePass) : config('sslcommerz.store_password', 'qwerty');

        $this->apiDomain = $this->isSandbox
            ? 'https://sandbox.sslcommerz.com'
            : 'https://securepay.sslcommerz.com';
    }

    /**
     * Initiate payment session with SSLCommerz.
     *
     * @param Collection $collection
     * @param string $payerName
     * @param string $payerMobile
     * @param string|null $payerEmail
     * @return array
     * @throws \Exception
     */
    public function initiatePayment(Collection $collection, string $payerName, string $payerMobile, ?string $payerEmail = null): array
    {
        $initUrl = $this->apiDomain . '/gwprocess/v4/api.php';

        $postData = [
            'store_id'         => $this->storeId,
            'store_passwd'     => $this->storePassword,
            'total_amount'     => (float) $collection->amount,
            'currency'         => $collection->currency ?? 'BDT',
            'tran_id'          => (string) $collection->receipt_no,
            'success_url'      => route('payment.sslcommerz.success'),
            'fail_url'         => route('payment.sslcommerz.fail'),
            'cancel_url'       => route('payment.sslcommerz.cancel'),
            'ipn_url'          => route('payment.sslcommerz.ipn'),

            // Customer details
            'cus_name'         => $payerName ?: 'Zakat Donor',
            'cus_email'        => $payerEmail ?: 'donor@zakat.abutalha.com.bd',
            'cus_phone'        => $payerMobile ?: '01700000000',
            'cus_add1'         => 'Bogura, Rajshahi',
            'cus_city'         => 'Bogura',
            'cus_state'        => 'Rajshahi',
            'cus_postcode'     => '5800',
            'cus_country'      => 'Bangladesh',

            // Shipment & Product details
            'shipping_method'  => 'NO',
            'num_of_item'      => 1,
            'product_name'     => 'Zakat Contribution (' . strtoupper($collection->fund_type ?? 'zakat') . ')',
            'product_category' => 'Charitable Donation',
            'product_profile'  => 'non-physical-goods',
        ];

        Log::info('SSLCommerz Initiating payment', [
            'receipt_no' => $collection->receipt_no,
            'amount' => $collection->amount,
            'is_sandbox' => $this->isSandbox,
            'store_id' => $this->storeId,
            'api_domain' => $this->apiDomain,
        ]);

        try {
            $response = Http::asForm()
                ->connectTimeout(6)
                ->timeout(20)
                ->post($initUrl, $postData);

            if (! $response->successful()) {
                Log::error('SSLCommerz HTTP error on initiate', ['body' => $response->body()]);
                throw new \Exception('Failed to communicate with SSLCommerz gateway (HTTP ' . $response->status() . ')');
            }

            $result = $response->json();
            Log::info('SSLCommerz Initiate Response', ['status' => $result['status'] ?? 'UNKNOWN']);

            if (isset($result['status']) && $result['status'] === 'SUCCESS' && ! empty($result['GatewayPageURL'])) {
                return [
                    'success'      => true,
                    'redirect_url' => $result['GatewayPageURL'],
                    'session_key'  => $result['sessionkey'] ?? null,
                ];
            }

            $failedReason = $result['failedreason'] ?? 'SSLCommerz session creation failed.';
            Log::error('SSLCommerz initiate unsuccessful', ['reason' => $failedReason, 'response' => $result]);
            throw new \Exception($failedReason);
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('SSLCommerz connection error: ' . $e->getMessage());
            $msg = $this->isSandbox
                ? 'SSLCommerz Sandbox Server is currently down or unreachable. Please try again later or use bKash Checkout instead. (SSLCommerz স্যান্ডবক্স সার্ভারটি এই মুহূর্তে ডাউন রয়েছে।)'
                : 'Unable to connect to SSLCommerz payment gateway right now. Please try again in a moment.';
            throw new \Exception($msg);
        } catch (\Throwable $e) {
            Log::error('SSLCommerz initiation exception: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Validate transaction with SSLCommerz Order Validation API.
     *
     * @param string $valId
     * @return array
     */
    public function validatePayment(string $valId): array
    {
        $validateUrl = $this->apiDomain . '/validator/api/validationserverAPI.php';

        try {
            $response = Http::timeout(25)->get($validateUrl, [
                'val_id'       => $valId,
                'store_id'     => $this->storeId,
                'store_passwd' => $this->storePassword,
                'v'            => 1,
                'format'       => 'json',
            ]);

            if ($response->successful()) {
                $data = $response->json();
                Log::info('SSLCommerz Validation Response', ['val_id' => $valId, 'status' => $data['status'] ?? 'UNKNOWN']);
                return $data ?? [];
            }

            Log::error('SSLCommerz validation HTTP failed', ['status' => $response->status(), 'body' => $response->body()]);
            return ['status' => 'FAILED'];
        } catch (\Throwable $e) {
            Log::error('SSLCommerz validate exception: ' . $e->getMessage());
            return ['status' => 'FAILED', 'error' => $e->getMessage()];
        }
    }

    /**
     * Check if currently in sandbox mode.
     */
    public function isSandbox(): bool
    {
        return $this->isSandbox;
    }

    public function getStoreId(): string
    {
        return $this->storeId;
    }
}
