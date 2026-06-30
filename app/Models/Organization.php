<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    protected $fillable = [
        'name',
        'tagline',
        'website',
        'phone',
        'address_line',
        'logo_path',
    ];

    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class);
    }
}
