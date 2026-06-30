<?php

namespace Database\Seeders;

use App\Models\Contact;
use App\Models\Organization;
use App\Models\Personal;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $org = Organization::query()->firstOrCreate(
            ['name' => 'Demo Corp'],
            ['tagline' => 'Innovación y equipo', 'phone' => '+52 55 0000 0000']
        );

        Personal::query()->firstOrCreate(
            ['codigo' => 'LEG-DEMO-001'],
            [
                'apellido' => 'Pérez',
                'nombre' => 'Juan',
                'grado' => 'Sgto. 1º',
                'unidad' => 'Batallón de apoyo',
                'fecha_ingreso' => '2018-03-01',
                'estado' => 'activo',
            ]
        );

        Contact::query()->firstOrCreate(
            ['email' => 'maria.demo@example.com'],
            [
                'organization_id' => $org->id,
                'first_name' => 'María',
                'last_name' => 'López',
                'job_title' => 'Diseño de producto',
                'department' => 'Creativo',
                'employee_id' => 'EMP-1001',
                'phone' => '+52 55 1111 2222',
                'card_template' => 'corporate',
            ]
        );
    }
}
