<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAprendiz
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session('aprendiz_id') || !\App\Models\Aprendiz::find(session('aprendiz_id'))) {
            if ($request->expectsJson()) {
                return response()->json(['estado' => 'sesion_expirada'], 401);
            }

            return redirect()->route('ingresar');
        }

        return $next($request);
    }
}
