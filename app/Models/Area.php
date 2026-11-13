<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Area extends Model
{
    protected $fillable = [
        'nome',
        'descricao',
        'slug'
    ];

    public function modelos3d(): HasMany
    {
        return $this->hasMany(ModeloAnatomico3D::class);
    }
}
