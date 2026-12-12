<?php

namespace Database\Seeders;

use App\Models\Tarea;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TareaSeeder extends Seeder
{
    public function run(): void
    {
        Tarea::create([
            'fecha_apertura' => '2026-11-02 08:00:00',
            'fecha_cierre' => '2026-11-09 23:59:00',
            'activo' =>false,
            'observaciones' => 'Instalacion de laravel y desarrollo colaborativo',
        ]);

        Tarea::create([
            'fecha_apertura' => '2026-11-05 08:00:00',
            'fecha_cierre' => '2026-11-12 23:59:00',
            'activo' =>false,
            'observaciones' => 'Configuracion del proyecto',
        ]);

        Tarea::create([
            'fecha_apertura' => '2026-11-09 08:00:00',
            'fecha_cierre' => '2026-11-16 23:59:00',
            'activo' =>true,
            'observaciones' => 'Rutas',
        ]);
    }
}
