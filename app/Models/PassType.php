<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PassType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'user_type',
        'duration_days',
        'discount_percentage',
        'price',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'duration_days' => 'integer',
            'discount_percentage' => 'decimal:2',
            'price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function getBasePrice(float $dailyFare = 10.00): float
    {
        return round($dailyFare * $this->duration_days, 2);
    }

    public function getDiscountAmount(float $dailyFare = 10.00): float
    {
        $base = $this->getBasePrice($dailyFare);
        return round(($base * (float)$this->discount_percentage) / 100, 2);
    }

    public function getFinalPrice(float $dailyFare = 10.00): float
    {
        return round(max(0, $this->getBasePrice($dailyFare) - $this->getDiscountAmount($dailyFare)), 2);
    }

    public function isStudent(): bool
    {
        return strtolower($this->user_type ?? '') === 'student';
    }

    public function isFaculty(): bool
    {
        return strtolower($this->user_type ?? '') === 'faculty';
    }

    public function isForBoth(): bool
    {
        return in_array(strtolower($this->user_type ?? 'both'), ['both', 'all', '']);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForCategory($query, string $category)
    {
        $category = strtolower(trim($category));
        return $query->where(function ($q) use ($category) {
            $q->where('user_type', $category)
              ->orWhere('user_type', 'both')
              ->orWhere('user_type', 'all');
        });
    }

    public function applications(): HasMany
    {
        return $this->hasMany(PassApplication::class, 'pass_type_id');
    }

    public function renewals(): HasMany
    {
        return $this->hasMany(PassRenewal::class, 'requested_pass_type_id');
    }
}
