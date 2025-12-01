<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Mostrar formulario de creación
    public function create()
    {
        return view('products.create');
    }

    // Almacenar nuevo producto (MÉTODO STORE)
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0'
        ]);

        $productData = $request->all();
        $productData['status'] = 'activo';

        Product::create($request->all());

        return redirect('/products/create')
            ->with('success', 'Producto creado exitosamente!');
    }
    

    // Mantener los otros métodos
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    public function update(Request $request, $id)
    {
        return "Método update - Actualizar producto";
    }

    public function destroy($id)
    {
        return "Método destroy - Eliminar producto";
    }
    
    public function apiActivos()
    {
        $products = Product::activos()->with('category')->get();
        
        return response()->json([
            'success' => true,
            'message' => 'Productos activos obtenidos correctamente',
            'data' => $products,
            'total' => $products->count()
        ]);
    }
}