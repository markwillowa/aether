<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AetherLicense extends Model
{
    protected $table = 'aether_licenses';

    protected $fillable = [
        'license_key',
        'user_id',
        'theme_id',
        'order_item_id',
        'status',
        'allowed_installations',
        'version_compatibility',
        'purchased_at',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'allowed_installations' => 'integer',
            'purchased_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function theme(): BelongsTo
    {
        return $this->belongsTo(AetherTheme::class, 'theme_id');
    }

    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(AetherOrderItem::class, 'order_item_id');
    }

    public function isActive(): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

        return $this->expires_at === null || $this->expires_at->isFuture();
    }
}
