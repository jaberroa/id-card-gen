<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Personal extends Model
{
    protected $table = 'personal';

    protected $fillable = [
        'codigo', 'apellido', 'nombre', 'grado', 'unidad', 'fecha_ingreso', 'estado',
    ];

    protected function casts(): array
    {
        return ['fecha_ingreso' => 'date'];
    }

    public function getNombreCompletoAttribute(): string
    {
        return trim("{$this->nombre} {$this->apellido}");
    }

    public function ascensos(): HasMany
    {
        return $this->hasMany(Ascenso::class, 'personal_id');
    }

    public function funciones(): HasMany
    {
        return $this->hasMany(Funcion::class, 'personal_id');
    }

    public function cursos(): HasMany
    {
        return $this->hasMany(Curso::class, 'personal_id');
    }

    public function licencias(): HasMany
    {
        return $this->hasMany(Licencia::class, 'personal_id');
    }

    public function meritos(): HasMany
    {
        return $this->hasMany(Merito::class, 'personal_id');
    }

    public function castigos(): HasMany
    {
        return $this->hasMany(Castigo::class, 'personal_id');
    }

    public function reintegros(): HasMany
    {
        return $this->hasMany(Reintegro::class, 'personal_id');
    }

    public function familiares(): HasMany
    {
        return $this->hasMany(Familiar::class, 'personal_id');
    }

    public function direcciones(): HasMany
    {
        return $this->hasMany(Direccion::class, 'personal_id');
    }
}
