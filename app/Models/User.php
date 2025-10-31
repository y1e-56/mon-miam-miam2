<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'loyalty_points',
        'referral_code',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function referralsSent()
    {
        return $this->hasMany(\App\Models\Referral::class, 'referrer_id');
    }

    public function referralsReceived()
    {
        return $this->hasMany(\App\Models\Referral::class, 'referred_id');
    }

    public function addLoyaltyPoints(int $points)
    {
        $this->loyalty_points = ($this->loyalty_points ?? 0) + $points;
        $this->save();
    }

    public function deductLoyaltyPoints(int $points)
    {
        $this->loyalty_points = max(0, ($this->loyalty_points ?? 0) - $points);
        $this->save();
    }
}
