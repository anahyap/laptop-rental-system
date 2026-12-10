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


test('overlapping rental dates are detected', function () {
    $service = new RentalService();

    $result = $service->datesOverlap(
        '2026-12-10',
        '2026-12-15',
        '2026-12-12',
        '2026-12-17'
    );

    expect($result)->toBeTrue();
});

test('non overlapping rental dates are allowed', function () {
    $service = new RentalService();

    $result = $service->datesOverlap(
        '2026-12-10',
        '2026-12-15',
        '2026-12-16',
        '2026-12-20'
    );

    expect($result)->toBeFalse();
});
