<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Usuario;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         for ($i = 1; $i <= 100; $i++) {
            User::create([
                'name' => 'Usuario' . $i,
                'email' => 'Usuario' . $i . '@exemplo.com',
                'password' => Hash::make('123456')
            ]);
    }
}
}
