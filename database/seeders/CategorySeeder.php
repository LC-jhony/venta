<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Electrónica',

                'status' => true,
            ],
            [
                'name' => 'Computadoras y Laptops',

                'status' => true,
            ],
            [
                'name' => 'Teléfonos y Accesorios',

                'status' => true,
            ],
            [
                'name' => 'Electrodomésticos',

                'status' => true,
            ],
            [
                'name' => 'Ropa y Moda',

                'status' => true,
            ],
            [
                'name' => 'Calzado',

                'status' => true,
            ],
            [
                'name' => 'Deportes y Fitness',

                'status' => true,
            ],
            [
                'name' => 'Hogar y Cocina',

                'status' => true,
            ],
            [
                'name' => 'Oficina y Papelería',

                'status' => true,
            ],
            [
                'name' => 'Juguetes y Juegos',

                'status' => true,
            ],
            [
                'name' => 'Libros y Revistas',

                'status' => true,
            ],
            [
                'name' => 'Belleza y Cuidado Personal',

                'status' => true,
            ],
            [
                'name' => 'Alimentos y Bebidas',

                'status' => true,
            ],
            [
                'name' => 'Automotriz',

                'status' => true,
            ],
            [
                'name' => 'Mascotas',

                'status' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        $this->command->info('✅ Categorías creadas: ' . count($categories));
    }
}
