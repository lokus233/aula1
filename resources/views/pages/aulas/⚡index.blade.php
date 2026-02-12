<?php

use Livewire\Component;
use App\Models\Aula;
use Livewire\Attributes\Validate;

new class extends Component
{
    public ?Aula $aula = null;

    #[Validate('required|string|max:255')]
    public string $nombre = '';

    #[Validate('required|integer')]
    public string $capacidad = '';

    #[Validate('required')]
    public string $fecha_inicio = '';

    #[Validate('required')]
    public string $fecha_fin = '';


    public $ver = false;

    public $esEditar = false;

    #[Computed]
    public function aulas(){
        return Aula::all();
    }

    public function editar($id){

        Gate::authorize('esAdmin');
        $aula = Aula::find($id);
        if($aula !== null){
            $this->aula = $aula;
            $this->nombre = $aula->nombre;
            $this->capacidad = $aula->capacidad;
            $this->fecha_inicio = $aula->fecha_inicio;
            $this->fecha_fin = $aula->fecha_fin;
            $this->ver = true;
            $this->esEditar = true;
        }
    }

     public function createUpdate()
    {
        Gate::authorize('esAdmin');

        $this->validate();
        if ($this->aula === null) {
            Aula::create([
                'nombre' => $this->nombre,
                'capacidad' => $this->capacidad,
                'fecha_inicio' => $this->fecha_inicio,
                'fecha_fin' => $this->fecha_fin,
            ]);
        } else {
            $this->aula->nombre = $this->nombre;
            $this->aula->capacidad = $this->capacidad;
            $this->aula->fecha_inicio = $this->fecha_inicio;
            $this->aula->fecha_fin = $this->fecha_fin;
            $this->aula->save();
        }
        $this->resetFormulario();
    }

    public function resetFormulario()
    {
        $this->aula = null;
        $this->nombre = '';
        $this->capacidad = '';
        $this->fecha_inicio = '';
        $this->fecha_fin = '';
        $this->ver = false;
        $this->esEditar = false;
    }

    public function eliminar($id)
    {
        Gate::authorize('esAdmin');

        $aula = Aula::find($id);

        if ($aula !== null) {
            $aula->delete();
        }
    }

    public function crear()
    {
        Gate::authorize('esAdmin');

        $this->resetFormulario();
        $this->ver = true;
        $this->esEditar = false;
    }
};
?>

<div>
    <div class="flex justify-center">
        <div class="mx-auto p-4">
            <h1 class="text-3xl font-bold mb-4">Aulas</h1>
            <table class="table">
                <thead>
                    <th>Nombre</th>
                    <th>capacidad</th>
                    <th>Fecha_inicio</th>
                    <th>Fecha_fin</th>
                    <th>Acciones</th>
                </thead>
                <tbody>
                    @foreach ($this->aulas() as $aula)
                        <tr>
                            <td>{{ $aula->nombre }}</td>
                            <td>{{ $aula->capacidad }}</td>
                            <td>{{ $aula->fecha_inicio }}</td>
                            <td>{{ $aula->fecha_fin }}</td>
                            <td>
                                <div class="flex gap-2">
                                    @can('esAdmin')

                                    <button
                                        class="btn btn-sm btn-info btn-ghost"
                                        wire:click="editar({{ $aula->id }})"
                                    >
                                        Editar
                                    </button>
                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-ghost btn-error"
                                        onclick="return confirm('¿Está seguro de que desea eliminar esta aula?')"
                                        wire:click="eliminar({{ $aula->id }})"
                                    >
                                        Eliminar
                                    </button>
                                    @endcan

                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <button class="btn btn-soft btn-primary mt-4"
                wire:click="crear">
                Dar de alta una nueva desarrolladora
            </button>
        </div>

        <!-- Formulario de creación y edición de desarrolladoras -->
        <div class="w-full max-w-sm mx-auto"{{ $ver ? '' : 'hidden' }}>
            <h2 class="text-2xl font-bold mb-3">{{ $esEditar ? 'Editar un aula' : 'Crear un aula' }}</h2>
            <form class="card bg-base-200 p-6 shadow" wire:submit.prevent="createUpdate">
                <label for="nombre" class="floating-label">
                    <span>nombre:*</span>
                    <input class="input" type="text" id="nombre"
                        name="nombre" wire:model="nombre">
                    @error('nombre')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </label>

                <label for="capacidad" class="floating-label">
                    <span>capacidad:*</span>
                    <input class="input" type="text" id="capacidad"
                        name="capacidad" wire:model="capacidad">
                    @error('capacidad')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </label>
                <label for="fecha_inicio" class="floating-label">
                    <span>fecha_inicio:*</span>
                    <input class="input" type="date" id="fecha_inicio"
                        name="fecha_inicio" wire:model="fecha_inicio">
                    @error('fecha_inicio')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </label>
                <label for="fecha_fin" class="floating-label">
                    <span>fecha_fin:*</span>
                    <input class="input" type="date" id="fecha_fin"
                        name="fecha_fin" wire:model="fecha_fin">
                    @error('fecha_fin')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </label>
                <div class="flex-2 mt-2">
                    <button
                        class="btn btn-soft btn-success"
                        type="submit"
                    >
                        {{ $esEditar ? 'Editar' : 'Crear' }}
                    </button>
                    <button
                        class="btn btn-soft btn-error"
                        type="button"

                        wire:click="resetFormulario"
                    >
                        Cancelar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
