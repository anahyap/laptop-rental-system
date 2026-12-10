<?php

use App\Models\Laptop;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;

uses(RefreshDatabase::class);

function createTestLaptop(bool $available = true): Laptop
{
    return Laptop::create([
        'brand' => 'Dell',
        'model' => 'Latitude 5420',
        'serial_number' => 'TEST-' . uniqid(),
        'daily_rate' => 25.00,
        'is_available' => $available,
    ]);
}

test('authenticated user can successfully reserve an available laptop', function () {
    $user = User::factory()->create();
    $laptop = createTestLaptop();

    $start = Carbon::today()->addDays(5)->toDateString();
    $end = Carbon::today()->addDays(10)->toDateString();

    $response = $this->actingAs($user)->post(
        route('rentals.store'),
        [
            'laptop_id' => $laptop->id,
            'start_date' => $start,
            'end_date' => $end,
        ]
    );

    $response->assertRedirect(route('rentals.index'));

    $this->assertDatabaseHas('rentals', [
        'user_id' => $user->id,
        'laptop_id' => $laptop->id,
        'status' => 'pending',
    ]);
});

test('overlapping rental dates are rejected', function () {
    $user = User::factory()->create();
    $laptop = createTestLaptop();

    $start = Carbon::today()->addDays(5);
    $end = Carbon::today()->addDays(10);

    Rental::create([
        'user_id' => $user->id,
        'laptop_id' => $laptop->id,
        'start_date' => $start->toDateString(),
        'end_date' => $end->toDateString(),
        'status' => 'approved',
    ]);

    $response = $this->actingAs($user)->post(
        route('rentals.store'),
        [
            'laptop_id' => $laptop->id,
            'start_date' => $start->copy()->addDay()->toDateString(),
            'end_date' => $end->copy()->addDay()->toDateString(),
        ]
    );

    $response->assertSessionHasErrors('laptop_id');

    $this->assertDatabaseCount('rentals', 1);
});

test('unavailable laptop cannot be reserved', function () {
    $user = User::factory()->create();
    $laptop = createTestLaptop(false);

    $response = $this->actingAs($user)->post(
        route('rentals.store'),
        [
            'laptop_id' => $laptop->id,
            'start_date' => Carbon::today()->addDays(5)->toDateString(),
            'end_date' => Carbon::today()->addDays(10)->toDateString(),
        ]
    );

    $response->assertSessionHasErrors('laptop_id');

    $this->assertDatabaseCount('rentals', 0);
});

test('cancelled rental does not block a new reservation', function () {
    $user = User::factory()->create();
    $laptop = createTestLaptop();

    $start = Carbon::today()->addDays(5)->toDateString();
    $end = Carbon::today()->addDays(10)->toDateString();

    Rental::create([
        'user_id' => $user->id,
        'laptop_id' => $laptop->id,
        'start_date' => $start,
        'end_date' => $end,
        'status' => 'cancelled',
    ]);

    $response = $this->actingAs($user)->post(
        route('rentals.store'),
        [
            'laptop_id' => $laptop->id,
            'start_date' => $start,
            'end_date' => $end,
        ]
    );

    $response->assertRedirect(route('rentals.index'));

    $this->assertDatabaseCount('rentals', 2);
});

test('user cannot edit another users rental', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $laptop = createTestLaptop();

    $rental = Rental::create([
        'user_id' => $owner->id,
        'laptop_id' => $laptop->id,
        'start_date' => Carbon::today()->addDays(5)->toDateString(),
        'end_date' => Carbon::today()->addDays(10)->toDateString(),
        'status' => 'pending',
    ]);

    $response = $this->actingAs($otherUser)->get(
        route('rentals.edit', $rental)
    );

    $response->assertForbidden();
});

test('user cannot delete another users rental', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $laptop = createTestLaptop();

    $rental = Rental::create([
        'user_id' => $owner->id,
        'laptop_id' => $laptop->id,
        'start_date' => Carbon::today()->addDays(5)->toDateString(),
        'end_date' => Carbon::today()->addDays(10)->toDateString(),
        'status' => 'pending',
    ]);

    $response = $this->actingAs($otherUser)->delete(
        route('rentals.destroy', $rental)
    );

    $response->assertForbidden();

    $this->assertDatabaseHas('rentals', [
        'id' => $rental->id,
    ]);
});


test('user can update their own rental dates', function () {
    $user = User::factory()->create();
    $laptop = createTestLaptop();

    $rental = Rental::create([
        'user_id' => $user->id,
        'laptop_id' => $laptop->id,
        'start_date' => Carbon::today()->addDays(5)->toDateString(),
        'end_date' => Carbon::today()->addDays(10)->toDateString(),
        'status' => 'pending',
    ]);

    $newStart = Carbon::today()->addDays(12)->toDateString();
    $newEnd = Carbon::today()->addDays(17)->toDateString();

    $response = $this->actingAs($user)->put(
        route('rentals.update', $rental),
        [
            'start_date' => $newStart,
            'end_date' => $newEnd,
        ]
    );

    $response->assertRedirect(route('rentals.index'));

    $this->assertDatabaseHas('rentals', [
        'id' => $rental->id,
        'start_date' => $newStart,
        'end_date' => $newEnd,
    ]);
});


