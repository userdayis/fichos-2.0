<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Admin extends Model
{
    use HasFactory;

    public const ROL_SUPERADMIN = 'superadmin';
    public const ROL_COORDINADOR = 'coordinador';
    public const ROL_APOYO = 'apoyo';

    public const ROLES = [
        self::ROL_SUPERADMIN => 'Superadmin',
        self::ROL_COORDINADOR => 'Coordinador',
        self::ROL_APOYO => 'Apoyo',
    ];

    protected $table = 'admins';

    protected $fillable = [
        'email',
        'password',
        'nombre',
        'rol',
        'activo',
        'ultimo_acceso_en',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'activo' => 'boolean',
        'ultimo_acceso_en' => 'datetime',
        'password' => 'hashed',
    ];
}