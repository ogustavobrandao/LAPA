<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ModeloAnatomico3D extends Model
{
    use HasFactory;

    protected $table = 'modelos_anatomicos_3d';

    protected $fillable = [
        'titulo',
        'slug',
        'descricao',
        'arquivo_path',
        'preview_image_path',
        'ordem',
        'ativo',
        'animal_id',
        'area_id'
    ];

    protected $casts = [
        'ativo' => 'boolean',
        'ordem' => 'integer',
    ];

    protected static function booted()
    {
        static::saving(function (ModeloAnatomico3D $modelo) {
            if($modelo->isDirty('titulo')){

            }
            $modelo->slug = Str::slug($modelo->animal->slug . '-'. $modelo->titulo);
        });
    }

    public function animal()
    {
        return $this->belongsTo(Animal::class);
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

}
