<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Curso extends Model
{
    protected $table = 'cursos';

    protected $fillable = [
        'personal_id', 'nombre_curso', 'institucion', 'carga_horaria', 'fecha_finalizacion', 'calificacion', 'numero_certificado',
    ];

    protected function casts(): array
    {
        return ['fecha_finalizacion' => 'date'];
    }

    public function personal(): BelongsTo
    {
        return $this->belongsTo(Personal::class);
    }
}
