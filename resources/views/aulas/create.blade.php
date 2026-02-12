<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Crear Producto</h1>
        <a href="{{ route('aulas.index') }}" class="btn btn-secondary">Volver al listado</a>
    </div>
    <form action="{{ route('aulas.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" name="nombre" id="nombre" value="{{ old('nombre') }}" required>
        </div>

        <div class="mb-3">
            <label for="capacidad" class="form-label">capacidad</label>
            <input type="int" class="form-control" name="capacidad" id="capacidad" value="{{ old('capacidad') }}" required>
        </div>
        <div class="mb-3">
            <label for="fecha_inicio" class="form-label">fecha_inicio</label>
            <input type="date" class="form-control" name="fecha_inicio" id="fecha_inicio" value="{{ old('fecha_inicio') }}" required>
        </div>
        <div class="mb-3">
            <label for="fecha_fin" class="form-label">fecha_fin</label>
            <input type="date" class="form-control" name="fecha_fin" id="fecha_fin" value="{{ old('fecha_fin') }}" required>
        </div>
        <div class="mt-6 mb-4">
                <label for="imagen" class="floating-label">
                    <span>Imagen:</span>
                    <input class="file-input" type="file" id="imagen"
                    name="imagen" value="{{ old('imagen') }}">
                </label>
            </div>
        <button type="submit" class="btn btn-success">Crear Producto</button>
    </form>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
