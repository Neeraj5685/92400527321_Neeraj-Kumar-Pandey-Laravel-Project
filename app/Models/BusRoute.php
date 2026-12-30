<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BusRoute extends Model
{
    use HasFactory;

    protected $fillable = [
        'route_name',
        'source',
        'destination',
        'description',
        'fare',
        'is_active',
        'is_fixed',
    ];

    protected function casts(): array
    {
        return [
            'fare' => 'decimal:2',
            'is_active' => 'boolean',
            'is_fixed' => 'boolean',
        ];
    }

    public function applications(): HasMany
    {
        return $this->hasMany(PassApplication::class, 'bus_route_id');
    }

    public function renewals(): HasMany
    {
        return $this->hasMany(PassRenewal::class, 'requested_route_id');
    }
}
