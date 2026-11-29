<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'invoice_code',
        'customer_id',
        'customer_name',
        'customer_whatsapp',
        'worker_id',
        'service_id',
        'pillar',
        'quantity',
        'urgency_level',
        'total_price',
        'worker_payout',
        'platform_fee',
        'community_fee',
        'deadline',
        'status',
        'payment_status',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'total_price' => 'decimal:2',
            'worker_payout' => 'decimal:2',
            'platform_fee' => 'decimal:2',
            'community_fee' => 'decimal:2',
            'deadline' => 'datetime',
        ];
    }

    /**
     * Generate a unique invoice code for the given pillar.
     *
     * Format: TLP-AGY-{YEAR}{SEQ4} or TLP-ARN-{YEAR}{SEQ4}
     */
    public static function generateInvoiceCode(string $pillar): string
    {
        $prefix = $pillar === 'agency' ? 'TLP-AGY' : 'TLP-ARN';
        $year = now()->year;

        $count = static::query()
            ->where('pillar', $pillar)
            ->whereYear('created_at', $year)
            ->count() + 1;

        return $prefix.'-'.$year.str_pad((string) $count, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Registered customer who placed the order (nullable for guest Arena checkout).
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    /**
     * Assigned worker or booster handling this order.
     */
    public function worker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'worker_id');
    }

    /**
     * Service catalog item ordered.
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Detailed brief, encrypted credentials, addons, and deliverable info.
     */
    public function detail(): HasOne
    {
        return $this->hasOne(OrderDetail::class);
    }

    /**
     * Timeline and progress logs for order tracking.
     */
    public function logs(): HasMany
    {
        return $this->hasMany(OrderLog::class);
    }
}
