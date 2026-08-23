@extends('layouts.admin')

@section('titulo', ($editando ? 'Editar' : 'Nueva') . ' Mesa · Panel Fichos')

@section('contenido')
  <div class="topbar" style="margin-bottom:8px;">
    <a href="{{ route('admin.mesas') }}" style="text-decoration:none;color:rgba(239,236,225,.5);font-size:12px;">← MESAS</a>
  </div>
  <h1>{{ $editando ? 'Editar mesa' : 'Nueva mesa' }}</h1>
  <p class="sub">
    @if($editando)
      El QR actual sigue válido si no lo regeneras. Los cambios aplican de inmediato para los aprendices.
    @else
      Al crear la mesa se genera automáticamente su código QR único.
    @endif
  </p>

  @if($errors->any())
    <div class="alerta error">{{ $errors->first() }}</div>
  @endif

  <form method="POST" action="{{ $editando ? route('admin.mesas.update', $mesa) : route('admin.mesas.store') }}" class="panel panel-pad" style="max-width:640px;">
    @csrf
    <label>Nombre de la mesa / actividad</label>
    <input type="text" name="nombre" value="{{ old('nombre', $mesa->nombre) }}" maxlength="100" required autofocus>

    <label style="margin-top:14px;">Descripción (opcional)</label>
    <textarea name="descripcion" rows="2" maxlength="500" style="width:100%;background:var(--panel-2);border:1px solid rgba(255,255,255,.2);border-radius:12px;padding:12px 14px;color:var(--cream);font-size:15px;outline:none;font-family:inherit;" placeholder="Ej: Mesa obligatoria de alimentación">{{ old('descripcion', $mesa->descripcion) }}</textarea>

    <div class="grid-2" style="margin-top:14px;">
      <div>
        <label>Tipo</label>
        <select name="tipo">
          <option value="obligatoria" @selected(old('tipo', $mesa->tipo) === 'obligatoria')>Obligatoria</option>
          <option value="electiva" @selected(old('tipo', $mesa->tipo) === 'electiva')>Electiva</option>
        </select>
      </div>
      <div>
        <label>Orden de aparición</label>
        <input type="text" name="orden" value="{{ old('orden', $mesa->orden) }}" inputmode="numeric" required>
      </div>
    </div>

    <div style="margin-top:14px;">
      <label>Estado</label>
      <select name="activa">
        <option value="1" @selected(old('activa', $mesa->activa) == 1)>Activa (visible para aprendices)</option>
        <option value="0" @selected(old('activa', $mesa->activa) == 0)>Inactiva (oculta)</option>
      </select>
    </div>

    <div style="display:flex;gap:12px;margin-top:22px;align-items:center;flex-wrap:wrap;">
      <button type="submit" class="btn">{{ $editando ? '💾 Guardar cambios' : '➕ Crear mesa con QR' }}</button>
      @if($editando)
        <a href="{{ route('preview.mesas') }}" target="_blank" class="btn secundario mini">🔲 Ver su QR</a>
      @endif
    </div>
  </form>

  @if($editando)
    <form method="POST" action="{{ route('admin.mesas.regenerar', $mesa) }}" style="max-width:640px;margin-top:16px;"
          onsubmit="return confirm('⚠️ Esto invalidará el QR impreso en la mesa física. Tendrás que imprimir y pegar uno nuevo. ¿Continuar?');">
      @csrf
      <button type="submit" class="btn secundario mini" style="color:#f0c96a;">🔄 Regenerar código QR</button>
    </form>
  @endif
@endsection

@push('styles')
<style>
  select{appearance:none;}
  textarea:focus{border-color:var(--mustard);}
</style>
@endpush
