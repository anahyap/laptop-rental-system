<?php

<<<<<<< HEAD
test('returns a successful response', function () {
    $response = $this->get(route('home'));

    $response->assertOk();
});
=======
namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_returns_a_successful_response(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
    }
}
>>>>>>> d226ccbd0c6dea1d7962d1a3e05d426a382d4a66
