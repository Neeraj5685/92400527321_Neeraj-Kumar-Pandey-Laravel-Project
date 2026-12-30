<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'user_type',
        'phone',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Check if user is an Administrator.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is an Applicant.
     */
    public function isApplicant(): bool
    {
        return $this->role === 'applicant';
    }

    /**
     * Check if user is a Student.
     */
    public function isStudent(): bool
    {
        return strtolower($this->user_type ?? 'student') === 'student';
    }

    /**
     * Check if user is a Faculty member.
     */
    public function isFaculty(): bool
    {
        return strtolower($this->user_type ?? '') === 'faculty';
    }

    /**
     * User's submitted pass applications.
     */
    public function applications(): HasMany
    {
        return $this->hasMany(PassApplication::class, 'user_id');
    }

    /**
     * Applications reviewed by this administrator.
     */
    public function reviewedApplications(): HasMany
    {
        return $this->hasMany(PassApplication::class, 'reviewed_by');
    }
}
