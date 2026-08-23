<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Aprendiz;
use Illuminate\Support\Str;
use App\Models\Mesa;
use App\Models\Participacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminPanelController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', $this->datosDashboard());
    }

    public function stats()
    {
        return response()->json($this->datosDashboard());
    }

    private function datosDashboard(): array
    {
        $totalAprendices = Aprendiz::count();
        $totalEscaneos = Participacion::count();
        $alimentacionReclamada = Participacion::whereHas('mesa', fn ($q) => $q->where('tipo', 'obligatoria'))->count();
        $escaneosElectivas = Participacion::whereHas('mesa', fn ($q) => $q->where('tipo', 'electiva'))->count();

        $mesas = Mesa::orderBy('orden')->get()->map(function ($mesa) use ($totalAprendices) {
            $escaneos = $mesa->participaciones()->count();
            $aprendicesUnicos = $mesa->participaciones()->distinct('aprendiz_id')->count('aprendiz_id');
            $porcentaje = $mesa->tipo === 'obligatoria'
                ? ($totalAprendices > 0 ? round($aprendicesUnicos / $totalAprendices * 100) : 0)
                : ($totalAprendices > 0 ? min(100, round($escaneos / ($totalAprendices * 2) * 100)) : 0);

            return [
                'id' => $mesa->id,
                'nombre' => $mesa->nombre,
                'tipo' => $mesa->tipo,
                'activa' => $mesa->activa,
                'escaneos' => $escaneos,
                'aprendices_unicos' => $aprendicesUnicos,
                'porcentaje' => $porcentaje,
            ];
        })->map(fn ($m) => (object) $m);

        return [
            'kpis' => [
                'aprendices' => $totalAprendices,
                'escaneos_totales' => $totalEscaneos,
                'alimentacion_reclamada' => $alimentacionReclamada,
                'escaneos_electivas' => $escaneosElectivas,
            ],
            'mesas' => $mesas,
        ];
    }

    public function importarShow()
    {
        return view('admin.importar');
    }

    public function importar(Request $request)
    {
        $request->validate([
            'csv' => 'required|file|mimes:csv,txt|max:20480',
        ], [
            'csv.required' => 'Selecciona un archivo CSV.',
            'csv.mimes' => 'El archivo debe ser .csv',
            'csv.max' => 'El archivo no debe superar 20 MB.',
        ]);

        $handle = fopen($request->file('csv')->getRealPath(), 'r');
        if ($handle === false) {
            return back()->withErrors(['csv' => 'No se pudo leer el archivo.']);
        }

        $errores = [];
        $fila = 0;
        $validas = [];

        while (($fila_datos = fgetcsv($handle, 2000, ',')) !== false) {
            $fila++;

            if ($fila_datos === [null] || $fila_datos === []) {
                continue;
            }

            $fila_datos = array_map(fn ($v) => trim((string) $v), $fila_datos);

            if ($fila === 1) {
                $fila_datos[0] = preg_replace('/^\x{FEFF}/u', '', $fila_datos[0]);
                if (mb_strtolower($fila_datos[0]) === 'documento') {
                    continue;
                }
            }

            $documento = $fila_datos[0] ?? '';
            $nombre = $fila_datos[1] ?? '';
            $ficha = $fila_datos[2] ?? '';

            if ($documento === '' || $nombre === '') {
                $errores[] = "Fila {$fila}: documento y nombre son obligatorios.";
                continue;
            }

            if (mb_strlen($documento) > 20) {
                $errores[] = "Fila {$fila}: el documento supera 20 caracteres.";
                continue;
            }

            $validas[$documento] = [
                'documento' => $documento,
                'nombre' => mb_substr($nombre, 0, 150),
                'ficha' => $ficha !== '' ? mb_substr($ficha, 0, 30) : null,
            ];
        }

        fclose($handle);

        $existentes = Aprendiz::whereIn('documento', array_keys($validas))->pluck('id', 'documento');

        foreach (array_chunk($validas, 250) as $lote) {
            DB::table('aprendices')->upsert($lote, ['documento'], ['nombre', 'ficha']);
        }

        $creados = 0;
        $actualizados = 0;
        foreach ($validas as $documento => $_) {
            $existentes->has($documento) ? $actualizados++ : $creados++;
        }

        return redirect()->route('admin.importar.show')->with('resultado_importacion', [
            'creados' => $creados,
            'actualizados' => $actualizados,
            'errores' => $errores,
        ]);
    }

    public function aprendices(Request $request)
    {
        $busqueda = trim((string) $request->query('q', ''));

        $aprendices = Aprendiz::withCount('participaciones')
            ->when($busqueda !== '', function ($q) use ($busqueda) {
                $q->where(function ($qq) use ($busqueda) {
                    $qq->where('documento', 'like', "%{$busqueda}%")
                        ->orWhere('nombre', 'like', "%{$busqueda}%")
                        ->orWhere('ficha', 'like', "%{$busqueda}%");
                });
            })
            ->orderBy('nombre')
            ->paginate(20)
            ->withQueryString();

        return view('admin.aprendices', compact('aprendices', 'busqueda'));
    }

    public function aprendicesEdit(Aprendiz $aprendiz)
    {
        return view('admin.aprendiz-form', ['aprendiz' => $aprendiz]);
    }

    public function aprendicesUpdate(Request $request, Aprendiz $aprendiz)
    {
        $validated = $request->validate([
            'documento' => 'required|string|max:20|unique:aprendices,documento,' . $aprendiz->id,
            'nombre' => 'required|string|max:150',
            'correo' => 'nullable|email|max:150',
            'ficha' => 'nullable|string|max:30',
        ], [
            'documento.unique' => 'Ya existe otro aprendiz con ese documento.',
        ]);

        $validated['correo'] = $validated['correo'] ?? null;
        $validated['ficha'] = $validated['ficha'] ?? null;

        $aprendiz->update($validated);

        return redirect()->route('admin.aprendices')->with('flash', 'Datos de ' . $validated['nombre'] . ' actualizados.');
    }

    public function mesas()
    {
        $mesas = Mesa::withCount(['participaciones', 'participaciones as aprendices_unicos_count' => fn ($q) => $q->select(DB::raw('count(distinct aprendiz_id)'))])
            ->orderBy('orden')
            ->get();

        $totalAprendices = Aprendiz::count();

        return view('admin.mesas', compact('mesas', 'totalAprendices'));
    }

    public function mesasCreate()
    {
        $mesa = new Mesa(['tipo' => 'electiva', 'orden' => Mesa::max('orden') + 1, 'activa' => true]);

        return view('admin.mesa-form', ['mesa' => $mesa, 'editando' => false]);
    }

    public function mesasStore(Request $request)
    {
        $validated = $this->validarMesa($request);

        Mesa::create($validated + ['codigo_qr' => Str::uuid()->toString()]);

        return redirect()->route('admin.mesas')->with('flash', "Mesa '{$validated['nombre']}' creada con su QR generado.");
    }

    public function mesasEdit(Mesa $mesa)
    {
        return view('admin.mesa-form', ['mesa' => $mesa, 'editando' => true]);
    }

    public function mesasUpdate(Request $request, Mesa $mesa)
    {
        $validated = $this->validarMesa($request);

        $mesa->update($validated);

        return redirect()->route('admin.mesas')->with('flash', "Mesa '{$validated['nombre']}' actualizada.");
    }

    public function mesasRegenerarQr(Mesa $mesa)
    {
        $mesa->update(['codigo_qr' => Str::uuid()->toString()]);

        return redirect()->route('preview.mesas')->with('flash_qr', "QR de '{$mesa->nombre}' regenerado. Imprime el nuevo código y reemplaza el anterior en la mesa física.");
    }

    private function validarMesa(Request $request): array
    {
        return $request->validate([
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string|max:500',
            'tipo' => 'required|in:obligatoria,electiva',
            'orden' => 'required|integer|min:0',
            'activa' => 'required|boolean',
        ], [
            'tipo.in' => 'El tipo debe ser obligatoria o electiva.',
        ]);
    }

    public function participaciones(Request $request)
    {
        $busqueda = trim((string) $request->query('documento', ''));
        $aprendiz = null;

        if ($busqueda !== '') {
            $aprendiz = Aprendiz::where('documento', $busqueda)->first();
        }

        $mesas = Mesa::where('activa', true)->orderBy('orden')->get();

        return view('admin.participaciones', compact('busqueda', 'aprendiz', 'mesas'));
    }

    public function participacionesRegistrar(Request $request)
    {
        $validated = $request->validate([
            'documento' => 'required|string|max:20',
            'mesa_id' => 'required|integer|exists:mesas,id',
        ], [
            'mesa_id.exists' => 'La mesa seleccionada no existe.',
        ]);

        $aprendiz = Aprendiz::where('documento', $validated['documento'])->first();
        $mesa = Mesa::find($validated['mesa_id']);

        if (!$aprendiz) {
            return back()->withErrors(['documento' => 'No encontramos ningún aprendiz con ese documento.'])->withInput();
        }

        if (!$mesa || !$mesa->activa) {
            return back()->withErrors(['mesa_id' => 'La mesa no está activa.']);
        }

        $yaRegistrada = Participacion::where('aprendiz_id', $aprendiz->id)
            ->where('mesa_id', $mesa->id)
            ->exists();

        if ($yaRegistrada) {
            return back()->withErrors(['mesa_id' => "{$aprendiz->nombre} ya tiene un escaneo registrado en {$mesa->nombre}. Si fue un error, elimina el escaneo anterior primero."])
                ->withInput(['documento' => $validated['documento']]);
        }

        Participacion::create([
            'aprendiz_id' => $aprendiz->id,
            'mesa_id' => $mesa->id,
            'escaneado_en' => now(),
        ]);

        return redirect()->route('admin.participaciones', ['documento' => $aprendiz->documento])
            ->with('flash', "Escaneo registrado manualmente en '{$mesa->nombre}' para {$aprendiz->nombre}.");
    }

    public function participacionesEliminar(Participacion $participacion, Request $request)
    {
        $aprendiz = $participacion->aprendiz;
        $mesaNombre = $participacion->mesa->nombre;

        $participacion->delete();

        if ($request->boolean('desde_participaciones')) {
            return redirect()->route('admin.participaciones', ['documento' => $aprendiz->documento])
                ->with('flash', "Escaneo de '{$mesaNombre}' eliminado. El aprendiz puede escanear esa mesa nuevamente.");
        }

        return back()->with('flash', "Escaneo de '{$mesaNombre}' eliminado. El aprendiz puede escanear esa mesa nuevamente.");
    }

    public function equipo()
    {
        $admins = Admin::orderBy('nombre')->get();

        return view('admin.equipo', compact('admins'));
    }

    public function equipoStore(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:admins,email',
            'password' => 'required|string|min:6',
            'rol' => 'required|in:' . implode(',', array_keys(Admin::ROLES)),
        ], [
            'email.unique' => 'Ya existe una cuenta con ese correo.',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
            'rol.in' => 'El rol seleccionado no es válido.',
        ]);

        Admin::create($validated);

        return redirect()->route('admin.equipo')->with('flash', 'Cuenta creada para ' . $validated['nombre'] . ' con rol ' . Admin::ROLES[$validated['rol']] . '.');
    }

    public function equipoUpdate(Request $request, Admin $admin)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:admins,email,' . $admin->id,
            'password' => 'nullable|string|min:6',
            'rol' => 'required|in:' . implode(',', array_keys(Admin::ROLES)),
            'activo' => 'required|boolean',
        ], [
            'email.unique' => 'Ya existe una cuenta con ese correo.',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
            'rol.in' => 'El rol seleccionado no es válido.',
        ]);

        if ($admin->id === (int) session('admin_id')) {
            if (!$validated['activo']) {
                return back()->withErrors(['activo' => 'No puedes desactivar tu propia cuenta.']);
            }

            if ($validated['rol'] !== Admin::ROL_SUPERADMIN) {
                return back()->withErrors(['rol' => 'No puedes quitarte el rol de superadmin a ti mismo.']);
            }
        }

        if ($validated['password'] === null) {
            unset($validated['password']);
        }

        $admin->update($validated);

        return redirect()->route('admin.equipo')->with('flash', 'Cuenta de ' . $validated['nombre'] . ' actualizada.');
    }

    public function equipoDestroy(Request $request, Admin $admin)
    {
        if ($admin->id === (int) session('admin_id')) {
            return back()->withErrors(['equipo' => 'No puedes eliminar tu propia cuenta.']);
        }

        $nombre = $admin->nombre;
        $admin->delete();

        return redirect()->route('admin.equipo')->with('flash', "Cuenta de {$nombre} eliminada.");
    }
}
