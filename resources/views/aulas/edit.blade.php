<x-app-layout>
    <x-errores />

    <div class="w-full max-w-sm mx-auto">
        <h2 class="text-2xl font-bold mb-3">Editar un aula</h2>
        <form action="{{ route('aulas.update', $aula) }}" method="POST"
            class="card bg-base-200 p-6 shadow">
            @method('PUT')
            @csrf
            <label for="nombre" class="floating-label">
                <span>Nombre:*</span>
                <input class="input" type="text" id="nombre"
                    name="nombre" value="{{ old('nombre', $aula->nombre) }}"><br>
            </label>
            <label for="capacidad" class="floating-label">
                <span>capacidad:</span>
                <input class="input" type="text" id="capacidad"
                    name="capacidad" value="{{ old('capacidad', $aula->capacidad) }}"><br>
            </label>
            <label for="fecha_inicio" class="floating-label">
                <span>fecha de inicio:</span>
                <input class="input" type="text" id="fecha_inicio"
                    name="fecha_inicio" value="{{ old('fecha_inicio', $aula->fecha_inicio) }}"><br>
            </label>
            <label for="fecha_fin" class="floating-label">
                <span>fecha de fin:</span>
                <input class="input" type="text" id="fecha_fin"
                    name="fecha_fin" value="{{ old('fecha_fin', $aula->fecha_fin) }}"><br>
            </label>


            <div class="flex-2">
                <button class="btn btn-soft btn-success"
                    type="submit">Editar</button>
                <a href="/aulas" class="btn btn-soft btn-info">Volver</a>
            </div>
        </form>
    </div>
</x-app-layout>
