<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin TripPlan',
            'email' => 'admin@tripplan.test',
            'password' => Hash::make('password'),
            'peran' => 'admin',
        ]);

        User::create([
            'name' => 'Nadia Putri',
            'email' => 'nadia@contoh.id',
            'password' => Hash::make('password'),
            'peran' => 'user',
        ]);
    }
}
