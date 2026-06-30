<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Merito extends Model
{
    protected $table = 'meritos';

    protected $fillable = [
        'personal_id', 'descripcion', 'fecha', 'numero_acto', 'categoria',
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
