<?php

namespace App\Models;

use App\Enum\SubscriptionStatus;
use App\Models\Profile;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject {
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = ['id'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'email_verified_at',
        'deleted_at',
        'otp_expire_at',
        'otp_used_expire_at',
        'status',
        'otp_used',
        'otp',
        'role'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'otp_used_expire_at'=>'datetime',
        'otp_expire_at' => 'datetime',
        'subscription_start_date' => 'datetime',
        'subscription_end_date' => 'datetime',
        'last_event_at' => 'datetime'
    ];

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier(): mixed {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims(): array {
        return [];
    }


    public function quotes(): BelongsToMany
    {
        return $this->belongsToMany(Quote::class,'user_quote','user_id','quote_id');
    }

    public function getIsPremiumAttribute(): bool
    {
        // Check if the subscription status is 'active'
        $isActive = $this->subscription_status === SubscriptionStatus::ACTIVE;

        // Check if the subscription has not expired
        $notExpired = $this->subscription_end_date && Carbon::now()->lessThanOrEqualTo(Carbon::parse($this->subscription_end_date));

        // Return true if both conditions are met, otherwise false
        return $isActive && $notExpired;
    }

}
