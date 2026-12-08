<?php

use App\Models\User;
use Mockery\MockInterface;

test('user model formats full name properly', function () {
    // No database or HTTP request needed-just instantiate the model
    $user = new User(['name' => 'Jane Doe']);

    expect($user->name)->toBe('Jane Doe');
});

test('user rental check uses a mock instead of hitting the database', function () {
    // Partial mock on User so i dont need RefereshDatabase
    $user = $this->partialMock(User::class, function (MockInterface $mock) {
        $mock->shouldReceive('hasActiveRental')
            ->once()
            ->andReturn(true);
    });

    expect($user->hasActiveRental())->toBeTrue();
});
