<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('demo.email');
        $password = config('demo.password');

        if (
            ! is_string($email) ||
            ! is_string($password) ||
            $email === '' ||
            $password === ''
        ) {
            return;
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Demo Professor',
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]
        );
    }
}
