<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
<<<<<<< HEAD
use Illuminate\Database\Eloquent\Relations\HasMany;

class Laptop extends Model
{
    protected $fillable = [
        'brand',
        'model',
        'serial_number',
        'daily_rate',
        'is_available',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'daily_rate' => 'decimal:2',
    ];

    /**
     * @return HasMany<Rental, $this>
     */
    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }
=======

class Laptop extends Model
{
    
protected $fillable = [
    'brand',
    'model',
    'serial_number',
    'daily_rate',
    'is_available'
];

public function rentals()
{
    return $this->hasMany(Rental::class);
}

>>>>>>> d226ccbd0c6dea1d7962d1a3e05d426a382d4a66
}
