<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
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

    /**
     * Scope: only open future rides with at least 1 available seat.
     */
    public function scopeUpcomingAvailable(Builder $query): Builder
    {
        return $query
            ->with(['driver', 'originPoint', 'destinationPoint'])
            ->where('status', 'open')
            ->where('available_seats', '>', 0)
            ->where('departure_time', '>', now());
    }

    public function getPickupPointAttribute(): string
    {
        return $this->originPoint?->name ?? 'Unknown Pickup';
    }

    public function getDestinationAttribute(): string
    {
        return $this->destinationPoint?->name ?? 'Unknown Destination';
    }

    public function getRideDateAttribute(): string
    {
        return $this->departure_time ? $this->departure_time->format('Y-m-d') : '';
    }

    public function getPricePerSeatAttribute(): float
    {
        return $this->currentPerSeatCost(1);
    }

    public function getDriverNameAttribute(): string
    {
        return $this->driver?->name ?? 'BRACU Driver';
    }

    public function getDriverRatingAttribute(): float
    {
        return $this->driver ? $this->driver->averageRating() : 0.0;
    }

    public function getVehicleInfoAttribute(): string
    {
        return $this->vehicle_summary ?: 'Carpool Vehicle';
    }

    public function getGenderPreferenceAttribute(): string
    {
        if (!$this->same_gender_only) {
            return 'any';
        }

        return $this->driver?->gender ?? 'any';
    }

    public function getNearbyAreasAttribute(): array
    {
        $areas = array_filter([
            $this->originPoint?->area,
            $this->originPoint?->landmark,
        ]);

        return array_values(array_unique($areas));
    }
}
