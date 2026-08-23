<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $admin = \App\Models\Admin::find(session('admin_id'));

        if (!$admin || !$admin->activo) {
            return redirect()->route('admin.login');
        }

        if ($roles !== [] && !in_array($admin->rol, $roles, true)) {
            abort(403, 'No tienes permisos para acceder a esta sección.');
        }

        return $next($request);
    }
}
