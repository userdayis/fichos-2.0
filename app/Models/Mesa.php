<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mesa extends Model
{
    protected $table = 'mesas';

    protected $fillable = [
        'nombre',
        'descripcion',
        'tipo',
        'codigo_qr',
        'orden',
        'activa',
    ];

    protected $casts = [
        'activa' => 'boolean',
        'orden' => 'integer',
    ];

    public function participaciones(): HasMany
    {
        return $this->hasMany(Participacion::class);
    }

    public function scopeObligatoria($query)
    {
        return $query->where('tipo', 'obligatoria');
    }

    public function scopeElectivas($query)
    {
        return $query->where('tipo', 'electiva');
    }

    public function scopeActivas($query)
    {
        return $query->where('activa', true);
    }
}