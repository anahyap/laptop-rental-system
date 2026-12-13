
<?php

use App\Models\Laptop;
use App\Models\Rental;
use App\Models\User;
use App\Services\RentalService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;

uses(RefreshDatabase::class);

// Helper: Create a laptop for testing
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

// 1. Successful reservation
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

    $rental = Rental::where('user_id', $user->id)->firstOrFail();

    expect(Carbon::parse($rental->start_date)->toDateString())
        ->toBe($start);

    expect(Carbon::parse($rental->end_date)->toDateString())
        ->toBe($end);
});

// 2. Reject overlapping reservations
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

// 3. Reject unavailable laptops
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

// 4. Cancelled rentals should not block new bookings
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

// 5. Prevent unauthorized access to edit page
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

// 6. Prevent unauthorized deletion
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

// 7. Successfully update reservation dates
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

    // Compare calendar dates regardless of timestamp formatting
    $updatedRental = $rental->fresh();

    expect(Carbon::parse($updatedRental->start_date)->toDateString())
        ->toBe($newStart);

    expect(Carbon::parse($updatedRental->end_date)->toDateString())
        ->toBe($newEnd);
});

// 8. Reject updates that overlap another reservation
test('user cannot update rental to conflicting dates', function () {
    $user = User::factory()->create();
    $laptop = createTestLaptop();

    Rental::create([
        'user_id' => $user->id,
        'laptop_id' => $laptop->id,
        'start_date' => Carbon::today()->addDays(10)->toDateString(),
        'end_date' => Carbon::today()->addDays(15)->toDateString(),
        'status' => 'approved',
    ]);

    $originalStart = Carbon::today()->addDays(2)->toDateString();
    $originalEnd = Carbon::today()->addDays(5)->toDateString();

    $rental = Rental::create([
        'user_id' => $user->id,
        'laptop_id' => $laptop->id,
        'start_date' => $originalStart,
        'end_date' => $originalEnd,
        'status' => 'pending',
    ]);

    $response = $this->actingAs($user)->put(
        route('rentals.update', $rental),
        [
            'start_date' => Carbon::today()->addDays(12)->toDateString(),
            'end_date' => Carbon::today()->addDays(17)->toDateString(),
        ]
    );

    $response->assertSessionHasErrors('start_date');

    // Verify original dates were not changed
    $unchangedRental = $rental->fresh();

    expect(Carbon::parse($unchangedRental->start_date)->toDateString())
        ->toBe($originalStart);

    expect(Carbon::parse($unchangedRental->end_date)->toDateString())
        ->toBe($originalEnd);
});

// 9. Reject invalid date ranges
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

    $response->assertSessionHasErrors('end_date');

    $this->assertDatabaseCount('rentals', 0);
});

// 10. Prevent unauthorized updates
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

    $response->assertForbidden();

    // Ensure unauthorized request did not change the dates
    $unchangedRental = $rental->fresh();

    expect(Carbon::parse($unchangedRental->start_date)->toDateString())
        ->toBe($originalStart);

    expect(Carbon::parse($unchangedRental->end_date)->toDateString())
        ->toBe($originalEnd);
});

// 11. Mocked service reports a reservation conflict
test('rental controller rejects a conflict reported by mocked service', function () {
    $user = User::factory()->create();
    $laptop = createTestLaptop();

    $start = Carbon::today()->addDays(5)->toDateString();
    $end = Carbon::today()->addDays(10)->toDateString();

    $mock = Mockery::mock(RentalService::class);

    $mock->shouldReceive('isAvailable')
        ->once()
        ->andReturn(true);

    $mock->shouldReceive('hasDateConflict')
        ->once()
        ->with($laptop->id, $start, $end)
        ->andReturn(true);

    $this->app->instance(RentalService::class, $mock);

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

// 12. Mocked service allows a successful reservation
test('rental controller creates booking when mocked service reports no conflict', function () {
    $user = User::factory()->create();
    $laptop = createTestLaptop();

    $start = Carbon::today()->addDays(5)->toDateString();
    $end = Carbon::today()->addDays(10)->toDateString();

    $mock = Mockery::mock(RentalService::class);

    $mock->shouldReceive('isAvailable')
        ->once()
        ->andReturn(true);

    $mock->shouldReceive('hasDateConflict')
        ->once()
        ->with($laptop->id, $start, $end)
        ->andReturn(false);

    $this->app->instance(RentalService::class, $mock);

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

    // Verify dates independently of database timestamp formatting
    $savedRental = Rental::where('user_id', $user->id)
        ->where('laptop_id', $laptop->id)
        ->firstOrFail();

    expect(Carbon::parse($savedRental->start_date)->toDateString())
        ->toBe($start);

    expect(Carbon::parse($savedRental->end_date)->toDateString())
        ->toBe($end);
});
