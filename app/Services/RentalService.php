<?php

namespace App\Services;

use App\Models\Laptop;

class RentalService
{
    public function isAvailable(Laptop $laptop): bool
    {
        return (bool) $laptop->is_available;
    }
}