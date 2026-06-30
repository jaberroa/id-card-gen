<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Organization;
use App\Models\Contact;
use App\Models\Personal;
use App\Models\Ascenso;
use App\Models\Funcion;
use App\Models\Curso;
use App\Models\Licencia;
use App\Models\Merito;
use App\Models\Castigo;
use App\Models\Reintegro;
use App\Models\Familiar;
use App\Models\Direccion;
use Illuminate\Support\Facades\Schema;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Contact::truncate();
        Organization::truncate();
        Personal::truncate();
        Ascenso::truncate();
        Funcion::truncate();
        Curso::truncate();
        Licencia::truncate();
        Merito::truncate();
        Castigo::truncate();
        Reintegro::truncate();
        Familiar::truncate();
        Direccion::truncate();
        Schema::enableForeignKeyConstraints();

        $org1 = Organization::create(['name' => 'Cuerpo de Seguridad Presidencial', 'tagline' => 'CUSEP']);
        $org2 = Organization::create(['name' => 'Ministerio de Defensa', 'tagline' => 'MIDE']);

        $personals = [
            ['codigo' => 'P-1001', 'apellido' => 'Ramirez', 'nombre' => 'Jose', 'grado' => 'Capitán', 'unidad' => 'Batallón 1', 'estado' => 'activo'],
            ['codigo' => 'P-1002', 'apellido' => 'Torres', 'nombre' => 'Laura', 'grado' => 'Teniente', 'unidad' => 'Batallón 2', 'estado' => 'activo'],
            ['codigo' => 'P-1003', 'apellido' => 'Diaz', 'nombre' => 'Pedro', 'grado' => 'Sargento Mayor', 'unidad' => 'Batallón 1', 'estado' => 'activo'],
            ['codigo' => 'P-1004', 'apellido' => 'Vargas', 'nombre' => 'Elena', 'grado' => 'Cabo', 'unidad' => 'Logística', 'estado' => 'activo'],
            ['codigo' => 'P-1005', 'apellido' => 'Sosa', 'nombre' => 'Miguel', 'grado' => 'Mayor', 'unidad' => 'Inteligencia', 'estado' => 'activo'],
            ['codigo' => 'P-1006', 'apellido' => 'Mendez', 'nombre' => 'Luis', 'grado' => 'Sargento Primero', 'unidad' => 'Fuerzas Especiales', 'estado' => 'activo'],
        ];

        foreach ($personals as $data) {
            $p = Personal::create($data);
            
            // Ascensos
            Ascenso::create([
                'personal_id' => $p->id,
                'grado_anterior' => 'Grado Previo',
                'grado_nuevo' => $p->grado,
                'numero_orden' => 'ORD-' . rand(100, 999),
                'fecha' => now()->subMonths(rand(1, 24))->toDateString()
            ]);

            // Funciones
            Funcion::create([
                'personal_id' => $p->id,
                'denominacion' => 'Comandante de Sección',
                'fecha_desde' => now()->subYears(1)->toDateString(),
                'unidad' => $p->unidad
            ]);

            // Cursos
            Curso::create([
                'personal_id' => $p->id,
                'nombre_curso' => 'Táctica Avanzada',
                'institucion' => 'Escuela Militar',
                'carga_horaria' => 120,
                'fecha_finalizacion' => now()->subMonths(6)->toDateString()
            ]);

            // Licencias
            Licencia::create([
                'personal_id' => $p->id,
                'tipo' => 'Vacaciones',
                'fecha_inicio' => now()->subMonths(2)->toDateString(),
                'fecha_fin' => now()->subMonths(2)->addDays(15)->toDateString(),
                'motivo_resumido' => 'Descanso anual'
            ]);

            // Meritos
            Merito::create([
                'personal_id' => $p->id,
                'descripcion' => 'Mención de Honor por servicio destacado',
                'fecha' => now()->subMonths(10)->toDateString(),
                'categoria' => 'Servicio'
            ]);

            // Castigos
            Castigo::create([
                'personal_id' => $p->id,
                'tipo' => 'Amonestación',
                'fecha' => now()->subMonths(8)->toDateString(),
                'descripcion' => 'Retraso injustificado',
                'dias_arresto' => 0
            ]);

            // Reintegros
            Reintegro::create([
                'personal_id' => $p->id,
                'fecha_reintegro' => now()->subMonths(2)->addDays(16)->toDateString(),
                'unidad_asignada' => $p->unidad
            ]);

            // Familiares
            Familiar::create([
                'personal_id' => $p->id,
                'parentesco' => 'Conyuge',
                'apellido' => $p->apellido,
                'nombre' => 'Maria',
                'es_contacto_emergencia' => true
            ]);

            // Direcciones
            Direccion::create([
                'personal_id' => $p->id,
                'tipo' => 'Residencia',
                'calle' => 'Av. Principal ' . rand(1, 100),
                'localidad' => 'Santo Domingo',
                'provincia' => 'Distrito Nacional'
            ]);
        }

        Contact::create(['organization_id' => $org1->id, 'first_name' => 'Juan', 'last_name' => 'Perez', 'job_title' => 'Oficial']);
        Contact::create(['organization_id' => $org1->id, 'first_name' => 'Maria', 'last_name' => 'Gomez', 'job_title' => 'Sargento']);
        Contact::create(['organization_id' => $org2->id, 'first_name' => 'Carlos', 'last_name' => 'Ruiz', 'job_title' => 'Teniente']);
    }
}
