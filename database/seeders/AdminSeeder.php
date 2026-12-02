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
            ['email' => 'admin@mamahnada.com'],
            [
                'name'     => 'Admin Mamah Nada',
                'email'    => 'admin@mamahnada.com',
                'password' => Hash::make('MamahNada2024!'), // TODO: ganti password setelah deploy
                'role'     => 'admin',
                'phone'    => null,
            ]
        );
    }
}
