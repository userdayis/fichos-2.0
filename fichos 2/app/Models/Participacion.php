<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Participacion extends Model
{
    protected $table = 'participaciones';

    public $timestamps = false;

    protected $fillable = [
        'aprendiz_id',
        'mesa_id',
        'escaneado_en',
    ];

    protected $casts = [
        'escaneado_en' => 'datetime',
    ];

    public function aprendiz(): BelongsTo
    {
        return $this->belongsTo(Aprendiz::class);
    }

    public function mesa(): BelongsTo
    {
        return $this->belongsTo(Mesa::class);
    }
}