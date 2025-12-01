<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['nombre' => 'Electrónicos', 'descripcion' => 'Dispositivos electrónicos y gadgets'],
            ['nombre' => 'Ropa', 'descripcion' => 'Prendas de vestir para hombres y mujeres'],
            ['nombre' => 'Hogar', 'descripcion' => 'Artículos para el hogar y decoración'],
            ['nombre' => 'Deportes', 'descripcion' => 'Equipamiento y ropa deportiva'],
            ['nombre' => 'Libros', 'descripcion' => 'Libros de todos los géneros']
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        $this->command->info('✅ 5 categorías creadas exitosamente!');
    }
}