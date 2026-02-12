<?php

namespace App\Providers;

use App\Models\Aula;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('aula-create', function (User $user){
            return $user->name == 'Admin';
        });
        Gate::define('aula-update', function (User $user){
            return $user->name == 'Admin';
        });
        Gate::define('aula-destroy', function (User $user){
            return $user->name == 'Admin';
        });

        Gate::define('esAdmin', function(User $user){
            return $user->name === 'Admin';
            });


        Gate::define('ver', function(User $user){
            $dia = Carbon::parse($user->fecha_nacimiento);
            return $dia->dayOfWeek() > 0 && $dia->dayOfWeek() < 6;
        });


        Gate::define('editar', function(User $user){
            $año = Carbon::parse($user->fecha_nacimiento);
            return $año->diffInYears() > 18;
        });

        Gate::define('editar_esta_semana', function(User $user){
            $fecha_naci = Carbon::parse($user->fecha_nacimiento);
            $fecha_cumple_esteaño = $fecha_naci->copy()->year(now()->year);
            $inicioSemana = now()->startOfWeek();
            $finSemana = now()->endOfWeek();
            return $fecha_cumple_esteaño->between($inicioSemana, $finSemana);
        });


        Gate::define('usuarios_aulas', function(User $user, Aula $aula){

            return $user->aulas()->where('aulas.id', $aula->id)->exists();

        });

        }
}
