<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Direccion extends Model
{
    protected $table = 'direcciones';

    protected $fillable = [
        'personal_id', 'tipo', 'calle', 'localidad', 'provincia', 'codigo_postal', 'vigente_desde',
    ];

    protected function casts(): array
    {
        return ['vigente_desde' => 'date'];
    }

    public function personal(): BelongsTo
    {
        return $this->belongsTo(Personal::class);
    }
}
