<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reintegro extends Model
{
    protected $table = 'reintegros';

    protected $fillable = [
        'personal_id', 'fecha_reintegro', 'unidad_asignada', 'referencia_licencia', 'observaciones',
    ];

    protected function casts(): array
    {
        return ['fecha_reintegro' => 'date'];
    }

    public function personal(): BelongsTo
    {
        return $this->belongsTo(Personal::class);
    }
}
