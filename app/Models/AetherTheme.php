<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AetherTheme extends Model
{
    protected $table = 'aether_themes';

    protected $fillable = [
        'slug',
        'name',
        'tier',
        'price_label',
        'category',
        'version',
        'aethercp_support',
        'image_path',
        'description',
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
        ];
    }

    public function getImageUrlAttribute(): string
    {
        return asset($this->image_path);
    }
}
