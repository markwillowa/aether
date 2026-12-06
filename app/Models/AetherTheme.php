<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AetherTheme extends Model
{
    protected $table = 'aether_themes';

    protected $fillable = [
        'slug',
        'name',
        'tier',
        'price_label',
        'price_cents',
        'currency',
        'category',
        'version',
        'aethercp_support',
        'image_path',
        'package_disk',
        'package_path',
        'description',
        'install_instructions',
        'update_notes',
        'allowed_installations',
        'highlights',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'highlights' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'price_cents' => 'integer',
            'allowed_installations' => 'integer',
        ];
    }

    public function licenses(): HasMany
    {
        return $this->hasMany(AetherLicense::class, 'theme_id');
    }

    public function downloadLogs(): HasMany
    {
        return $this->hasMany(AetherDownloadLog::class, 'theme_id');
    }

    public function getImageUrlAttribute(): string
    {
        return asset($this->image_path);
    }

    public function isFree(): bool
    {
        return $this->tier === 'free' || $this->price_cents <= 0;
    }

    public function isPremium(): bool
    {
        return ! $this->isFree();
    }

    public function formattedPrice(): string
    {
        if ($this->isFree()) {
            return 'Free';
        }

        return $this->price_label ?: ('$' . number_format($this->price_cents / 100, 2));
    }
}
