<?php

namespace Database\Seeders;

use App\Models\Empleado;
use Illuminate\Database\Seeder;

class EmpleadoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Empleado::query()->insert([
            [
                'cedula' => 'V-12345678',
                'sueldo' => 850.50,
                'activo' => true,
                'fecha_ingreso' => '2022-03-15',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'cedula' => 'V-87654321',
                'sueldo' => 1200.75,
                'activo' => false,
                'fecha_ingreso' => '2021-08-01',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'cedula' => 'V-11223344',
                'sueldo' => 990.00,
                'activo' => true,
                'fecha_ingreso' => '2023-01-10',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
