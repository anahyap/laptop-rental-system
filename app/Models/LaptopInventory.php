<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaptopInventory extends Model
{
<<<<<<< HEAD
    protected $table = 'laptops';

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
=======
    protected $table ='laptops';

	protected $fillable =[
	'brand',
	'model',
	'serial_number',
	'daily_rate',
	'is_available'
	];

protected $casts = [
'is_available' => 'boolean',
'daily_rate' => 'decimal:2',
];
>>>>>>> d226ccbd0c6dea1d7962d1a3e05d426a382d4a66
}
