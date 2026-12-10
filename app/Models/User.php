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

    public function systemNotifications()
    {
        return $this->hasMany(SystemNotification::class)->latest();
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
