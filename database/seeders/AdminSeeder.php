<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'roro@gmail.com'],
            [
                'name' => 'roro',
                'phone' => '0702653581',
                'address' => 'Abidjan',
                'role' => 'admin',
                'is_active' => true,
                'password' => '12345678', // Le mot de passe sera automatiquement haché grâce à l'attribut "password" dans le modèle User
            ]
        );
    }
}
