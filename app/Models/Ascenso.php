<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ascenso extends Model
{
    protected $table = 'ascensos';

    protected $fillable = [
        'personal_id', 'grado_anterior', 'grado_nuevo', 'numero_orden', 'fecha', 'notas',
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
