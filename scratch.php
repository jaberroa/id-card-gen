<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$p = App\Models\Personal::find(2);
if($p) { 
    $modules = [
        'Ascenso' => ['grado_nuevo' => 'Capitán', 'fecha' => now()->subDays(10)], 
        'Funcion' => ['denominacion' => 'Comandante', 'fecha_desde' => now()->subDays(20)], 
        'Curso' => ['nombre_curso' => 'Estrategia', 'carga_horaria' => 40], 
        'Licencia' => ['tipo' => 'Enfermedad', 'fecha_inicio' => now()->subDays(5)], 
        'Merito' => ['descripcion' => 'Reconocimiento', 'fecha' => now()->subDays(15)], 
        'Castigo' => ['tipo' => 'Llamado de atención', 'descripcion' => 'Llegada tarde', 'fecha' => now()->subDays(2)], 
        'Reintegro' => ['fecha_reintegro' => now()->subDays(1), 'unidad_asignada' => 'Batallón 1'], 
        'Familiar' => ['parentesco' => 'Esposo(a)', 'apellido' => 'Lopez', 'nombre' => 'Ana'], 
        'Direccion' => ['tipo' => 'Residencial', 'calle' => 'Calle Falsa 123']
    ]; 
    foreach($modules as $m => $data) { 
        $model = 'App\\Models\\' . $m; 
        for($i=0; $i<4; $i++) { 
            $data['personal_id'] = $p->id; 
            if(isset($data['fecha'])) $data['fecha'] = now()->subDays(rand(1, 100));
            $model::create($data); 
        } 
    } 
    echo "Datos insertados para el personal con ID 2.\n";
} else {
    echo "Personal con ID 2 no encontrado.\n";
}
