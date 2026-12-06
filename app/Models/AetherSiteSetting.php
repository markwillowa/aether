<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AetherSiteSetting extends Model
{
    protected $table = 'aether_site_settings';

    protected $fillable = [
        'key',
        'group',
        'label',
        'type',
        'value',
        'sort_order',
    ];
}
