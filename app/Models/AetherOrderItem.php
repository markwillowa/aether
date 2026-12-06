<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AetherOrderItem extends Model
{
    protected $table = 'aether_order_items';

    protected $fillable = [
        'order_id',
        'theme_id',
        'theme_name',
        'theme_version',
        'unit_price_cents',
        'quantity',
    ];

    protected function casts(): array
    {
        return [
            'unit_price_cents' => 'integer',
            'quantity' => 'integer',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(AetherOrder::class, 'order_id');
    }

    public function theme(): BelongsTo
    {
        return $this->belongsTo(AetherTheme::class, 'theme_id');
    }

    public function license(): HasOne
    {
        return $this->hasOne(AetherLicense::class, 'order_item_id');
    }
}
