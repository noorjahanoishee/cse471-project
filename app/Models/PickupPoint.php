<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PickupPoint extends Model
{
    protected $fillable = [
        'name',
        'area',
        'landmark',
        'is_campus_gate',
    ];

    protected function casts(): array
    {
        return [
            'is_campus_gate' => 'boolean',
        ];
    }

    public function getDisplayLabelAttribute(): string
    {
        return "{$this->name} ({$this->area})";
    }
}
