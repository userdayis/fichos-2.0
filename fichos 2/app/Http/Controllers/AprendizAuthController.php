<?php

namespace App\Http\Controllers;

use App\Models\Aprendiz;
use Illuminate\Http\Request;

class AprendizAuthController extends Controller
{
    public function showIngresar()
    {
        if (session('aprendiz_id')) {
            return redirect()->route('progreso');
        }

        return view('aprendiz.ingresar');
    }

    public function ingresar(Request $request)
    {
        $validated = $request->validate([
            'documento' => 'required|string|max:20',
        ], [
            'documento.required' => 'Escribe tu número de documento.',
        ]);

        $aprendiz = Aprendiz::where('documento', $validated['documento'])->first();

        if (!$aprendiz) {
            return back()
                ->withInput()
                ->withErrors(['documento' => 'No encontramos ese documento. Pídele al coordinador que cargue tu información.']);
        }

        if (!$aprendiz->primer_ingreso_en) {
            $aprendiz->update(['primer_ingreso_en' => now()]);
        }

        session(['aprendiz_id' => $aprendiz->id]);

        return redirect()->route('progreso');
    }

    public function salir()
    {
        session()->forget('aprendiz_id');

        return redirect()->route('ingresar');
    }
}
