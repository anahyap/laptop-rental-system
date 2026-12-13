<?php

use App\Models\Laptop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->create());

    Laptop::create([
        'brand' => 'Dell',
        'model' => 'Latitude',
        'serial_number' => 'DL001',
        'daily_rate' => 25,
        'is_available' => true,
    ]);

    Laptop::create([
        'brand' => 'Apple',
        'model' => 'MacBook Pro',
        'serial_number' => 'AP001',
        'daily_rate' => 45,
        'is_available' => true,
    ]);
});

test('users can search laptops by brand', function () {
    $this->get('/laptops?search=Dell')
        ->assertOk()
        ->assertSee('Latitude')
        ->assertDontSee('MacBook Pro');
});

test('users can search laptops by model', function () {
    $this->get('/laptops?search=MacBook')
        ->assertOk()
        ->assertSee('MacBook Pro')
        ->assertDontSee('Latitude');
});

test('users can search laptops by serial number', function () {
    $this->get('/laptops?search=DL001')
        ->assertOk()
        ->assertSee('Latitude')
        ->assertDontSee('MacBook Pro');
});


test('search displays a message when no laptops match', function () {
    $this->get('/laptops?search=UnknownLaptop')
        ->assertOk()
        ->assertSee('No laptops found in inventory.')
        ->assertDontSee('Latitude')
        ->assertDontSee('MacBook Pro');
});


test('empty search displays all laptops', function () {
    $this->get('/laptops?search=')
        ->assertOk()
        ->assertSee('Latitude')
        ->assertSee('MacBook Pro');
});


test('users can search laptops using part of a brand name', function () {
    $this->get('/laptops?search=Del')
        ->assertOk()
        ->assertSee('Latitude')
        ->assertDontSee('MacBook Pro');
});

test('users can search laptops using lowercase text', function () {
    $this->get('/laptops?search=dell')
        ->assertOk()
        ->assertSee('Latitude')
        ->assertDontSee('MacBook Pro');
});

test('search returns all laptops when multiple records match', function () {
    Laptop::create([
        'brand' => 'Dell',
        'model' => 'Inspiron',
        'serial_number' => 'DL002',
        'daily_rate' => 30,
        'is_available' => true,
    ]);

    $this->get('/laptops?search=Dell')
        ->assertOk()
        ->assertSee('Latitude')
        ->assertSee('Inspiron')
        ->assertDontSee('MacBook Pro');
});

