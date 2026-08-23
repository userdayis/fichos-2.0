<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Aprendiz extends Model
{
    protected $table = 'aprendices';

    protected $fillable = [
        'documento',
        'nombre',
        'correo',
        'ficha',
        'primer_ingreso_en',
    ];

    protected $casts = [
        'primer_ingreso_en' => 'datetime',
    ];

    public function participaciones(): HasMany
    {
        return $this->hasMany(Participacion::class);
    }
}