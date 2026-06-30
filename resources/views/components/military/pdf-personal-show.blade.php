<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Expediente Militar - {{ $personal->codigo }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 12px; color: #333; margin: 0; padding: 0; }
        .header { text-align: center; border-bottom: 2px solid #10b981; padding-bottom: 15px; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 24px; color: #111827; text-transform: uppercase; letter-spacing: 1px; }
        .header p { margin: 5px 0 0; font-size: 14px; color: #6b7280; }
        
        .section-title { font-size: 14px; font-weight: bold; color: #047857; border-bottom: 1px solid #d1d5db; padding-bottom: 5px; margin-top: 25px; margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.5px; }
        
        .info-grid { width: 100%; margin-bottom: 20px; border-collapse: collapse; }
        .info-grid td { padding: 8px 10px; border-bottom: 1px solid #f3f4f6; }
        .info-label { font-weight: bold; color: #4b5563; width: 130px; font-size: 11px; text-transform: uppercase; }
        .info-value { color: #111827; font-size: 13px; }
        
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .data-table th, .data-table td { border: 1px solid #e5e7eb; padding: 8px 10px; text-align: left; }
        .data-table th { background-color: #f9fafb; font-weight: bold; color: #374151; font-size: 11px; text-transform: uppercase; }
        .data-table td { font-size: 12px; color: #1f2937; }
        
        .badge { display: inline-block; padding: 3px 8px; border-radius: 4px; font-size: 10px; font-weight: bold; }
        .badge-activo { background-color: #d1fae5; color: #065f46; }
        .badge-baja { background-color: #fee2e2; color: #991b1b; }
        .badge-licencia { background-color: #fef3c7; color: #92400e; }
        
        .text-red { color: #dc2626; }
        .italic { font-style: italic; color: #6b7280; font-size: 12px; }
        .footer { position: fixed; bottom: -20px; width: 100%; text-align: center; font-size: 10px; color: #9ca3af; border-top: 1px solid #e5e7eb; padding-top: 10px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>EXPEDIENTE MILITAR</h1>
        <p>Documento Oficial | Legajo: <strong>{{ $personal->codigo }}</strong> | Generado: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <div class="section-title">Datos Personales y Militares</div>
    <table class="info-grid">
        <tr>
            <td class="info-label">Apellidos:</td>
            <td class="info-value"><strong>{{ $personal->apellido }}</strong></td>
            <td class="info-label">Nombres:</td>
            <td class="info-value"><strong>{{ $personal->nombre }}</strong></td>
        </tr>
        <tr>
            <td class="info-label">Grado:</td>
            <td class="info-value">{{ $personal->grado ?? 'No asignado' }}</td>
            <td class="info-label">Unidad Actual:</td>
            <td class="info-value">{{ $personal->unidad ?? 'No asignada' }}</td>
        </tr>
        <tr>
            <td class="info-label">Fecha de Ingreso:</td>
            <td class="info-value">{{ $personal->fecha_ingreso ? $personal->fecha_ingreso->format('d/m/Y') : 'Desconocida' }}</td>
            <td class="info-label">Estado:</td>
            <td class="info-value">
                <span class="badge badge-{{ strtolower($personal->estado) }}">{{ strtoupper($personal->estado) }}</span>
            </td>
        </tr>
    </table>

    <div class="section-title">Historial de Ascensos</div>
    @if($personal->ascensos->count() > 0)
    <table class="data-table">
        <thead><tr><th>Fecha</th><th>Grado Nuevo</th><th>Número de Orden</th><th>Notas</th></tr></thead>
        <tbody>
            @foreach($personal->ascensos as $ascenso)
            <tr>
                <td>{{ \Carbon\Carbon::parse($ascenso->fecha)->format('d/m/Y') }}</td>
                <td><strong>{{ $ascenso->grado_nuevo }}</strong></td>
                <td>{{ $ascenso->numero_orden ?? 'N/A' }}</td>
                <td>{{ $ascenso->notas ?? '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else <p class="italic">No registra ascensos.</p> @endif

    <div class="section-title">Funciones y Cargos</div>
    @if($personal->funciones->count() > 0)
    <table class="data-table">
        <thead><tr><th>Desde</th><th>Hasta</th><th>Cargo / Denominación</th><th>Unidad</th></tr></thead>
        <tbody>
            @foreach($personal->funciones as $funcion)
            <tr>
                <td>{{ \Carbon\Carbon::parse($funcion->fecha_desde)->format('d/m/Y') }}</td>
                <td>{{ $funcion->fecha_hasta ? \Carbon\Carbon::parse($funcion->fecha_hasta)->format('d/m/Y') : 'Actual' }}</td>
                <td><strong>{{ $funcion->denominacion }}</strong></td>
                <td>{{ $funcion->unidad }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else <p class="italic">No registra funciones.</p> @endif

    <div class="section-title">Cursos Realizados</div>
    @if($personal->cursos->count() > 0)
    <table class="data-table">
        <thead><tr><th>Finalización</th><th>Nombre del Curso</th><th>Institución</th><th>Carga Horaria</th></tr></thead>
        <tbody>
            @foreach($personal->cursos as $curso)
            <tr>
                <td>{{ $curso->fecha_finalizacion ? \Carbon\Carbon::parse($curso->fecha_finalizacion)->format('d/m/Y') : 'N/A' }}</td>
                <td><strong>{{ $curso->nombre_curso }}</strong></td>
                <td>{{ $curso->institucion ?? '—' }}</td>
                <td>{{ $curso->carga_horaria ? $curso->carga_horaria . ' hrs' : '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else <p class="italic">No registra cursos.</p> @endif

    <div class="section-title">Licencias</div>
    @if($personal->licencias->count() > 0)
    <table class="data-table">
        <thead><tr><th>Inicio</th><th>Fin</th><th>Tipo de Licencia</th><th>Motivo</th></tr></thead>
        <tbody>
            @foreach($personal->licencias as $licencia)
            <tr>
                <td>{{ \Carbon\Carbon::parse($licencia->fecha_inicio)->format('d/m/Y') }}</td>
                <td>{{ $licencia->fecha_fin ? \Carbon\Carbon::parse($licencia->fecha_fin)->format('d/m/Y') : '—' }}</td>
                <td><strong>{{ $licencia->tipo }}</strong></td>
                <td>{{ $licencia->motivo_resumido ?? '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else <p class="italic">No registra licencias.</p> @endif

    <div class="section-title">Méritos y Reconocimientos</div>
    @if($personal->meritos->count() > 0)
    <table class="data-table">
        <thead><tr><th>Fecha</th><th>Categoría</th><th>Descripción</th></tr></thead>
        <tbody>
            @foreach($personal->meritos as $merito)
            <tr>
                <td>{{ \Carbon\Carbon::parse($merito->fecha)->format('d/m/Y') }}</td>
                <td><strong>{{ $merito->categoria ?? 'General' }}</strong></td>
                <td>{{ $merito->descripcion }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else <p class="italic">No registra méritos.</p> @endif

    <div class="section-title">Castigos y Sanciones</div>
    @if($personal->castigos->count() > 0)
    <table class="data-table">
        <thead><tr><th>Fecha</th><th>Tipo</th><th>Días de Arresto</th><th>Motivo</th></tr></thead>
        <tbody>
            @foreach($personal->castigos as $castigo)
            <tr>
                <td class="text-red">{{ \Carbon\Carbon::parse($castigo->fecha)->format('d/m/Y') }}</td>
                <td class="text-red"><strong>{{ $castigo->tipo }}</strong></td>
                <td class="text-red">{{ $castigo->dias_arresto ?? '—' }}</td>
                <td>{{ $castigo->descripcion }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else <p class="italic">No registra castigos.</p> @endif

    <div class="section-title">Reintegros</div>
    @if($personal->reintegros->count() > 0)
    <table class="data-table">
        <thead><tr><th>Fecha Reintegro</th><th>Unidad Asignada</th><th>Observaciones</th></tr></thead>
        <tbody>
            @foreach($personal->reintegros as $reintegro)
            <tr>
                <td>{{ \Carbon\Carbon::parse($reintegro->fecha_reintegro)->format('d/m/Y') }}</td>
                <td><strong>{{ $reintegro->unidad_asignada }}</strong></td>
                <td>{{ $reintegro->observaciones ?? '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else <p class="italic">No registra reintegros.</p> @endif

    <div class="section-title">Familiares y Contactos</div>
    @if($personal->familiares->count() > 0)
    <table class="data-table">
        <thead><tr><th>Nombre Completo</th><th>Parentesco</th><th>Teléfono</th><th>Emergencia</th></tr></thead>
        <tbody>
            @foreach($personal->familiares as $familiar)
            <tr>
                <td><strong>{{ $familiar->nombre }} {{ $familiar->apellido }}</strong></td>
                <td>{{ $familiar->parentesco }}</td>
                <td>{{ $familiar->telefono ?? '—' }}</td>
                <td>
                    @if($familiar->es_contacto_emergencia)
                        <span class="badge badge-baja">SÍ</span>
                    @else
                        —
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else <p class="italic">No registra familiares.</p> @endif

    <div class="section-title">Direcciones</div>
    @if($personal->direcciones->count() > 0)
    <table class="data-table">
        <thead><tr><th>Tipo</th><th>Calle y Número</th><th>Localidad / Provincia</th><th>C.P.</th></tr></thead>
        <tbody>
            @foreach($personal->direcciones as $direccion)
            <tr>
                <td><strong>{{ $direccion->tipo }}</strong></td>
                <td>{{ $direccion->calle }}</td>
                <td>{{ $direccion->localidad }}, {{ $direccion->provincia }}</td>
                <td>{{ $direccion->codigo_postal ?? '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else <p class="italic">No registra direcciones.</p> @endif

    <div class="footer">
        Generado por ID Card Gen System. Este documento es de uso interno.
    </div>

</body>
</html>
