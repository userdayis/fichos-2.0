@extends('layouts.aprendiz')

@section('titulo', 'Mi Progreso · Fichos')

@section('contenido')
  <div class="topbar">
    <span style="font-family:monospace;font-size:11px;color:rgba(246,241,228,.45);">FICHO 2.0</span>
    <form method="POST" action="{{ route('salir') }}">
      @csrf
      <button type="submit" class="salir">SALIR ✕</button>
    </form>
  </div>

  <div class="eyebrow">Mi progreso</div>
  <h1>Hola, {{ strtok($aprendiz->nombre, ' ') }} 👋</h1>
  <p class="sub">Doc. {{ $aprendiz->documento }}@if($aprendiz->ficha) · Ficha {{ $aprendiz->ficha }}@endif</p>

  <div class="card" style="margin-bottom:14px; border-color: rgba(231,169,60,.35);">
    <div style="display:flex;justify-content:space-between;align-items:center;">
      <strong>🍽️ Alimentación</strong>
      <span class="chip obligatoria">OBLIGATORIA</span>
    </div>
    @if($alimentacionHecha)
      <div style="color:#6fc48d;font-size:13.5px;">✅ Ya la reclamaste. ¡Buen provecho!</div>
    @else
      <div style="color:var(--amber);font-size:13.5px;">Aún no la has escaneado.</div>
    @endif
  </div>

  <div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;">
      <strong>🎯 Actividades electivas</strong>
      <span class="chip electiva">{{ $electivasHechas->count() }} DE 2</span>
    </div>
    <div class="dots">
      @for($i = 1; $i <= 2; $i++)
        <span class="dot {{ $i <= $electivasHechas->count() ? 'lleno' : '' }}"></span>
      @endfor
    </div>
    @foreach($electivasMesas as $mesa)
      @php
        $veces = $electivasHechas->where('mesa_id', $mesa->id)->count();
      @endphp
      <div style="display:flex;justify-content:space-between;font-size:13.5px;padding:6px 0;border-top:1px solid rgba(246,241,228,.08);">
        <span>{{ $mesa->nombre }}</span>
        <span style="color:{{ $veces > 0 ? '#6fc48d' : 'rgba(246,241,228,.4)' }};">
          {{ $veces > 0 ? ($veces === 1 ? '✓' : '✓ ×'.$veces) : '○ pendiente' }}
        </span>
      </div>
    @endforeach
  </div>

  <div style="height:20px;"></div>
  <a href="{{ route('escanear') }}" class="btn">📷 Escanear QR de una mesa</a>
@endsection

@push('styles')
<style>
  .chip{font-family:monospace;font-size:10px;font-weight:700;letter-spacing:.05em;padding:3px 9px;border-radius:100px;}
  .chip.obligatoria{background:rgba(231,169,60,.16);color:var(--amber);}
  .chip.electiva{background:rgba(60,143,92,.2);color:#6fc48d;}
  .dots{display:flex;gap:8px;}
  .dot{width:12px;height:12px;border-radius:50%;border:2px solid var(--amber);}
  .dot.lleno{background:var(--amber);}
</style>
@endpush
