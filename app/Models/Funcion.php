<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Funcion extends Model
{
    protected $table = 'funciones';

    protected $fillable = [
        'personal_id', 'denominacion', 'fecha_desde', 'fecha_hasta', 'unidad', 'documento_respaldo',
    ];

    protected function casts(): array
    {
        return [
            'fecha_desde' => 'date',
            'fecha_hasta' => 'date',
        ];
    }

    public function personal(): BelongsTo
    {
        return $this->belongsTo(Personal::class);
    }
}
