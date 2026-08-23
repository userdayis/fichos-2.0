@extends('layouts.admin')

@section('titulo', 'Aprendices · Panel Fichos')

@section('contenido')
  <h1>Aprendices registrados</h1>
  <p class="sub">{{ $aprendices->total() }} aprendices en total.</p>

  @if(session('flash'))
    <div class="alerta ok">✅ {{ session('flash') }}</div>
  @endif

  @if($errors->any())
    <div class="alerta error">{{ $errors->first() }}</div>
  @endif

  <div class="panel panel-pad" style="margin-bottom:18px;">
    <form method="GET" action="{{ route('admin.aprendices') }}" class="buscador-form">
      <input type="text" name="q" value="{{ $busqueda }}" placeholder="Buscar por documento, nombre o ficha..." autofocus>
      <button type="submit" class="btn mini">🔍 Buscar</button>
      @if($busqueda !== '')
        <a href="{{ route('admin.aprendices') }}" class="btn secundario mini">Limpiar</a>
      @endif
    </form>
  </div>

  <div class="panel">
    <div class="lista">
      @forelse($aprendices as $aprendiz)
        <div class="fila">
          <div class="user-chip" style="width:38px;height:38px;font-size:15px;flex-shrink:0;">{{ substr($aprendiz->nombre, 0, 1) }}</div>
          <div class="principal">
            <div class="titulo">{{ $aprendiz->nombre }}</div>
            <div class="detalle">Doc. {{ $aprendiz->documento }}@if($aprendiz->ficha) · Ficha {{ $aprendiz->ficha }}@endif</div>
          </div>
          <div class="acciones">
            <a href="{{ route('admin.participaciones', ['documento' => $aprendiz->documento]) }}" class="btn secundario mini">
              {{ $aprendiz->participaciones_count }} escaneo(s)
            </a>
            <a href="{{ route('admin.aprendices.edit', $aprendiz) }}" class="btn secundario mini">✏️ Editar</a>
          </div>
        </div>
      @empty
        <div class="fila" style="justify-content:center;padding:36px;color:rgba(239,236,225,.45);">
          @if($busqueda !== '')
            Sin resultados para "{{ $busqueda }}".
          @else
            Aún no hay aprendices. <a href="{{ route('admin.importar.show') }}" style="color:var(--mustard);margin-left:6px;">Importar CSV →</a>
          @endif
        </div>
      @endforelse
    </div>
  </div>

  <div style="margin-top:18px;display:flex;justify-content:center;">
    {{ $aprendices->links('pagination::simple-default') }}
  </div>
@endsection
