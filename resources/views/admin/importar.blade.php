@extends('layouts.admin')

@section('titulo', 'Importar · Panel Fichos')

@section('contenido')
  <h1>Importar aprendices</h1>
  <p class="sub">Carga masiva desde archivo CSV. Si el documento ya existe se actualizan nombre y ficha.</p>

  @if(session('resultado_importacion'))
    @php($res = session('resultado_importacion'))
    <div class="alerta ok">
      ✅ <strong>Importación terminada:</strong> {{ $res['creados'] }} creados, {{ $res['actualizados'] }} actualizados.
      @if(count($res['errores']))
        <br><br><strong>{{ count($res['errores']) }} filas con problemas:</strong><br>
        @foreach($res['errores'] as $e)
          · {{ $e }}<br>
        @endforeach
      @endif
    </div>
  @endif

  @if($errors->any())
    <div class="alerta error">{{ $errors->first() }}</div>
  @endif

  <div class="grid-2">
    <form method="POST" action="{{ route('admin.importar.import') }}" enctype="multipart/form-data" class="panel panel-pad">
      @csrf
      <label>Archivo CSV (máx. 20 MB)</label>
      <input type="file" name="csv" accept=".csv,text/csv" required style="margin-bottom:16px;">
      <button type="submit" class="btn">📥 Importar CSV</button>
    </form>

    <div class="panel panel-pad">
      <label>Formato esperado</label>
      <p style="font-size:13.5px;line-height:1.7;color:rgba(239,236,225,.75);">
        Columnas en este orden (la primera línea de encabezado se ignora si existe):<br><br>
        <span class="badge mostaza">documento</span>
        <span class="badge mostaza">nombre</span>
        <span class="badge mostaza">ficha</span><br><br>
        Ejemplo:<br>
        <code style="display:block;background:var(--panel-2);border-radius:10px;padding:12px;margin-top:8px;font-size:12.5px;font-family:monospace;color:#c9e4b4;">documento,nombre,ficha<br>1002003003,Ana Torres,3012345<br>1002003004,Carlos Ruiz,3012346</code>
      </p>
    </div>
  </div>
@endsection
