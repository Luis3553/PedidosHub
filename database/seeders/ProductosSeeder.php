<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Producto::insert([
            [
                'nombre' => 'Laptop Gamer',
                'imagen' => null,
                'precio' => 1299.99,
                'cantidad' => 10,
                'descripcion' => 'Laptop potente para gaming',
                'categoria_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Mouse Inalámbrico',
                'imagen' => null,
                'precio' => 29.99,
                'cantidad' => 50,
                'descripcion' => 'Mouse ergonómico inalámbrico',
                'categoria_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Teclado Mecánico',
                'imagen' => null,
                'precio' => 89.99,
                'cantidad' => 30,
                'descripcion' => 'Teclado mecánico retroiluminado',
                'categoria_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Monitor 24"',
                'imagen' => null,
                'precio' => 199.99,
                'cantidad' => 20,
                'descripcion' => 'Monitor Full HD de 24 pulgadas',
                'categoria_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Auriculares Bluetooth',
                'imagen' => null,
                'precio' => 59.99,
                'cantidad' => 40,
                'descripcion' => 'Auriculares con cancelación de ruido',
                'categoria_id' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Cámara Web HD',
                'imagen' => null,
                'precio' => 49.99,
                'cantidad' => 25,
                'descripcion' => 'Cámara web con resolución HD',
                'categoria_id' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Impresora Multifuncional',
                'imagen' => null,
                'precio' => 149.99,
                'cantidad' => 15,
                'descripcion' => 'Impresora con escáner y copiadora',
                'categoria_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Disco Duro Externo 1TB',
                'imagen' => null,
                'precio' => 79.99,
                'cantidad' => 35,
                'descripcion' => 'Disco duro externo con capacidad de 1TB',
                'categoria_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Smartwatch Deportivo',
                'imagen' => null,
                'precio' => 99.99,
                'cantidad' => 20,
                'descripcion' => 'Reloj inteligente con monitor de actividad',
                'categoria_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Altavoz Portátil',
                'imagen' => null,
                'precio' => 39.99,
                'cantidad' => 50,
                'descripcion' => 'Altavoz portátil con Bluetooth',
                'categoria_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Tablet 10"',
                'imagen' => null,
                'precio' => 299.99,
                'cantidad' => 15,
                'descripcion' => 'Tablet con pantalla de 10 pulgadas',
                'categoria_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Cargador Rápido USB-C',
                'imagen' => null,
                'precio' => 19.99,
                'cantidad' => 100,
                'descripcion' => 'Cargador rápido compatible con USB-C',
                'categoria_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Silla Gamer',
                'imagen' => null,
                'precio' => 199.99,
                'cantidad' => 10,
                'descripcion' => 'Silla ergonómica para gamers',
                'categoria_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Router Wi-Fi 6',
                'imagen' => null,
                'precio' => 129.99,
                'cantidad' => 20,
                'descripcion' => 'Router de última generación con Wi-Fi 6',
                'categoria_id' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Tarjeta Gráfica RTX 3060',
                'imagen' => null,
                'precio' => 399.99,
                'cantidad' => 5,
                'descripcion' => 'Tarjeta gráfica de alto rendimiento',
                'categoria_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
