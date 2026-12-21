<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrNew(['email' => env('ADMIN_EMAIL', 'admin@fotografer.test')]);

        $user->forceFill([
            'name'              => 'Admin Studio',
            'password'          => Hash::make(env('ADMIN_PASSWORD', 'Admin#12345')),
            'role'              => 'admin',
            'email_verified_at' => now(),
        ])->save();
    }
}