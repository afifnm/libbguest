<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@smkn2ka.sch.id'],
            [
                'name'     => 'Admin Perpustakaan',
                'password' => Hash::make('pustaka2025'),
            ]
        );
    }
}
