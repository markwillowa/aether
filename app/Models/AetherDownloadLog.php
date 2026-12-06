<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AetherDownloadLog extends Model
{
    protected $table = 'aether_download_logs';

    protected $fillable = [
        'user_id',
        'theme_id',
        'license_id',
        'theme_version',
        'ip_address',
        'user_agent',
        'downloaded_at',
    ];

    protected function casts(): array
    {
        return [
            'downloaded_at' => 'datetime',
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

    public function license(): BelongsTo
    {
        return $this->belongsTo(AetherLicense::class, 'license_id');
    }
}
