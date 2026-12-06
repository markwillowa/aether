<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AetherPayment extends Model
{
    protected $table = 'aether_payments';

    protected $fillable = [
        'order_id',
        'gateway',
        'gateway_order_id',
        'gateway_transaction_id',
        'idempotency_key',
        'status',
        'amount_cents',
        'currency',
        'raw_payload',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'amount_cents' => 'integer',
            'raw_payload' => 'array',
            'verified_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(AetherOrder::class, 'order_id');
    }
}
