@extends('layouts.admin')

@section('titulo', 'Editar aprendiz · Panel Fichos')

@section('contenido')
  <h1>Editar aprendiz</h1>
  <p class="sub">Actualiza los datos de registro del aprendiz. El documento es su llave de ingreso al sistema.</p>

  @if($errors->any())
    <div class="alerta error">{{ $errors->first() }}</div>
  @endif

  <div class="panel panel-pad" style="max-width:640px;">
    <form method="POST" action="{{ route('admin.aprendices.update', $aprendiz) }}" style="display:flex;flex-direction:column;gap:14px;">
      @csrf
      <div>
        <label>Documento *</label>
        <input type="text" name="documento" value="{{ old('documento', $aprendiz->documento) }}" required maxlength="20" class="mono">
      </div>
      <div>
        <label>Nombre completo *</label>
        <input type="text" name="nombre" value="{{ old('nombre', $aprendiz->nombre) }}" required maxlength="150">
      </div>
      <div>
        <label>Correo</label>
        <input type="email" name="correo" value="{{ old('correo', $aprendiz->correo) }}" maxlength="150">
      </div>
      <div>
        <label>Ficha</label>
        <input type="text" name="ficha" value="{{ old('ficha', $aprendiz->ficha) }}" maxlength="30" class="mono">
      </div>
      <div style="display:flex;gap:10px;">
        <button type="submit" class="btn">💾 Guardar cambios</button>
        <a href="{{ route('admin.aprendices') }}" class="btn secundario">Cancelar</a>
      </div>
    </form>
  </div>

  <div class="panel panel-pad" style="max-width:640px;margin-top:16px;font-size:13px;line-height:1.7;color:rgba(239,236,225,.65);">
    <label>Escaneos del aprendiz</label>
    Tiene {{ $aprendiz->participaciones()->count() }} escaneo(s) registrados.
    Para corregir un escaneo erróneo o registrar uno manual, usa la
    <a href="{{ route('admin.participaciones', ['documento' => $aprendiz->documento]) }}" style="color:var(--mustard);">vista de participaciones</a>.
  </div>
@endsection
