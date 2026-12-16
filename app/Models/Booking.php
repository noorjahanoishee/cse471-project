<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'ride_id',
        'rider_id',
        'pickup_point_id',
        'seats_booked',
        'distance_km',
        'calculated_fare_share',
        'status',
    ];

    public function ride()
    {
        return $this->belongsTo(Ride::class);
    }

    public function rider()
    {
        return $this->belongsTo(User::class, 'rider_id');
    }

    public function pickupPoint()
    {
        return $this->belongsTo(PickupPoint::class, 'pickup_point_id');
    }

<<<<<<< HEAD
    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

=======
>>>>>>> origin/main
    public function isActive(): bool
    {
        return in_array($this->status, ['pending', 'confirmed'], true);
    }
<<<<<<< HEAD

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function ratingBy(User $user): ?Rating
    {
        if ($this->relationLoaded('ratings')) {
            return $this->ratings->firstWhere('rater_id', $user->id);
        }

        return $this->ratings()->where('rater_id', $user->id)->first();
    }
=======
>>>>>>> origin/main
}
