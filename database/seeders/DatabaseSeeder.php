<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Merchant;
use App\Models\Stall;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     * Run the seeder too so you can use it
     */
    public function run(): void
    {
        User::factory()->create([
            'username' => 'admin-webtoko',
            'email' => 'admin@webtoko.com',
            'email_verified_at' => now(),
            'role' => 'admin',
            'password' => Hash::make('adminis123')
        ]);
        User::factory()->create([
            'username' => 'falin.touden',
            'email' => 'falintouden@eyefind.net',
            'email_verified_at' => now(),
            'role' => 'merchant',
            'password' => Hash::make('PASSWORD')
        ]);
    }
}
