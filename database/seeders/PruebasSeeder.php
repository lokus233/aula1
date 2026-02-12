<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PruebasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (app()->environment('local')) {
            DB::table('users')->insert([[
            'name' => 'Admin',
            'email' => 'admin@admin.com',
            'fecha_nacimiento' => '2005-03-16',
            'password' => Hash::make('1234'),
        ],[

            'name' => 'Ivan',
            'email' => 'ivan@gmail.com',
            'fecha_nacimiento' => '2004-06-23',
            'password' => Hash::make('1234'),
        ],
        [
            'name' => 'Pepe',
            'email' => 'pepe@gmail.com',
            'fecha_nacimiento' => '2006-06-13',
            'password' => Hash::make('1234'),
        ],
        [
            'name' => 'Alex',
            'email' => 'alex@gmail.com',
            'fecha_nacimiento' => '2012-06-13',
            'password' => Hash::make('1234'),
        ],
        [
            'name' => 'Lucia',
            'email' => 'lucia@gmail.com',
            'fecha_nacimiento' => '2006-02-13',
            'password' => Hash::make('1234'),
        ],
        [
            'name' => 'Juan',
            'email' => 'juan@gmail.com',
            'fecha_nacimiento' => '2007-02-18',
            'password' => Hash::make('1234'),],
        ]);
        }
    }
}

























