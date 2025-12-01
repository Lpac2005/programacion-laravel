<!DOCTYPE html>
<html>
<head>
    <title>Gestión de Categorías - Ejercicio 6</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>📁 Gestión de Categorías</h1>
        <p class="text-muted">Ejercicio 6 - CRUD Completo para Categorías</p>

        @if(session('success'))
            <div class="alert alert-success">
                ✅ {{ session('success') }}
            </div>
        @endif

        <div class="mb-3">
            <a href="{{ route('categories.create') }}" class="btn btn-primary">➕ Nueva Categoría</a>
            <a href="/" class="btn btn-secondary">🏠 Inicio</a>
        </div>

        @if($categories->count() > 0)
            <div class="card">
                <div class="card-header">
                    <h5>Lista de Categorías</h5>
                </div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Descripción</th>
                                <th>Productos</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $category)
                            <tr>
                                <td>{{ $category->id }}</td>
                                <td>{{ $category->nombre }}</td>
                                <td>{{ $category->descripcion ?? 'Sin descripción' }}</td>
                                <td>
                                    <span class="badge bg-info">{{ $category->products->count() }} productos</span>
                                </td>
                                <td>
                                    <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-warning btn-sm">✏️ Editar</a>
                                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display:inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar categoría?')">🗑️ Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="alert alert-info">
                ℹ️ No hay categorías registradas. <a href="{{ route('categories.create') }}">Crear la primera categoría</a>
            </div>
        @endif
    </div>
</body>
</html>