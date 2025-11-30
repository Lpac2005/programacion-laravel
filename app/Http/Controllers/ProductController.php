<?php
namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return "Método index - Listar productos";
    }

    public function store(Request $request)
    {
        return "Método store - Guardar producto";
    }

    public function update(Request $request, $id)
    {
        return "Método update - Actualizar producto";
    }

    public function destroy($id)
    {
        return "Método destroy - Eliminar producto";
    }
}