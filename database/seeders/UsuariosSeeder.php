<?php

namespace Database\Seeders;

use App\Models\Usuario;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuariosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = Usuario::create([
            'nombre' => 'admin',
            'email' => 'admin@gmail.com',
            'contraseña' => Hash::make('123123'),
            'rol' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $user->assignRole('admin');
    }
}
