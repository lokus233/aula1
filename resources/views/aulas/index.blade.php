<x-app-layout>
<head>
    <meta charset="UTF-8">
    <title>Listado de Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Productos</h1>

    </div>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Capacidad</th>
                <th>Fecha de inicio</th>
                <th>Fecha de fin</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($aulas as $aula)
                <tr>
                    <td>{{ $aula->nombre }}</td>
                    <td>{{ $aula->capacidad }}</td>
                    <td>{{ $aula->fecha_inicio }}</td>
                    <td>{{ $aula->fecha_fin}}</td>

                    <td>
                        <a href="{{ route('aulas.show', $aula) }}" class="btn btn-soft btn-info">Ver aula</a>

                        @can('esAdmin')
                        <a href="{{ route('aulas.edit', $aula->id) }}" class="btn btn-sm btn-warning">Editar</a>

                        <form action="{{ route('aulas.destroy', $aula->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que quieres eliminar este producto?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Borrar</button>
                        </form>
                        @endcan
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</x-app-layout>
