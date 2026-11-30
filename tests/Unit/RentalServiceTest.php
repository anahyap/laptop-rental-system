<?php

use App\Models\Laptop;
use App\Services\RentalService;

test('available laptop can be rented', function () {
    $laptop = new Laptop(['is_available' => true]);

    $service = new RentalService();

    expect($service->isAvailable($laptop))->toBeTrue();
});

test('unavailable laptop cannot be rented', function () {
    $laptop = new Laptop(['is_available' => false]);

    $service = new RentalService();

    expect($service->isAvailable($laptop))->toBeFalse();
});

test('rental service checks mocked laptop availability', function () {
    $laptop = Mockery::mock(Laptop::class);

    $laptop->shouldReceive('getAttribute')
        ->with('is_available')
        ->once()
        ->andReturn(true);

    $service = new RentalService();

    expect($service->isAvailable($laptop))->toBeTrue();
});