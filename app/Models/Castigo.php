<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Castigo extends Model
{
    protected $table = 'castigos';

    protected $fillable = [
        'personal_id', 'tipo', 'fecha', 'numero_acto', 'descripcion', 'dias_arresto',
    ];

    protected function casts(): array
    {
        return ['fecha' => 'date'];
    }

    public function personal(): BelongsTo
    {
        return $this->belongsTo(Personal::class);
    }
}