test('user cannot update rental to conflicting dates', function () {
    $user = User::factory()->create();
    $laptop = createTestLaptop();

    // An existing approved reservation
    Rental::create([
        'user_id' => $user->id,
        'laptop_id' => $laptop->id,
        'start_date' => Carbon::today()->addDays(10)->toDateString(),
        'end_date' => Carbon::today()->addDays(15)->toDateString(),
        'status' => 'approved',
    ]);

    // The reservation the user wants to edit
    $rental = Rental::create([
        'user_id' => $user->id,
        'laptop_id' => $laptop->id,
        'start_date' => Carbon::today()->addDays(2)->toDateString(),
        'end_date' => Carbon::today()->addDays(5)->toDateString(),
        'status' => 'pending',
    ]);

    // Attempt to move the second reservation into
    // the already-booked dates
    $response = $this->actingAs($user)->put(
        route('rentals.update', $rental),
        [
            'start_date' => Carbon::today()->addDays(12)->toDateString(),
            'end_date' => Carbon::today()->addDays(17)->toDateString(),
        ]
    );

    // The update should be rejected
    $response->assertSessionHasErrors('start_date');

    // The original reservation should remain unchanged
    $this->assertDatabaseHas('rentals', [
        'id' => $rental->id,
        'start_date' => Carbon::today()->addDays(2)->toDateString(),
        'end_date' => Carbon::today()->addDays(5)->toDateString(),
    ]);
});



test('rental cannot have an end date before its start date', function () {
    $user = User::factory()->create();
    $laptop = createTestLaptop();

    $response = $this->actingAs($user)->post(
        route('rentals.store'),
        [
            'laptop_id' => $laptop->id,
            'start_date' => Carbon::today()->addDays(10)->toDateString(),
            'end_date' => Carbon::today()->addDays(5)->toDateString(),
        ]
    );

    // Laravel should reject the invalid date range
    $response->assertSessionHasErrors('end_date');

    // No reservation should be created
    $this->assertDatabaseCount('rentals', 0);
});


test('user cannot update another users rental', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $laptop = createTestLaptop();

    $originalStart = Carbon::today()->addDays(5)->toDateString();
    $originalEnd = Carbon::today()->addDays(10)->toDateString();

    $rental = Rental::create([
        'user_id' => $owner->id,
        'laptop_id' => $laptop->id,
        'start_date' => $originalStart,
        'end_date' => $originalEnd,
        'status' => 'pending',
    ]);

    $response = $this->actingAs($otherUser)->put(
        route('rentals.update', $rental),
        [
            'start_date' => Carbon::today()->addDays(15)->toDateString(),
            'end_date' => Carbon::today()->addDays(20)->toDateString(),
        ]
    );

    // Another user should not be allowed to update this rental
    $response->assertForbidden();

    // The original reservation dates must remain unchanged
    $this->assertDatabaseHas('rentals', [
        'id' => $rental->id,
        'start_date' => $originalStart,
        'end_date' => $originalEnd,
    ]);
});


test('rental controller rejects a conflict reported by mocked service', function () {
    $user = User::factory()->create();
    $laptop = createTestLaptop();

    $start = Carbon::today()->addDays(5)->toDateString();
    $end = Carbon::today()->addDays(10)->toDateString();

    $mock = Mockery::mock(\App\Services\RentalService::class);

    $mock->shouldReceive('isAvailable')
        ->once()
        ->andReturn(true);

    $mock->shouldReceive('hasDateConflict')
        ->once()
        ->with($laptop->id, $start, $end)
        ->andReturn(true);

    $this->app->instance(
        \App\Services\RentalService::class,
        $mock
    );

    $response = $this->actingAs($user)->post(
        route('rentals.store'),
        [
            'laptop_id' => $laptop->id,
            'start_date' => $start,
            'end_date' => $end,
        ]
    );

    $response->assertSessionHasErrors('laptop_id');

    $this->assertDatabaseCount('rentals', 0);
});


test('rental controller creates booking when mocked service reports no conflict', function () {
    $user = User::factory()->create();
    $laptop = createTestLaptop();

    $start = Carbon::today()->addDays(5)->toDateString();
    $end = Carbon::today()->addDays(10)->toDateString();

    // Mock the rental service
    $mock = Mockery::mock(\App\Services\RentalService::class);

    // Simulate an available laptop
    $mock->shouldReceive('isAvailable')
        ->once()
        ->andReturn(true);

    // Simulate no conflicting reservations
    $mock->shouldReceive('hasDateConflict')
        ->once()
        ->with($laptop->id, $start, $end)
        ->andReturn(false);

    // Replace the real service with our mock
    $this->app->instance(
        \App\Services\RentalService::class,
        $mock
    );

    // Attempt the reservation
    $response = $this->actingAs($user)->post(
        route('rentals.store'),
        [
            'laptop_id' => $laptop->id,
            'start_date' => $start,
            'end_date' => $end,
        ]
    );

    // Verify the request was successful
    $response->assertRedirect(route('rentals.index'));

    // Verify the reservation was actually saved
    $this->assertDatabaseHas('rentals', [
        'user_id' => $user->id,
        'laptop_id' => $laptop->id,
        'start_date' => $start,
        'end_date' => $end,
        'status' => 'pending',
    ]);
});
