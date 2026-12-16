<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'student_id',
        'phone',
        'gender',
        'home_area',
        'same_gender_only',
        'role',
        'license_number',
        'driver_status',
        'rejection_reason',
        'email_verified_at',
        'verification_token',
        'password',
        'trust_score',
        'trust_tier',
        'is_verified_trusted',
        'completed_trips_count',
        'cancelled_trips_count',
        'cancellation_rate',
        'average_rating',
        'ratings_count',
        'complaints_count',
        'trust_warning_message',
        'trust_restricted_at',
        'loyalty_preference',
        'loyalty_cashback_balance',
        'trust_evaluated_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'verification_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'same_gender_only' => 'boolean',
            'trust_score' => 'float',
            'is_verified_trusted' => 'boolean',
            'completed_trips_count' => 'integer',
            'cancelled_trips_count' => 'integer',
            'cancellation_rate' => 'float',
            'average_rating' => 'float',
            'ratings_count' => 'integer',
            'complaints_count' => 'integer',
            'trust_restricted_at' => 'datetime',
            'loyalty_cashback_balance' => 'float',
            'trust_evaluated_at' => 'datetime',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isDriver(): bool
    {
        return $this->role === 'driver';
    }

    public function isRider(): bool
    {
        return $this->role === 'rider';
    }

    public function isApprovedDriver(): bool
    {
        return $this->isDriver() && $this->driver_status === 'approved';
    }

    public function isEmailVerified(): bool
    {
        return !is_null($this->email_verified_at);
    }

    public function vehicle()
    {
        return $this->hasOne(Vehicle::class);
    }

    public function ridesAsDriver()
    {
        return $this->hasMany(Ride::class, 'driver_id');
    }

    public function bookingsAsRider()
    {
        return $this->hasMany(Booking::class, 'rider_id');
    }

    public function paymentMethod()
    {
        return $this->hasOne(UserPaymentMethod::class);
    }

    public function fareLedgersAsDriver()
    {
        return $this->hasMany(FareLedger::class, 'driver_id');
    }

    public function fareLedgersAsRider()
    {
        return $this->hasMany(FareLedger::class, 'rider_id');
    }

    public function trustScoreLogs()
    {
        return $this->hasMany(TrustScoreLog::class)->latest();
    }

    public function loyaltyTransactions()
    {
        return $this->hasMany(LoyaltyTransaction::class)->latest();
    }

    public function isTrustedVerified(): bool
    {
        return (bool) $this->is_verified_trusted;
    }

    public function isTrustWarned(): bool
    {
        return $this->trust_tier === 'warned';
    }

    public function isTrustRestricted(): bool
    {
        return $this->trust_tier === 'restricted' || !is_null($this->trust_restricted_at);
    }

    public function isLoyalClient(): bool
    {
        return !$this->isTrustRestricted()
            && (int) $this->completed_trips_count >= (int) config('trust.loyalty.min_completed_trips', 3)
            && (float) $this->trust_score >= (float) config('trust.loyalty.min_trust_score', 75.0);
    }

    public function canViewPaymentDetailsOf(User $other): bool
    {
        if ($this->id === $other->id) {
            return true;
        }

        $asRider = Booking::where('rider_id', $this->id)
            ->whereIn('status', ['confirmed', 'completed'])
            ->whereHas('ride', fn ($query) => $query->where('driver_id', $other->id))
            ->exists();

        if ($asRider) {
            return true;
        }

        return Booking::where('rider_id', $other->id)
            ->whereIn('status', ['confirmed', 'completed'])
            ->whereHas('ride', fn ($query) => $query->where('driver_id', $this->id))
            ->exists();
    }

    /**
     * Module 1 Feature 2 Privacy Check:
     * Personal & contact info is visible ONLY to self, admin, or users sharing an ACTIVE booking (pending/confirmed).
     */
    public function canViewContactOf(User $other): bool
    {
        if ($this->id === $other->id || $this->isAdmin()) {
            return true;
        }

        // Case 1: $this is rider and $other is driver on an active booking
        $asRider = Booking::where('rider_id', $this->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereHas('ride', fn ($q) => $q->where('driver_id', $other->id))
            ->exists();

        if ($asRider) {
            return true;
        }

        // Case 2: $this is driver and $other is rider on an active booking
        return Booking::where('rider_id', $other->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereHas('ride', fn ($q) => $q->where('driver_id', $this->id))
            ->exists();
    }
}
