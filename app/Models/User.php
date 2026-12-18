<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name', 'email', 'password',
    'google_id', 'facebook_id', 'avatar',
    'otp_code', 'otp_expires_at', 'role',
    'subscription_plan', 'subscription_expires_at', 'has_used_trial',
])]
#[Hidden([
    'password', 'google_id', 'facebook_id',
    'avatar', 'otp_code', 'otp_expires_at', 'remember_token',
])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'otp_expires_at' => 'datetime',
            'subscription_expires_at' => 'datetime',
            'has_used_trial' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function photostrips()
    {
        return $this->hasMany(Photostrip::class);
    }

    public function isPro(): bool
    {
        return $this->subscription_expires_at !== null && $this->subscription_expires_at->isFuture();
    }

    public function canStartTrial(): bool
    {
        return !$this->has_used_trial && !$this->isPro();
    }
}