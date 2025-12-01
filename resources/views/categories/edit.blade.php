<!DOCTYPE html>
<html>
<head>
    <title>Editar Categoría - Ejercicio 6</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>✏️ Editar Categoría</h1>
        
        <div class="card">
            <div class="card-body">
                <form action="{{ route('categories.update', $category->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre de la Categoría:</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" value="{{ $category->nombre }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="3">{{ $category->descripcion }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-warning">📝 Actualizar Categoría</button>
                    <a href="{{ route('categories.index') }}" class="btn btn-secondary">↩️ Volver</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>