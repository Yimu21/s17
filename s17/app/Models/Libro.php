<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Libro extends Model
{
    protected $table = 'tbllibros';

    protected $fillable = [
        'nombre',
        'autor',
        'editorial',
        'edicion',
        'fecha_lanzamiento',
        'imagen_portada',
        'categoria_id',
    ];

    protected $casts = [
        'fecha_lanzamiento' => 'date',
    ];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }
}
