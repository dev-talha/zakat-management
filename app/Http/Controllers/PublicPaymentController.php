<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\Donor;
use App\Models\Organization;
use App\Models\Volunteer;
use App\Services\BkashService;
use App\Services\SSLCommerzService;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PublicPaymentController extends Controller
{
    /**
     * Show the Zakat payment page.
     */
    public function show(Request $request)
    {
        $amount    = $request->query('amount', null);
        $refCode   = $request->query('ref', session('referral_code'));
        $refType   = $request->query('rtype', session('referral_type'));
        $refName   = session('referral_name');

        // Resolve referral name from DB if coming from direct URL
        if ($refCode && !$refName) {
            if ($refType === 'org') {
                $org = Organization::where('referral_code', $refCode)->value('name_en');
                $refName = $org;
            } elseif ($refType === 'volunteer') {
                $vol = Volunteer::where('referral_code', $refCode)->value('name_en');
                $refName = $vol;
            }
        }

        $sslSandbox   = app(SSLCommerzService::class)->isSandbox();
        $bkashSandbox = app(BkashService::class)->isSandbox();

        return view('public.payment.zakat', compact('amount', 'refCode', 'refType', 'refName', 'sslSandbox', 'bkashSandbox'));
    }

    /**
     * Process the Zakat payment (store collection record & dispatch gateway).
     */
    public function process(Request $request)
    {
        $request->validate([
            'amount'          => 'required|numeric|min:100',
            'payment_gateway' => 'required|in:bkash,sslcommerz,nagad,rocket,bank',
            'payer_name'      => 'required|string|max:255',
            'payer_mobile'    => 'required|string|max:20',
        ]);

        try {
            // Get or create donor
            $user  = Auth::user();
            $donor = null;
            if ($user) {
                $donor = Donor::firstOrCreate(
                    ['user_id' => $user->id],
                    ['donor_type' => 'individual', 'display_name' => $user->name, 'kyc_status' => 'pending']
                );
            }

            $gateway = $request->payment_gateway;
            $isHostedGateway = in_array($gateway, ['bkash', 'sslcommerz']);
            $txnId = strtoupper($gateway) . '-' . date('YmdHis') . '-' . rand(1000, 9999);

            // Create collection record with retry on unique collision
            $collection = null;
            $maxAttempts = 5;
            $attempt = 0;

            while ($attempt < $maxAttempts && ! $collection) {
                $attempt++;
                try {
                    $receiptNo = Collection::generateReceiptNo();
                    $collection = Collection::create([
                        'receipt_no'             => $receiptNo,
                        'donor_id'               => $donor?->id,
                        'fund_type'              => $request->fund_type ?? 'zakat',
                        'source_channel'         => 'online',
                        'amount'                 => (float) $request->amount,
                        'currency'               => 'BDT',
                        'is_anonymous'           => $request->filled('anonymous'),
                        'status'                 => $isHostedGateway ? 'pending' : 'completed',
                        'notes'                  => 'Online payment via ' . strtoupper($gateway),
                        'referral_code'          => $request->referral_code,
                        'referral_type'          => $request->referral_type,
                        'payment_gateway'        => $gateway,
                        'gateway_transaction_id' => $isHostedGateway ? null : $txnId,
                        'payment_status'         => $isHostedGateway ? 'pending' : 'paid',
                    ]);
                } catch (UniqueConstraintViolationException $e) {
                    if ($attempt >= $maxAttempts) {
                        throw $e;
                    }
                    usleep(50000); // 50ms jitter before next attempt
                }
            }

            // 1. SSLCommerz Gateway Dispatch
            if ($gateway === 'sslcommerz') {
                $sslService = app(SSLCommerzService::class);
                $payerEmail = $user?->email ?? null;
                $initResult = $sslService->initiatePayment($collection, $request->payer_name, $request->payer_mobile, $payerEmail);

                if (! empty($initResult['redirect_url'])) {
                    return redirect($initResult['redirect_url']);
                }

                throw new \Exception('Failed to obtain SSLCommerz checkout URL.');
            }

            // 2. bKash Gateway Dispatch
            if ($gateway === 'bkash') {
                $bkashService = app(BkashService::class);
                $paymentResult = $bkashService->createPayment($request->amount, $collection->receipt_no);

                if (isset($paymentResult['bkashURL'])) {
                    return redirect($paymentResult['bkashURL']);
                }

                throw new \Exception($paymentResult['statusMessage'] ?? 'bKash session generation failed.');
            }

            // 3. Fallback / Mock payment method (manual bank/mfs)
            $this->attributeReferralCredit($collection);
            session()->forget(['referral_code', 'referral_type', 'referral_name']);

            return redirect()->route('payment.success', ['receipt' => $collection->receipt_no])
                ->with('success', 'Zakat payment recorded successfully! জাযাকাল্লাহু খাইরান!');

        } catch (\Throwable $e) {
            Log::error('PublicPaymentController@process error: ' . $e->getMessage(), [
                'exception' => $e,
                'request' => $request->except(['_token']),
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * SSLCommerz Success Callback (POST from gateway)
     */
    public function sslcommerzSuccess(Request $request)
    {
        Log::info('SSLCommerz Success Callback received', $request->all());

        $tranId = $request->input('tran_id');
        $valId  = $request->input('val_id');

        if (! $tranId || ! $valId) {
            return redirect()->route('payment.show')->with('error', 'Invalid SSLCommerz response parameters.');
        }

        $collection = Collection::where('receipt_no', $tranId)->first();
        if (! $collection) {
            return redirect()->route('payment.show')->with('error', 'Payment transaction not found for receipt: ' . $tranId);
        }

        try {
            $sslService = app(SSLCommerzService::class);
            $validation = $sslService->validatePayment($valId);

            $status = strtoupper($validation['status'] ?? '');
            if (in_array($status, ['VALID', 'VALIDATED'])) {
                $collection->update([
                    'status'                 => 'completed',
                    'payment_status'         => 'paid',
                    'gateway_transaction_id' => $validation['bank_tran_id'] ?? $valId,
                    'notes'                  => 'Paid via SSLCommerz (' . ($validation['card_type'] ?? 'Cards/MFS') . ')',
                ]);

                $this->attributeReferralCredit($collection);
                session()->forget(['referral_code', 'referral_type', 'referral_name']);

                return redirect()->route('payment.success', ['receipt' => $collection->receipt_no])
                    ->with('success', 'Payment of ৳' . number_format($collection->amount) . ' completed successfully via SSLCommerz! জাযাকাল্লাহু খাইরান!');
            }

            Log::warning('SSLCommerz validation failed', ['status' => $status, 'validation' => $validation]);
            return redirect()->route('payment.show')->with('error', 'SSLCommerz payment validation failed. Status: ' . $status);
        } catch (\Throwable $e) {
            Log::error('SSLCommerz success handling exception: ' . $e->getMessage());
            return redirect()->route('payment.show')->with('error', 'Error verifying SSLCommerz payment: ' . $e->getMessage());
        }
    }

    /**
     * SSLCommerz Failure Callback (POST)
     */
    public function sslcommerzFail(Request $request)
    {
        Log::warning('SSLCommerz Payment Failed', $request->all());
        $tranId = $request->input('tran_id');
        if ($tranId) {
            Collection::where('receipt_no', $tranId)->where('payment_status', 'pending')->update([
                'status'         => 'failed',
                'payment_status' => 'failed',
            ]);
        }
        return redirect()->route('payment.show')->with('error', 'Payment failed or declined by bank. Please try again.');
    }

    /**
     * SSLCommerz Cancel Callback (POST)
     */
    public function sslcommerzCancel(Request $request)
    {
        Log::info('SSLCommerz Payment Cancelled by user', $request->all());
        $tranId = $request->input('tran_id');
        if ($tranId) {
            Collection::where('receipt_no', $tranId)->where('payment_status', 'pending')->update([
                'status'         => 'cancelled',
                'payment_status' => 'cancelled',
            ]);
        }
        return redirect()->route('payment.show')->with('warning', 'You have cancelled the payment session.');
    }

    /**
     * SSLCommerz IPN (Instant Payment Notification) Webhook
     */
    public function sslcommerzIpn(Request $request)
    {
        Log::info('SSLCommerz IPN triggered', $request->all());
        $tranId = $request->input('tran_id');
        $valId  = $request->input('val_id');

        if ($tranId && $valId) {
            $collection = Collection::where('receipt_no', $tranId)->where('payment_status', 'pending')->first();
            if ($collection) {
                $sslService = app(SSLCommerzService::class);
                $validation = $sslService->validatePayment($valId);
                if (in_array(strtoupper($validation['status'] ?? ''), ['VALID', 'VALIDATED'])) {
                    $collection->update([
                        'status'                 => 'completed',
                        'payment_status'         => 'paid',
                        'gateway_transaction_id' => $validation['bank_tran_id'] ?? $valId,
                    ]);
                    $this->attributeReferralCredit($collection);
                }
            }
        }

        return response('IPN Handled', 200);
    }

    /**
     * Handle bKash Callback
     */
    public function bkashCallback(Request $request)
    {
        Log::info('bKash Callback query parameters', $request->all());
        $paymentID = $request->query('paymentID');
        $status = $request->query('status');

        if ($status === 'success') {
            try {
                $bkashService = app(BkashService::class);
                $result = $bkashService->executePayment($paymentID);
                Log::info('bKash executePayment response', ['result' => $result]);

                if (isset($result['statusCode']) && $result['statusCode'] === '0000') {
                    $receiptNo = $result['merchantInvoiceNumber'];
                    $collection = Collection::where('receipt_no', $receiptNo)->first();

                    if ($collection && $collection->payment_status === 'pending') {
                        $collection->update([
                            'status'                 => 'completed',
                            'payment_status'         => 'paid',
                            'gateway_transaction_id' => $result['trxID'] ?? null,
                        ]);

                        $this->attributeReferralCredit($collection);
                        session()->forget(['referral_code', 'referral_type', 'referral_name']);

                        return redirect()->route('payment.success', ['receipt' => $collection->receipt_no])
                            ->with('success', 'bKash payment successful! জাযাকাল্লাহু খাইরান!');
                    }
                }
            } catch (\Throwable $e) {
                Log::error('bKash callback exception', ['message' => $e->getMessage()]);
                return redirect()->route('payment.show')->with('error', 'Error verifying bKash payment: ' . $e->getMessage());
            }
        }

        return redirect()->route('payment.show')->with('error', 'Payment cancelled or failed. Please try again.');
    }

    /**
     * Payment success page.
     */
    public function success(Request $request)
    {
        $receiptNo  = $request->route('receipt');
        $collection = Collection::where('receipt_no', $receiptNo)->first();

        return view('public.payment.success', compact('collection'));
    }

    /**
     * Helper to attribute referral credit to Partner Org or Volunteer (and parent Org).
     */
    private function attributeReferralCredit(Collection $collection): void
    {
        if ($collection->referral_code && $collection->referral_type) {
            if ($collection->referral_type === 'org') {
                Organization::where('referral_code', $collection->referral_code)->increment('total_collected_via_referral', $collection->amount);
                Organization::where('referral_code', $collection->referral_code)->increment('total_donors_via_referral');
            } elseif ($collection->referral_type === 'volunteer') {
                $volunteer = Volunteer::where('referral_code', $collection->referral_code)->first();
                if ($volunteer) {
                    $volunteer->increment('total_collected_via_referral', $collection->amount);
                    $volunteer->increment('total_donors_via_referral');

                    if ($volunteer->organization_id) {
                        Organization::where('id', $volunteer->organization_id)
                            ->increment('total_collected_via_referral', $collection->amount);
                        Organization::where('id', $volunteer->organization_id)
                            ->increment('total_donors_via_referral');
                    }
                }
            }
        }
    }
}
