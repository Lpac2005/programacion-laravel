<!DOCTYPE html>
<html>
<head>
    <title>Crear Producto - Ejercicio 4</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>🛍️ Crear Nuevo Producto</h1>
        <p class="text-muted">Ejercicio 4 - Formulario para crear productos</p>

        @if(session('success'))
            <div class="alert alert-success">
                ✅ {{ session('success') }}
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h5>Formulario de Producto</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('products.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre del Producto:</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                    </div>

                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="precio" class="form-label">Precio ($):</label>
                        <input type="number" step="0.01" class="form-control" id="precio" name="precio" required>
                    </div>

                    <div class="mb-3">
                        <label for="stock" class="form-label">Stock:</label>
                        <input type="number" class="form-control" id="stock" name="stock" required>
                    </div>

                    <button type="submit" class="btn btn-success">➕ Crear Producto</button>
                    <a href="/" class="btn btn-secondary">Volver al Inicio</a>
                </form>
            </div>
        </div>

        <div class="mt-4">
            <h6>Productos Registrados:</h6>
            @php
                $products = \App\Models\Product::all();
            @endphp
            
            @if($products->count() > 0)
                <ul class="list-group">
                    @foreach($products as $product)
                    <li class="list-group-item">
                        <strong>{{ $product->nombre }}</strong> - 
                        ${{ $product->precio }} - 
                        Stock: {{ $product->stock }}
                    </li>
                    @endforeach
                </ul>
            @else
                <p class="text-muted">No hay productos registrados aún.</p>
            @endif
        </div>
    </div>
</body>
</html>