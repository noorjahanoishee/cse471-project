<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ride extends Model
{
    protected $fillable = [
        'driver_id',
        'vehicle_id',
        'origin_point_id',
        'destination_point_id',
        'departure_time',
        'total_seats',
        'available_seats',
        'same_gender_only',
        'distance_km',
        'fuel_efficiency_snapshot',
        'fuel_price_snapshot',
        'estimated_fuel_cost',
        'toll_cost',
        'total_non_profit_cost',
        'vehicle_summary',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'departure_time' => 'datetime',
            'same_gender_only' => 'boolean',
        ];
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function originPoint()
    {
        return $this->belongsTo(PickupPoint::class, 'origin_point_id');
    }

    public function destinationPoint()
    {
        return $this->belongsTo(PickupPoint::class, 'destination_point_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function activeBookings()
    {
        return $this->hasMany(Booking::class)->whereIn('status', ['pending', 'confirmed']);
    }

    /**
     * Dynamic non-profit cost per passenger based on currently active seats (or projected with +1 rider).
     */
    public function currentPerSeatCost(int $additionalSeats = 0): float
    {
        $bookedSeats = (int) $this->bookings()->whereIn('status', ['pending', 'confirmed'])->sum('seats_booked');
        $divisor = max(1, $bookedSeats + $additionalSeats);
        return round((float) $this->total_non_profit_cost / $divisor, 2);
    }
}
