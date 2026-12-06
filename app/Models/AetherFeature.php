<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AetherFeature extends Model
{
    protected $table = 'aether_features';

    protected $fillable = [
        'title',
        'description',
        'icon',
        'tag',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
