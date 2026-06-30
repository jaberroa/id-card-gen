<?php

namespace App\Military;

use App\Models\Ascenso;
use App\Models\Castigo;
use App\Models\Curso;
use App\Models\Direccion;
use App\Models\Familiar;
use App\Models\Funcion;
use App\Models\Licencia;
use App\Models\Merito;
use App\Models\Personal;
use App\Models\Reintegro;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class MilitaryModuleRegistry
{
    private const MODULES = [
        'ascensos' => [
            'title' => 'Ascensos',
            'model' => Ascenso::class,
            'page' => 'pg-asc',
        ],
        'funciones' => [
            'title' => 'Funciones',
            'model' => Funcion::class,
            'page' => 'pg-fun',
        ],
        'cursos' => [
            'title' => 'Cursos',
            'model' => Curso::class,
            'page' => 'pg-cur',
        ],
        'licencias' => [
            'title' => 'Licencias',
            'model' => Licencia::class,
            'page' => 'pg-lic',
        ],
        'meritos' => [
            'title' => 'Méritos',
            'model' => Merito::class,
            'page' => 'pg-mer',
        ],
        'castigos' => [
            'title' => 'Castigos',
            'model' => Castigo::class,
            'page' => 'pg-cas',
        ],
        'reintegros' => [
            'title' => 'Reintegros',
            'model' => Reintegro::class,
            'page' => 'pg-rei',
        ],
        'familiares' => [
            'title' => 'Familiares',
            'model' => Familiar::class,
            'page' => 'pg-fam',
        ],
        'direcciones' => [
            'title' => 'Dirección',
            'model' => Direccion::class,
            'page' => 'pg-dir',
        ],
    ];

    public static function slugs(): array
    {
        return array_keys(self::MODULES);
    }

    public static function exists(string $slug): bool
    {
        return isset(self::MODULES[$slug]);
    }

    public static function assertSlug(string $slug): void
    {
        if (! self::exists($slug)) {
            throw new NotFoundHttpException;
        }
    }

    public static function title(string $slug): string
    {
        return self::MODULES[$slug]['title'];
    }

    /** @return class-string<Model> */
    public static function modelClass(string $slug): string
    {
        return self::MODULES[$slug]['model'];
    }

    public static function pageName(string $slug): string
    {
        return self::MODULES[$slug]['page'];
    }

    public static function paginate(string $slug): LengthAwarePaginator
    {
        $class = self::modelClass($slug);

        return $class::query()
            ->with('personal')
            ->latest('id')
            ->paginate(10, ['*'], self::pageName($slug));
    }

    public static function blankState(string $slug): array
    {
        return match ($slug) {
            'ascensos' => [
                'personal_id' => '',
                'grado_anterior' => '',
                'grado_nuevo' => '',
                'numero_orden' => '',
                'fecha' => '',
                'notas' => '',
            ],
            'funciones' => [
                'personal_id' => '',
                'denominacion' => '',
                'fecha_desde' => '',
                'fecha_hasta' => '',
                'unidad' => '',
                'documento_respaldo' => '',
            ],
            'cursos' => [
                'personal_id' => '',
                'nombre_curso' => '',
                'institucion' => '',
                'carga_horaria' => '',
                'fecha_finalizacion' => '',
                'calificacion' => '',
                'numero_certificado' => '',
            ],
            'licencias' => [
                'personal_id' => '',
                'tipo' => '',
                'fecha_inicio' => '',
                'fecha_fin' => '',
                'autoridad' => '',
                'motivo_resumido' => '',
            ],
            'meritos' => [
                'personal_id' => '',
                'descripcion' => '',
                'fecha' => '',
                'numero_acto' => '',
                'categoria' => '',
            ],
            'castigos' => [
                'personal_id' => '',
                'tipo' => '',
                'fecha' => '',
                'numero_acto' => '',
                'descripcion' => '',
                'dias_arresto' => '',
            ],
            'reintegros' => [
                'personal_id' => '',
                'fecha_reintegro' => '',
                'unidad_asignada' => '',
                'referencia_licencia' => '',
                'observaciones' => '',
            ],
            'familiares' => [
                'personal_id' => '',
                'parentesco' => '',
                'apellido' => '',
                'nombre' => '',
                'fecha_nacimiento' => '',
                'telefono' => '',
                'domicilio' => '',
                'es_contacto_emergencia' => false,
            ],
            'direcciones' => [
                'personal_id' => '',
                'tipo' => '',
                'calle' => '',
                'localidad' => '',
                'provincia' => '',
                'codigo_postal' => '',
                'vigente_desde' => '',
            ],
            default => [],
        };
    }

    /** @return array<string, mixed> */
    public static function rules(string $slug): array
    {
        $pid = ['required', 'integer', Rule::exists('personal', 'id')];

        return match ($slug) {
            'ascensos' => [
                'state.personal_id' => $pid,
                'state.grado_anterior' => ['nullable', 'string', 'max:120'],
                'state.grado_nuevo' => ['required', 'string', 'max:120'],
                'state.numero_orden' => ['nullable', 'string', 'max:120'],
                'state.fecha' => ['required', 'date'],
                'state.notas' => ['nullable', 'string', 'max:5000'],
            ],
            'funciones' => [
                'state.personal_id' => $pid,
                'state.denominacion' => ['required', 'string', 'max:255'],
                'state.fecha_desde' => ['required', 'date'],
                'state.fecha_hasta' => ['nullable', 'date', 'after_or_equal:state.fecha_desde'],
                'state.unidad' => ['nullable', 'string', 'max:160'],
                'state.documento_respaldo' => ['nullable', 'string', 'max:160'],
            ],
            'cursos' => [
                'state.personal_id' => $pid,
                'state.nombre_curso' => ['required', 'string', 'max:255'],
                'state.institucion' => ['nullable', 'string', 'max:255'],
                'state.carga_horaria' => ['nullable', 'integer', 'min:0', 'max:20000'],
                'state.fecha_finalizacion' => ['nullable', 'date'],
                'state.calificacion' => ['nullable', 'string', 'max:64'],
                'state.numero_certificado' => ['nullable', 'string', 'max:120'],
            ],
            'licencias' => [
                'state.personal_id' => $pid,
                'state.tipo' => ['required', 'string', 'max:120'],
                'state.fecha_inicio' => ['required', 'date'],
                'state.fecha_fin' => ['nullable', 'date', 'after_or_equal:state.fecha_inicio'],
                'state.autoridad' => ['nullable', 'string', 'max:160'],
                'state.motivo_resumido' => ['nullable', 'string', 'max:2000'],
            ],
            'meritos' => [
                'state.personal_id' => $pid,
                'state.descripcion' => ['required', 'string', 'max:5000'],
                'state.fecha' => ['required', 'date'],
                'state.numero_acto' => ['nullable', 'string', 'max:120'],
                'state.categoria' => ['nullable', 'string', 'max:120'],
            ],
            'castigos' => [
                'state.personal_id' => $pid,
                'state.tipo' => ['required', 'string', 'max:120'],
                'state.fecha' => ['required', 'date'],
                'state.numero_acto' => ['nullable', 'string', 'max:120'],
                'state.descripcion' => ['required', 'string', 'max:5000'],
                'state.dias_arresto' => ['nullable', 'integer', 'min:0', 'max:3650'],
            ],
            'reintegros' => [
                'state.personal_id' => $pid,
                'state.fecha_reintegro' => ['required', 'date'],
                'state.unidad_asignada' => ['nullable', 'string', 'max:160'],
                'state.referencia_licencia' => ['nullable', 'string', 'max:255'],
                'state.observaciones' => ['nullable', 'string', 'max:5000'],
            ],
            'familiares' => [
                'state.personal_id' => $pid,
                'state.parentesco' => ['required', 'string', 'max:80'],
                'state.apellido' => ['required', 'string', 'max:120'],
                'state.nombre' => ['required', 'string', 'max:120'],
                'state.fecha_nacimiento' => ['nullable', 'date'],
                'state.telefono' => ['nullable', 'string', 'max:64'],
                'state.domicilio' => ['nullable', 'string', 'max:255'],
                'state.es_contacto_emergencia' => ['boolean'],
            ],
            'direcciones' => [
                'state.personal_id' => $pid,
                'state.tipo' => ['required', 'string', 'max:80'],
                'state.calle' => ['required', 'string', 'max:255'],
                'state.localidad' => ['nullable', 'string', 'max:120'],
                'state.provincia' => ['nullable', 'string', 'max:120'],
                'state.codigo_postal' => ['nullable', 'string', 'max:32'],
                'state.vigente_desde' => ['nullable', 'date'],
            ],
            default => [],
        };
    }

    /** @return array<string, mixed> */
    public static function persistable(string $slug, array $state): array
    {
        $base = ['personal_id' => (int) ($state['personal_id'] ?? 0)];

        return match ($slug) {
            'ascensos' => $base + [
                'grado_anterior' => self::emptyToNull($state['grado_anterior'] ?? null),
                'grado_nuevo' => $state['grado_nuevo'],
                'numero_orden' => self::emptyToNull($state['numero_orden'] ?? null),
                'fecha' => $state['fecha'],
                'notas' => self::emptyToNull($state['notas'] ?? null),
            ],
            'funciones' => $base + [
                'denominacion' => $state['denominacion'],
                'fecha_desde' => $state['fecha_desde'],
                'fecha_hasta' => self::emptyToNull($state['fecha_hasta'] ?? null),
                'unidad' => self::emptyToNull($state['unidad'] ?? null),
                'documento_respaldo' => self::emptyToNull($state['documento_respaldo'] ?? null),
            ],
            'cursos' => $base + [
                'nombre_curso' => $state['nombre_curso'],
                'institucion' => self::emptyToNull($state['institucion'] ?? null),
                'carga_horaria' => ($state['carga_horaria'] === '' || $state['carga_horaria'] === null) ? null : (int) $state['carga_horaria'],
                'fecha_finalizacion' => self::emptyToNull($state['fecha_finalizacion'] ?? null),
                'calificacion' => self::emptyToNull($state['calificacion'] ?? null),
                'numero_certificado' => self::emptyToNull($state['numero_certificado'] ?? null),
            ],
            'licencias' => $base + [
                'tipo' => $state['tipo'],
                'fecha_inicio' => $state['fecha_inicio'],
                'fecha_fin' => self::emptyToNull($state['fecha_fin'] ?? null),
                'autoridad' => self::emptyToNull($state['autoridad'] ?? null),
                'motivo_resumido' => self::emptyToNull($state['motivo_resumido'] ?? null),
            ],
            'meritos' => $base + [
                'descripcion' => $state['descripcion'],
                'fecha' => $state['fecha'],
                'numero_acto' => self::emptyToNull($state['numero_acto'] ?? null),
                'categoria' => self::emptyToNull($state['categoria'] ?? null),
            ],
            'castigos' => $base + [
                'tipo' => $state['tipo'],
                'fecha' => $state['fecha'],
                'numero_acto' => self::emptyToNull($state['numero_acto'] ?? null),
                'descripcion' => $state['descripcion'],
                'dias_arresto' => ($state['dias_arresto'] === '' || $state['dias_arresto'] === null) ? null : (int) $state['dias_arresto'],
            ],
            'reintegros' => $base + [
                'fecha_reintegro' => $state['fecha_reintegro'],
                'unidad_asignada' => self::emptyToNull($state['unidad_asignada'] ?? null),
                'referencia_licencia' => self::emptyToNull($state['referencia_licencia'] ?? null),
                'observaciones' => self::emptyToNull($state['observaciones'] ?? null),
            ],
            'familiares' => $base + [
                'parentesco' => $state['parentesco'],
                'apellido' => $state['apellido'],
                'nombre' => $state['nombre'],
                'fecha_nacimiento' => self::emptyToNull($state['fecha_nacimiento'] ?? null),
                'telefono' => self::emptyToNull($state['telefono'] ?? null),
                'domicilio' => self::emptyToNull($state['domicilio'] ?? null),
                'es_contacto_emergencia' => filter_var($state['es_contacto_emergencia'] ?? false, FILTER_VALIDATE_BOOLEAN),
            ],
            'direcciones' => $base + [
                'tipo' => $state['tipo'],
                'calle' => $state['calle'],
                'localidad' => self::emptyToNull($state['localidad'] ?? null),
                'provincia' => self::emptyToNull($state['provincia'] ?? null),
                'codigo_postal' => self::emptyToNull($state['codigo_postal'] ?? null),
                'vigente_desde' => self::emptyToNull($state['vigente_desde'] ?? null),
            ],
            default => $base,
        };
    }

    public static function modelToState(string $slug, Model $model): array
    {
        $state = self::blankState($slug);
        foreach (array_keys($state) as $key) {
            if (! array_key_exists($key, $model->getAttributes())) {
                continue;
            }
            $v = $model->getAttribute($key);
            if ($v instanceof \DateTimeInterface) {
                $v = $v->format('Y-m-d');
            }
            if (is_bool($v)) {
                $state[$key] = $v;
            } elseif ($key === 'personal_id') {
                $state[$key] = (string) $v;
            } else {
                $state[$key] = $v ?? '';
            }
        }

        return $state;
    }

    /** @return list<array{key: string, label: string}> */
    public static function listColumns(string $slug): array
    {
        return match ($slug) {
            'ascensos' => [
                ['key' => 'personal.codigo', 'label' => 'Legajo'],
                ['key' => 'fecha', 'label' => 'Fecha'],
                ['key' => 'grado_nuevo', 'label' => 'Nuevo grado'],
            ],
            'funciones' => [
                ['key' => 'personal.codigo', 'label' => 'Legajo'],
                ['key' => 'denominacion', 'label' => 'Función'],
                ['key' => 'fecha_desde', 'label' => 'Desde'],
            ],
            'cursos' => [
                ['key' => 'personal.codigo', 'label' => 'Legajo'],
                ['key' => 'nombre_curso', 'label' => 'Curso'],
                ['key' => 'fecha_finalizacion', 'label' => 'Finalización'],
            ],
            'licencias' => [
                ['key' => 'personal.codigo', 'label' => 'Legajo'],
                ['key' => 'tipo', 'label' => 'Tipo'],
                ['key' => 'fecha_inicio', 'label' => 'Inicio'],
            ],
            'meritos' => [
                ['key' => 'personal.codigo', 'label' => 'Legajo'],
                ['key' => 'fecha', 'label' => 'Fecha'],
                ['key' => 'categoria', 'label' => 'Categoría'],
            ],
            'castigos' => [
                ['key' => 'personal.codigo', 'label' => 'Legajo'],
                ['key' => 'tipo', 'label' => 'Tipo'],
                ['key' => 'fecha', 'label' => 'Fecha'],
            ],
            'reintegros' => [
                ['key' => 'personal.codigo', 'label' => 'Legajo'],
                ['key' => 'fecha_reintegro', 'label' => 'Reintegro'],
                ['key' => 'unidad_asignada', 'label' => 'Unidad'],
            ],
            'familiares' => [
                ['key' => 'personal.codigo', 'label' => 'Legajo'],
                ['key' => 'parentesco', 'label' => 'Parentesco'],
                ['key' => 'nombre', 'label' => 'Nombre'],
            ],
            'direcciones' => [
                ['key' => 'personal.codigo', 'label' => 'Legajo'],
                ['key' => 'tipo', 'label' => 'Tipo'],
                ['key' => 'calle', 'label' => 'Calle'],
            ],
            default => [],
        };
    }

    private static function emptyToNull(mixed $v): mixed
    {
        return $v === '' ? null : $v;
    }
}
