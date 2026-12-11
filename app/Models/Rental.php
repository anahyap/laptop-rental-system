<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
<<<<<<< HEAD
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rental extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'laptop_id',
        'start_date',
        'end_date',
        'status',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    /**
     * Get the laptop that is being rented.
     *
     * @return BelongsTo<Laptop, $this>
     */
    public function laptop(): BelongsTo
    {
        return $this->belongsTo(Laptop::class);
    }

    /**
     * Get the user who owns the rental.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
=======

class Rental extends Model
{
    
protected $fillable = [
    'user_id',
    'laptop_id',
    'start_date',
    'end_date',
    'status'
];

public function user()
{
    return $this->belongsTo(User::class);
}

public function laptop()
{
    return $this->belongsTo(Laptop::class);
}

>>>>>>> d226ccbd0c6dea1d7962d1a3e05d426a382d4a66
}
