<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QrCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'identifier',
        'target_url',
        'metadata'
    ];

    protected $casts = [
        'metadata' => 'array'
    ];

    public function scans(): HasMany
    {
        return $this->hasMany(QrScan::class);
    }

    /**
     * Generate a tracking URL for this QR code
     */
    public function getTrackingUrlAttribute(): string
    {
        return route('api.qr-codes.scan', $this->identifier);
    }

    /**
     * Generate a redirect URL for this QR code
     */
    public function getRedirectUrlAttribute(): string
    {
        return route('api.qr-codes.redirect', $this->identifier);
    }
}
