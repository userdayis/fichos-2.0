<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminPanelController;
use App\Http\Controllers\AprendizAuthController;
use App\Http\Controllers\ParticipacionController;
use App\Models\Admin;
use App\Models\Mesa;
use Illuminate\Support\Facades\Route;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

Route::get('/', function () {
    return redirect()->route('ingresar');
})->name('inicio');

Route::get('/ping', function () {
    return response('ok')->header('X-Deploy', substr(getenv('RENDER_GIT_COMMIT') ?: 'local', 0, 7));
});

Route::get('/ingresar', [AprendizAuthController::class, 'showIngresar'])->name('ingresar');
Route::post('/ingresar', [AprendizAuthController::class, 'ingresar'])->name('ingresar.post');
Route::post('/salir', [AprendizAuthController::class, 'salir'])->name('salir');

Route::middleware('aprendiz')->group(function () {
    Route::get('/progreso', function () {
        $aprendiz = \App\Models\Aprendiz::findOrFail(session('aprendiz_id'));
        $participaciones = $aprendiz->participaciones()->with('mesa')->get();

        $alimentacionHecha = $participaciones->contains(fn ($p) => $p->mesa->tipo === 'obligatoria');
        $electivasHechas = $participaciones->filter(fn ($p) => $p->mesa->tipo === 'electiva');
        $electivasMesas = Mesa::where('tipo', 'electiva')->where('activa', true)->orderBy('orden')->get();

        return view('aprendiz.progreso', compact(
            'aprendiz',
            'alimentacionHecha',
            'electivasHechas',
            'electivasMesas'
        ));
    })->name('progreso');

    Route::get('/escanear', function () {
        return view('aprendiz.escanear');
    })->name('escanear');

    Route::post('/participaciones', [ParticipacionController::class, 'store'])->name('participaciones.store');
});

Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

Route::middleware('admin')->prefix('admin')->group(function () {
    Route::get('/', [AdminPanelController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/stats', [AdminPanelController::class, 'stats'])->name('admin.stats');
    Route::get('/qrs', function () {
        $mesas = Mesa::where('activa', true)->orderBy('orden')->get();

        $qrs = [];
        foreach ($mesas as $mesa) {
            $qrs[$mesa->id] = QrCode::size(300)
                ->errorCorrection('H')
                ->margin(1)
                ->format('svg')
                ->generate($mesa->codigo_qr);
        }

        return view('preview.mesas', compact('mesas', 'qrs'));
    })->name('preview.mesas');
    Route::get('/importar', [AdminPanelController::class, 'importarShow'])->name('admin.importar.show');
    Route::post('/importar', [AdminPanelController::class, 'importar'])->name('admin.importar.import');
    Route::get('/aprendices', [AdminPanelController::class, 'aprendices'])->name('admin.aprendices');
    Route::get('/aprendices/{aprendiz}/editar', [AdminPanelController::class, 'aprendicesEdit'])->name('admin.aprendices.edit');
    Route::post('/aprendices/{aprendiz}', [AdminPanelController::class, 'aprendicesUpdate'])->name('admin.aprendices.update');
    Route::get('/mesas', [AdminPanelController::class, 'mesas'])->name('admin.mesas');
    Route::get('/mesas/crear', [AdminPanelController::class, 'mesasCreate'])->name('admin.mesas.create');
    Route::post('/mesas', [AdminPanelController::class, 'mesasStore'])->name('admin.mesas.store');
    Route::get('/mesas/{mesa}/editar', [AdminPanelController::class, 'mesasEdit'])->name('admin.mesas.edit');
    Route::post('/mesas/{mesa}', [AdminPanelController::class, 'mesasUpdate'])->name('admin.mesas.update');
    Route::post('/mesas/{mesa}/regenerar-qr', [AdminPanelController::class, 'mesasRegenerarQr'])->name('admin.mesas.regenerar');
    Route::get('/participaciones', [AdminPanelController::class, 'participaciones'])->name('admin.participaciones');
    Route::post('/participaciones/registrar', [AdminPanelController::class, 'participacionesRegistrar'])->name('admin.participaciones.registrar');
    Route::post('/participaciones/{participacion}/eliminar', [AdminPanelController::class, 'participacionesEliminar'])->name('admin.participaciones.eliminar');
    Route::middleware('admin.rol:' . Admin::ROL_SUPERADMIN)->group(function () {
        Route::get('/equipo', [AdminPanelController::class, 'equipo'])->name('admin.equipo');
        Route::post('/equipo', [AdminPanelController::class, 'equipoStore'])->name('admin.equipo.store');
        Route::post('/equipo/{admin}', [AdminPanelController::class, 'equipoUpdate'])->name('admin.equipo.update');
        Route::post('/equipo/{admin}/eliminar', [AdminPanelController::class, 'equipoDestroy'])->name('admin.equipo.destroy');
    });
});
