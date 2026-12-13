<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Collection extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'receipt_no', 'donor_id', 'campaign_id', 'branch_id',
        'fund_type', 'source_channel', 'amount', 'currency',
        'donor_preference', 'is_anonymous', 'status', 'collected_by', 'notes',
        'referral_code', 'referral_type', 'payment_gateway',
        'gateway_transaction_id', 'payment_status',
    ];

    protected function casts(): array
    {
        return ['is_anonymous' => 'boolean'];
    }

    protected static function booted(): void
    {
        // Anchor each paid donation on-chain for a public, tamper-proof trail.
        static::created(function (Collection $c) {
            $chain = app(\App\Services\BlockchainService::class);
            if (! $chain->isEnabled() || $c->payment_status !== 'paid') {
                return;
            }
            $chain->anchorModel($c, $c->receipt_no ?? ('REC-' . $c->id), [
                'type'       => 'donation',
                'receipt_no' => $c->receipt_no,
                'amount'     => (string) $c->amount,
                'currency'   => $c->currency ?? 'BDT',
                'fund'       => $c->fund_type,
                'channel'    => $c->source_channel,
                'at'         => now()->toIso8601String(),
            ], (float) $c->amount, $c->currency ?? 'BDT');
        });
    }

    public function donor() { return $this->belongsTo(Donor::class); }
    public function campaign() { return $this->belongsTo(Campaign::class); }
    public function branch() { return $this->belongsTo(Branch::class); }
    public function payment() { return $this->hasOne(Payment::class); }
    public function collector() { return $this->belongsTo(User::class, 'collected_by'); }

    /**
     * Generate unique sequential receipt number with collision avoidance.
     */
    public static function generateReceiptNo(): string
    {
        $prefix = 'CZM-' . date('Y') . '-';

        // Query with trashed records to avoid unique constraint collisions
        $last = static::withTrashed()
            ->where('receipt_no', 'like', $prefix . '%')
            ->orderByDesc('receipt_no')
            ->value('receipt_no');

        $num = 1;
        if ($last) {
            $suffix = substr($last, strlen($prefix));
            $num = is_numeric($suffix) ? ((int) $suffix + 1) : (static::withTrashed()->count() + 1);
        }

        $candidate = $prefix . str_pad((string) $num, 8, '0', STR_PAD_LEFT);

        // Safety loop: ensure receipt candidate does not exist in active OR trashed rows
        while (static::withTrashed()->where('receipt_no', $candidate)->exists()) {
            $num++;
            $candidate = $prefix . str_pad((string) $num, 8, '0', STR_PAD_LEFT);
        }

        return $candidate;
    }
}
