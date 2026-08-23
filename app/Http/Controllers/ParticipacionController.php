<?php

namespace App\Http\Controllers;

use App\Models\Aprendiz;
use App\Models\Mesa;
use App\Models\Participacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ParticipacionController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'codigo' => 'required|uuid',
        ]);

        $aprendizId = session('aprendiz_id');
        $aprendiz = Aprendiz::find($aprendizId);

        if (!$aprendiz) {
            return response()->json([
                'estado' => 'sesion_expirada',
                'mensaje' => 'Tu sesión expiró. Ingresa tu documento nuevamente.',
            ], 401);
        }

        $resultado = DB::transaction(function () use ($validated, $aprendiz) {
            $mesa = Mesa::where('codigo_qr', $validated['codigo'])
                ->lockForUpdate()
                ->first();

            if (!$mesa || !$mesa->activa) {
                return [
                    'estado' => 'invalida',
                    'mensaje' => 'Este código QR no corresponde a ninguna mesa activa.',
                ];
            }

            if ($mesa->tipo === 'obligatoria') {
                $yaReclamada = Participacion::where('aprendiz_id', $aprendiz->id)
                    ->where('mesa_id', $mesa->id)
                    ->lockForUpdate()
                    ->exists();

                if ($yaReclamada) {
                    return [
                        'estado' => 'duplicada',
                        'mesa' => ['nombre' => $mesa->nombre],
                        'mensaje' => "La mesa {$mesa->nombre} ya está registrada en tu progreso.",
                    ];
                }

                $this->registrar($aprendiz, $mesa);

                return [
                    'estado' => 'ok',
                    'tipo_mesa' => 'obligatoria',
                    'mesa' => ['nombre' => $mesa->nombre],
                    'electivas_hechas' => $this->electivasHechas($aprendiz),
                    'mensaje' => "¡Registrado en {$mesa->nombre}!",
                ];
            }

            $hechas = $this->electivasHechas($aprendiz);

            if ($hechas >= 2) {
                return [
                    'estado' => 'limite',
                    'mesa' => ['nombre' => $mesa->nombre],
                    'electivas_hechas' => $hechas,
                    'mensaje' => 'Alcanzaste el máximo de 2 mesas electivas.',
                ];
            }

            $this->registrar($aprendiz, $mesa);
            $hechas++;

            return [
                'estado' => 'ok',
                'tipo_mesa' => 'electiva',
                'mesa' => ['nombre' => $mesa->nombre],
                'electivas_hechas' => $hechas,
                'mensaje' => "¡Registrado en {$mesa->nombre}! Llevas {$hechas} de 2 electivas.",
            ];
        });

        return response()->json($resultado);
    }

    private function registrar(Aprendiz $aprendiz, Mesa $mesa): void
    {
        Participacion::create([
            'aprendiz_id' => $aprendiz->id,
            'mesa_id' => $mesa->id,
            'escaneado_en' => now(),
        ]);
    }

    private function electivasHechas(Aprendiz $aprendiz): int
    {
        return Participacion::where('aprendiz_id', $aprendiz->id)
            ->whereHas('mesa', fn ($q) => $q->where('tipo', 'electiva'))
            ->count();
    }
}
