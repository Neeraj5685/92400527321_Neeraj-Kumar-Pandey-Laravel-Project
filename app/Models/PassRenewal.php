<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PassRenewal extends Model
{
    use HasFactory;

    protected $fillable = [
        'bus_pass_id',
        'requested_pass_type_id',
        'requested_route_id',
        'requested_valid_from',
        'status',
        'rejection_reason',
        'reviewed_by',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'requested_valid_from' => 'date',
            'reviewed_at' => 'datetime',
        ];
    }

    public function busPass(): BelongsTo
    {
        return $this->belongsTo(BusPass::class, 'bus_pass_id');
    }

    public function requestedPassType(): BelongsTo
    {
        return $this->belongsTo(PassType::class, 'requested_pass_type_id');
    }

    public function requestedRoute(): BelongsTo
    {
        return $this->belongsTo(BusRoute::class, 'requested_route_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }
}
