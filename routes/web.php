<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;


// Rutas Ultima actualizacion ejercicio 5
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::resource('categories', CategoryController::class);

// Ruta para probar el scope de precio mínimo Ultima Actualizacion Ejercicio 7
Route::get('/products/precio-minimo/{precio}', function ($precio) {
    $products = \App\Models\Product::precioMinimo($precio)->get();
    
    return response()->json([
        'message' => "Productos con precio mayor o igual a $$precio",
        'total' => $products->count(),
        'products' => $products
    ]);
});
// para probar ruta del api ultima actualizacion ejercicio 9
Route::get('/api/products/activos', [ProductController::class, 'apiActivos']);