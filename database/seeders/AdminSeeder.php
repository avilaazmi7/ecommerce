<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'penjual@gmail.com'],
            [
                'name'     => 'Penjual',
                'no_hp'    => '081234567890',
                'password' => Hash::make('123'),
                'role'     => 'penjual',
            ]
        );
    }
}