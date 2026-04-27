<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DefaultUsersSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@vorelpos.id',
            'password' => Hash::make('password'),
        ]);
        $admin->assignRole('admin');

        $kasir = User::create([
            'name' => 'Kasir 01',
            'email' => 'kasir@vorelpos.id',
            'password' => Hash::make('password'),
        ]);
        $kasir->assignRole('kasir');
    }
}