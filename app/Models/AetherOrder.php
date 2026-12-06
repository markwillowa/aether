<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AetherOrder extends Model
{
    protected $table = 'aether_orders';

    protected $fillable = [
        'order_number',
        'user_id',
        'status',
        'payment_gateway',
        'currency',
        'subtotal_cents',
        'total_cents',
        'gateway_order_id',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal_cents' => 'integer',
            'total_cents' => 'integer',
            'paid_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(AetherOrderItem::class, 'order_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(AetherPayment::class, 'order_id');
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function formattedTotal(): string
    {
        return '$' . number_format($this->total_cents / 100, 2) . ' ' . $this->currency;
    }
}
