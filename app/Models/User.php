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
<<<<<<< HEAD
=======
        'emergency_contact_name',
        'emergency_contact_phone',
        'emergency_contact_relation',
        'emergency_contact_email',
        'account_status',
        'warning_count',
        'suspended_until',
        'status_reason',
>>>>>>> origin/main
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
<<<<<<< HEAD
=======
            'suspended_until' => 'datetime',
            'warning_count' => 'integer',
>>>>>>> origin/main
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

<<<<<<< HEAD
=======
    public function hasEmergencyContact(): bool
    {
        return !empty($this->emergency_contact_name) && !empty($this->emergency_contact_phone);
    }

    public function isRemoved(): bool
    {
        return $this->account_status === 'removed';
    }

    public function isCurrentlySuspended(): bool
    {
        if ($this->account_status !== 'suspended') {
            return false;
        }

        if ($this->suspended_until && $this->suspended_until->isPast()) {
            return false;
        }

        return true;
    }

    public function isWarned(): bool
    {
        return $this->account_status === 'warned' || $this->warning_count > 0;
    }

>>>>>>> origin/main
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

    public function favoriteRoutes()
    {
        return $this->hasMany(FavoriteRoute::class);
    }

    public function quickBookings()
    {
        return $this->hasMany(QuickBooking::class);
    }

    public function buddies()
    {
        return $this->hasMany(Buddy::class);
    }

    public function carpoolSquads()
    {
        return $this->hasMany(CarpoolSquad::class, 'creator_id');
    }

<<<<<<< HEAD
=======
    public function squadMemberships()
    {
        return $this->hasMany(SquadMember::class, 'user_id');
    }

    public function rideSafetyShares()
    {
        return $this->hasMany(RideSafetyShare::class)->latest('shared_at');
    }

    public function complaintsFiled()
    {
        return $this->hasMany(Complaint::class, 'reporter_id')->latest();
    }

    public function complaintsReceived()
    {
        return $this->hasMany(Complaint::class, 'reported_user_id')->latest();
    }

    public function adminActionLogs()
    {
        return $this->hasMany(AdminActionLog::class, 'admin_id')->latest('acted_at');
    }

    public function receivedAdminActions()
    {
        return $this->hasMany(AdminActionLog::class, 'target_user_id')->latest('acted_at');
    }

>>>>>>> origin/main
    public function rideMatchLogs()
    {
        return $this->hasMany(RideMatchLog::class);
    }

<<<<<<< HEAD
    public function ratingsReceived()
    {
        return $this->hasMany(Rating::class, 'ratee_id')->latest();
    }

    public function ratingsGiven()
    {
        return $this->hasMany(Rating::class, 'rater_id')->latest();
    }

    public function approvedRatingsReceived()
    {
        return $this->hasMany(Rating::class, 'ratee_id')->where('moderation_status', 'approved');
    }

    public function averageRating(): float
    {
        return round((float) ($this->approvedRatingsReceived()->avg('stars') ?? 0), 2);
    }

    public function ratingCount(): int
    {
        return (int) $this->approvedRatingsReceived()->count();
    }

=======
>>>>>>> origin/main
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
