<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $categories = Category::all();
        
        $products = [
            // Electrónicos
            ['nombre' => 'iPhone 14', 'descripcion' => 'Smartphone Apple', 'precio' => 999.99, 'stock' => 50, 'category_id' => 1],
            ['nombre' => 'Samsung TV', 'descripcion' => 'Televisor 55" 4K', 'precio' => 699.99, 'stock' => 25, 'category_id' => 1],
            ['nombre' => 'MacBook Pro', 'descripcion' => 'Laptop Apple M2', 'precio' => 1999.99, 'stock' => 15, 'category_id' => 1],
            ['nombre' => 'AirPods', 'descripcion' => 'Audífonos inalámbricos', 'precio' => 179.99, 'stock' => 100, 'category_id' => 1],
            
            // Ropa
            ['nombre' => 'Camisa Casual', 'descripcion' => 'Camisa de algodón', 'precio' => 29.99, 'stock' => 200, 'category_id' => 2],
            ['nombre' => 'Jeans Slim', 'descripcion' => 'Pantalones jeans ajustados', 'precio' => 49.99, 'stock' => 150, 'category_id' => 2],
            ['nombre' => 'Zapatos Deportivos', 'descripcion' => 'Zapatos para correr', 'precio' => 79.99, 'stock' => 80, 'category_id' => 2],
            ['nombre' => 'Chaqueta Invierno', 'descripcion' => 'Abrigo para clima frío', 'precio' => 89.99, 'stock' => 60, 'category_id' => 2],
            
            // Hogar
            ['nombre' => 'Sofá 3 Plazas', 'descripcion' => 'Sofá moderno tela', 'precio' => 499.99, 'stock' => 10, 'category_id' => 3],
            ['nombre' => 'Mesa Centro', 'descripcion' => 'Mesa de living madera', 'precio' => 199.99, 'stock' => 20, 'category_id' => 3],
            ['nombre' => 'Juego de Sábanas', 'descripcion' => 'Sábanas algodón king', 'precio' => 39.99, 'stock' => 75, 'category_id' => 3],
            ['nombre' => 'Lámpara LED', 'descripcion' => 'Lámpara moderna LED', 'precio' => 45.99, 'stock' => 120, 'category_id' => 3],
            
            // Deportes
            ['nombre' => 'Pelota Fútbol', 'descripcion' => 'Balón oficial tamaño 5', 'precio' => 24.99, 'stock' => 90, 'category_id' => 4],
            ['nombre' => 'Raqueta Tenis', 'descripcion' => 'Raqueta profesional', 'precio' => 129.99, 'stock' => 30, 'category_id' => 4],
            ['nombre' => 'Mancuernas 10kg', 'descripcion' => 'Par de mancuernas', 'precio' => 39.99, 'stock' => 50, 'category_id' => 4],
            ['nombre' => 'Bicicleta MTB', 'descripcion' => 'Bicicleta montaña 21v', 'precio' => 299.99, 'stock' => 15, 'category_id' => 4],
            
            // Libros
            ['nombre' => 'Cien Años de Soledad', 'descripcion' => 'Novela Gabriel García Márquez', 'precio' => 19.99, 'stock' => 45, 'category_id' => 5],
            ['nombre' => 'El Alquimista', 'descripcion' => 'Libro Paulo Coelho', 'precio' => 15.99, 'stock' => 60, 'category_id' => 5],
            ['nombre' => 'Harry Potter Pack', 'descripcion' => 'Saga completa 7 libros', 'precio' => 99.99, 'stock' => 25, 'category_id' => 5],
            ['nombre' => 'Cocina Saludable', 'descripcion' => 'Recetas saludables', 'precio' => 24.99, 'stock' => 35, 'category_id' => 5]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        $this->command->info('✅ 20 productos creados exitosamente!');
    }
}