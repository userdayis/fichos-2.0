@extends('layouts.admin')

@section('titulo', 'Participaciones · Panel Fichos')

@section('contenido')
  <h1>Consultar participaciones</h1>
  <p class="sub">Busca un aprendiz por su documento para ver, corregir o registrar sus escaneos.</p>

  @if(session('flash'))
    <div class="alerta ok">✅ {{ session('flash') }}</div>
  @endif

  @if($errors->any())
    <div class="alerta error">{{ $errors->first() }}</div>
  @endif

  <div class="panel panel-pad" style="margin-bottom:18px;">
    <form method="GET" action="{{ route('admin.participaciones') }}" class="buscador-form">
      <input type="text" name="documento" value="{{ $busqueda }}" placeholder="Número de documento..." class="mono" autofocus>
      <button type="submit" class="btn mini">🔍 Buscar</button>
      @if($busqueda !== '')
        <a href="{{ route('admin.participaciones') }}" class="btn secundario mini">Limpiar</a>
      @endif
    </form>
  </div>

  @if($busqueda !== '' && !$aprendiz)
    <div class="alerta error">No encontramos ningún aprendiz con documento "{{ $busqueda }}".</div>
  @endif

  @if($aprendiz)
    <div class="panel panel-pad" style="margin-bottom:18px;display:flex;align-items:center;gap:16px;">
      <div class="user-chip" style="width:46px;height:46px;font-size:18px;">{{ substr($aprendiz->nombre, 0, 1) }}</div>
      <div style="flex:1;">
        <div style="font-weight:700;font-size:17px;">{{ $aprendiz->nombre }}</div>
        <div style="font-family:monospace;font-size:12.5px;color:rgba(239,236,225,.55);">Doc. {{ $aprendiz->documento }}@if($aprendiz->ficha) · Ficha {{ $aprendiz->ficha }}@endif</div>
      </div>
      <a href="{{ route('admin.aprendices', ['q' => $aprendiz->documento]) }}" class="btn secundario mini">Ver en listado</a>
    </div>

    @php
        $participaciones = $aprendiz->participaciones()->with('mesa')->orderBy('escaneado_en')->get();
        $alimentacion = $participaciones->first(fn ($p) => $p->mesa->tipo === 'obligatoria');
        $electivas = $participaciones->filter(fn ($p) => $p->mesa->tipo === 'electiva');
    @endphp

    <div class="kpis" style="grid-template-columns:repeat(auto-fit,minmax(160px,1fr));">
      <div class="kpi">
        <div class="etiqueta">🍽️ Alimentación</div>
        <div style="margin-top:6px;">
          @if($alimentacion)
            <span class="badge verde">✓ RECLAMADA</span>
          @else
            <span class="badge mostaza">PENDIENTE</span>
          @endif
        </div>
      </div>
      <div class="kpi">
        <div class="etiqueta">🎯 Electivas</div>
        <div style="margin-top:6px;"><strong style="font-size:22px;">{{ $electivas->count() }}</strong> <span style="color:rgba(239,236,225,.5);">de 2</span></div>
      </div>
      <div class="kpi">
        <div class="etiqueta">📷 Total escaneos</div>
        <div style="margin-top:6px;"><strong style="font-size:22px;">{{ $participaciones->count() }}</strong></div>
      </div>
    </div>

    <div class="panel">
      <div class="lista">
        @forelse($participaciones as $p)
          <div class="fila">
            <div style="font-size:20px;">{{ $p->mesa->tipo === 'obligatoria' ? '🍽️' : '🎯' }}</div>
            <div class="principal">
              <div class="titulo">{{ $p->mesa->nombre }}
                <span class="badge {{ $p->mesa->tipo === 'obligatoria' ? 'mostaza' : 'verde' }}" style="margin-left:6px;">{{ $p->mesa->tipo }}</span>
              </div>
              <div class="detalle">{{ $p->escaneado_en?->format('d/m/Y H:i:s') ?? '—' }}</div>
            </div>
            <div class="acciones">
              <form method="POST" action="{{ route('admin.participaciones.eliminar', $p) }}" onsubmit="return confirm('¿Eliminar el escaneo de {{ $p->mesa->nombre }}? El aprendiz podrá escanear esta mesa nuevamente.');">
                @csrf
                <input type="hidden" name="desde_participaciones" value="1">
                <button type="submit" class="btn secundario mini" style="color:#f0a5a5;border-color:rgba(220,80,80,.4);">🗑️ Eliminar</button>
              </form>
            </div>
          </div>
        @empty
          <div class="fila" style="justify-content:center;padding:36px;color:rgba(239,236,225,.45);">
            Este aprendiz aún no ha escaneado ninguna mesa.
          </div>
        @endforelse
      </div>
    </div>

    <div class="panel panel-pad" style="margin-top:18px;max-width:640px;">
      <label>Registrar escaneo manualmente</label>
      <p style="font-size:12.5px;color:rgba(239,236,225,.55);margin-bottom:14px;line-height:1.6;">
        Útil si el escaneo falló por error del QR o de la app: registra la asistencia a mano para que el aprendiz no pierda su participación.
      </p>
      <form method="POST" action="{{ route('admin.participaciones.registrar') }}" style="display:flex;gap:12px;flex-wrap:wrap;">
        @csrf
        <input type="text" name="documento" value="{{ old('documento', $aprendiz->documento) }}" required maxlength="20" placeholder="Documento del aprendiz" class="mono" style="flex:1;min-width:160px;">
        <select name="mesa_id" required style="flex:2;min-width:200px;width:auto;">
          <option value="" disabled {{ old('mesa_id') ? '' : 'selected' }}>Selecciona una mesa...</option>
          @foreach($mesas as $mesa)
            <option value="{{ $mesa->id }}" @selected(old('mesa_id') == $mesa->id)>
              [{{ $mesa->tipo === 'obligatoria' ? 'Obligatoria' : 'Electiva' }}] {{ $mesa->nombre }}
            </option>
          @endforeach
        </select>
        <button type="submit" class="btn mini">➕ Registrar</button>
      </form>
    </div>
  @endif
@endsection
