@extends('layouts.admin')

@use('Illuminate\Support\Str')

@section('titulo', 'Mesas · Panel Fichos')

@section('contenido')
  <div style="display:flex;align-items:center;gap:14px;flex-wrap:wrap;">
    <h1 style="margin-bottom:0;">Mesas</h1>
    <a href="{{ route('admin.mesas.create') }}" class="btn mini">➕ Nueva mesa</a>
    <a href="{{ route('preview.mesas') }}" target="_blank" class="btn secundario mini">🔲 Ver e imprimir QRs</a>
  </div>
  <p class="sub">{{ $mesas->count() }} mesas configuradas · {{ $totalAprendices }} aprendices registrados.</p>

  @if(session('flash'))
    <div class="alerta ok">✅ {{ session('flash') }}</div>
  @endif
  @if($errors->any())
    <div class="alerta error">{{ $errors->first() }}</div>
  @endif

  <div class="panel">
    <div class="lista">
      @foreach($mesas as $mesa)
        <div class="fila">
          <div class="principal">
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
              <span class="titulo">{{ $mesa->nombre }}</span>
              <span class="badge {{ $mesa->tipo === 'obligatoria' ? 'mostaza' : 'verde' }}">{{ $mesa->tipo }}</span>
              @if($mesa->activa)
                <span class="badge verde">activa</span>
              @else
                <span class="badge rojo">inactiva</span>
              @endunless
            </div>
            <div class="detalle">orden {{ $mesa->orden }}@if($mesa->descripcion) · {{ Str::limit($mesa->descripcion, 60) }}@endif</div>
          </div>
          <div class="acciones">
            <div style="text-align:right;">
              <div style="font-weight:800;font-size:18px;">{{ $mesa->participaciones_count }}</div>
              <div style="font-family:monospace;font-size:10px;text-transform:uppercase;letter-spacing:.1em;color:rgba(239,236,225,.45);">escaneos</div>
            </div>
            <div style="text-align:right;">
              <div style="font-weight:800;font-size:18px;">{{ $mesa->aprendices_unicos_count }}</div>
              <div style="font-family:monospace;font-size:10px;text-transform:uppercase;letter-spacing:.1em;color:rgba(239,236,225,.45);">aprendices</div>
            </div>
            <a href="{{ route('admin.mesas.edit', $mesa) }}" class="btn secundario mini">✏️ Editar</a>
          </div>
        </div>
      @endforeach
    </div>
  </div>
@endsection

@push('styles')
<style>
  .btn.secundario.mini{display:inline-flex;}
</style>
@endpush
