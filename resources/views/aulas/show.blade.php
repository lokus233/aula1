<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle del Aula</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
     <figure class="p-4">
        <img width="320" height="200"
            src="{{ imagen_url_relativa($aula->imagen) }}"/>
    </figure>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Detalle del aula</h1>
        <a href="{{ route('aulas.index') }}" class="btn btn-secondary">Volver al listado</a>
    </div>

    <div class="card">
        <div class="card-header">
            Aula: {{ $aula->nombre }}
        </div>
        <div class="card-body">
            <p><strong>Nombre:</strong> {{ $aula->nombre }}</p>
            <p><strong>capacidad:</strong> {{ $aula->capacidad }}</p>
            <p><strong>fecha_inicio:</strong> {{ $aula->fecha_inicio }}</p>
            <p><strong>fecha_fin:</strong> {{ $aula->fecha_fin }}</p>
        </div>
        <div class="card-footer d-flex gap-2">
            <a href="{{ route('aulas.edit', $aula->id) }}" class="btn btn-warning">Editar</a>

            <form action="{{ route('aulas.destroy', $aula->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger">Borrar</button>
            </form>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
