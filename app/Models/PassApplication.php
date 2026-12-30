<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

class PassApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_number',
        'user_id',
        'bus_route_id',
        'pass_type_id',
        'user_category',
        'duration_days',
        'one_day_fare',
        'base_price',
        'discount_percentage',
        'discount_amount',
        'final_amount',
        'full_name',
        'date_of_birth',
        'gender',
        'phone',
        'address',
        'photograph_path',
        'document_path',
        'identity_proof_path',
        'id_card_path',
        'purpose',
        'applied_at',
        'valid_from',
        'valid_until',
        'status',
        'rejection_reason',
        'reviewed_by',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'applied_at' => 'datetime',
            'valid_from' => 'date',
            'valid_until' => 'date',
            'reviewed_at' => 'datetime',
            'duration_days' => 'integer',
            'one_day_fare' => 'decimal:2',
            'base_price' => 'decimal:2',
            'discount_percentage' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'final_amount' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function busRoute(): BelongsTo
    {
        return $this->belongsTo(BusRoute::class, 'bus_route_id');
    }

    public function passType(): BelongsTo
    {
        return $this->belongsTo(PassType::class, 'pass_type_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function busPass(): HasOne
    {
        return $this->hasOne(BusPass::class, 'pass_application_id');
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

    public function isExpired(): bool
    {
        return $this->status === 'expired';
    }

    /**
     * Get URL for photograph (stored in public storage).
     */
    public function getPhotographUrlAttribute(): string
    {
        if ($this->photograph_path && Storage::disk('public')->exists($this->photograph_path)) {
            return Storage::disk('public')->url($this->photograph_path);
        }
        return asset('images/avatar-default.png');
    }

    /**
     * Calculate base price, discount, and final payable amount automatically.
     *
     * Pricing formula:
     * Base Price = One-Day Route Fare × Number of Days
     * Discount Amount = Base Price × Discount Percentage / 100
     * Final Payable Amount = Base Price − Discount Amount
     *
     * Dynamically resolves discount percentage from the administrator-configured PassType.
     */
    public static function calculatePricing(float $oneDayFare, int $durationDays, string $category, ?int $passTypeId = null): array
    {
        $category = strtolower(trim($category));
        $durationDays = (int) $durationDays;
        $oneDayFare = (float) $oneDayFare;
        $basePrice = round($oneDayFare * $durationDays, 2);

        $discountPercentage = 0.0;

        if ($passTypeId) {
            $passType = PassType::find($passTypeId);
            if ($passType) {
                $discountPercentage = (float) $passType->discount_percentage;
            }
        }

        if (!$passTypeId || !isset($passType)) {
            // Find active pass category matching duration and user category
            $passType = PassType::where('is_active', true)
                ->where('duration_days', $durationDays)
                ->where(function ($q) use ($category) {
                    $q->where('user_type', $category)
                      ->orWhere('user_type', 'both')
                      ->orWhere('user_type', 'all');
                })
                ->orderBy('id', 'desc')
                ->first();

            if ($passType) {
                $discountPercentage = (float) $passType->discount_percentage;
            } else {
                // Fallback default rules
                if ($category === 'student' && $durationDays === 90) {
                    $discountPercentage = 20.0;
                } elseif ($category === 'faculty' && $durationDays === 90) {
                    $discountPercentage = 10.0;
                }
            }
        }

        $discountAmount = round(($basePrice * $discountPercentage) / 100, 2);
        $finalAmount = round(max(0, $basePrice - $discountAmount), 2);

        return [
            'one_day_fare' => $oneDayFare,
            'duration_days' => $durationDays,
            'user_category' => $category,
            'base_price' => $basePrice,
            'discount_percentage' => $discountPercentage,
            'discount_amount' => $discountAmount,
            'final_amount' => $finalAmount,
            'pass_type_id' => $passType?->id,
        ];
    }

    /**
     * Get identity proof path (falls back to legacy document_path).
     */
    public function getEffectiveIdentityProofPathAttribute(): ?string
    {
        return $this->identity_proof_path ?: $this->document_path;
    }
}
