<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BusPass extends Model
{
    use HasFactory;

    protected $fillable = [
        'pass_number',
        'pass_application_id',
        'issued_at',
        'valid_from',
        'valid_until',
        'qr_token',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'issued_at' => 'datetime',
            'valid_from' => 'date',
            'valid_until' => 'date',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(PassApplication::class, 'pass_application_id');
    }

    public function renewals(): HasMany
    {
        return $this->hasMany(PassRenewal::class, 'bus_pass_id');
    }

    /**
     * Check if the pass is currently valid/active based on dates and status.
     */
    public function getCalculatedStatusAttribute(): string
    {
        if ($this->status === 'revoked') {
            return 'revoked';
        }

        if (Carbon::today()->gt($this->valid_until)) {
            return 'expired';
        }

        return $this->status;
    }

    public function isActive(): bool
    {
        return $this->calculated_status === 'active';
    }

    public function isExpired(): bool
    {
        return $this->calculated_status === 'expired';
    }

    public function isRevoked(): bool
    {
        return $this->status === 'revoked';
    }

    /**
     * Sync database status if validity date has passed.
     */
    public function syncExpiryStatus(): void
    {
        if ($this->status === 'active' && Carbon::today()->gt($this->valid_until)) {
            $this->update(['status' => 'expired']);
            if ($this->application && $this->application->status === 'approved') {
                $this->application->update(['status' => 'expired']);
            }
        }
    }

    /**
     * Verification URL for QR code and public lookup.
     */
    public function getVerificationUrlAttribute(): string
    {
        return route('verify.pass', ['token' => $this->qr_token]);
    }
}
