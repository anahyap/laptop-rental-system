<?php

namespace App\Services;

use App\Models\Laptop;
use App\Models\Rental;

class RentalService
{
    public function isAvailable(Laptop $laptop): bool
    {
        return (bool) $laptop->is_available;
    }

    public function datesOverlap(
        string $existingStart,
        string $existingEnd,
        string $requestedStart,
        string $requestedEnd
    ): bool {
        return $existingStart <= $requestedEnd
            && $existingEnd >= $requestedStart;
    }

    public function hasDateConflict(
        int $laptopId,
        string $startDate,
        string $endDate,
        ?int $excludeRentalId = null
    ): bool {
        $query = Rental::where('laptop_id', $laptopId)
            ->whereIn('status', ['pending', 'approved', 'active'])
            ->where('start_date', '<=', $endDate)
            ->where('end_date', '>=', $startDate);

        if ($excludeRentalId !== null) {
            $query->where('id', '!=', $excludeRentalId);
        }

        return $query->exists();
    }
}
