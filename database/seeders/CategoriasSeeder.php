<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Categoria::insert([
            ['nombre' => 'Miscelaneos', 'descripcion' => 'Productos de diferentes Tipos'],
            ['nombre' => 'Electrónicos', 'descripcion' => 'Dispositivos y accesorios electrónicos'],
            ['nombre' => 'Ropa', 'descripcion' => 'Prendas de vestir y accesorios'],
            ['nombre' => 'Alimentos', 'descripcion' => 'Productos comestibles y bebidas'],
            ['nombre' => 'Hogar', 'descripcion' => 'Artículos para el hogar y decoración'],
            ['nombre' => 'Deportes', 'descripcion' => 'Equipos y accesorios deportivos'],
            ['nombre' => 'Libros', 'descripcion' => 'Libros y material de lectura'],
            ['nombre' => 'Juguetes', 'descripcion' => 'Juguetes y juegos para niños'],
            ['nombre' => 'Salud', 'descripcion' => 'Productos de salud y cuidado personal'],
            ['nombre' => 'Automotriz', 'descripcion' => 'Accesorios y repuestos para vehículos'],
            ['nombre' => 'Mascotas', 'descripcion' => 'Productos para el cuidado de mascotas'],
            ['nombre' => 'Belleza', 'descripcion' => 'Cosméticos y productos de belleza'],
        ]);
    }
}
