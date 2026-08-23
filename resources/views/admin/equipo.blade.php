@extends('layouts.admin')

@section('titulo', 'Equipo · Panel Fichos')

@section('contenido')
  <h1>Equipo de bienestar</h1>
  <p class="sub">Cuentas con acceso al panel. Crea, edita o desactiva cuentas para todo el equipo.</p>

  @if(session('flash'))
    <div class="alerta ok">✅ {{ session('flash') }}</div>
  @endif

  @if($errors->any())
    <div class="alerta error">{{ $errors->first() }}</div>
  @endif

  <div class="grid-2">
    <div class="panel panel-pad">
      <label>Nueva cuenta</label>
      <form method="POST" action="{{ route('admin.equipo.store') }}" style="display:flex;flex-direction:column;gap:14px;">
        @csrf
        <input type="text" name="nombre" placeholder="Nombre completo" required maxlength="100">
        <input type="email" name="email" placeholder="correo@ejemplo.com" required autocomplete="off">
        <input type="password" name="password" placeholder="Contraseña (mín. 6 caracteres)" required minlength="6" autocomplete="new-password">
        <div>
          <label>Rol</label>
          <select name="rol" required>
            @foreach(\App\Models\Admin::ROLES as $valor => $etiqueta)
              <option value="{{ $valor }}" @selected(old('rol') === $valor || (old('rol') === '' && $valor === \App\Models\Admin::ROL_APOYO))>{{ $etiqueta }}</option>
            @endforeach
          </select>
        </div>
        <button type="submit" class="btn">➕ Crear cuenta</button>
      </form>
    </div>

    <div class="panel panel-pad" style="font-size:13px;line-height:1.8;color:rgba(239,236,225,.7);">
      <label>Roles</label>
      <span class="badge mostaza">Superadmin</span> Todo el panel, incluida la gestión del equipo.<br>
      <span class="badge verde">Coordinador</span> Todo excepto la gestión de cuentas del equipo.<br>
      <span class="badge gris">Apoyo</span> Consultas, corrección de escaneos y edición de aprendices.<br><br>
      <label>Notas</label>
      · Las contraseñas se guardan encriptadas.<br>
      · Al editar una cuenta puedes dejar la contraseña vacía para conservarla.<br>
      · Desactivar una cuenta le quita el acceso sin borrarla.<br>
      · No puedes desactivar, degradar ni eliminar tu propia cuenta.
    </div>
  </div>

  <div style="height:20px;"></div>

  <h2 style="font-size:17px;margin-bottom:14px;">Cuentas registradas ({{ $admins->count() }})</h2>

  <div class="panel">
    <div class="lista">
      @foreach($admins as $admin)
        <div class="fila">
          <div class="user-chip">{{ substr($admin->nombre, 0, 1) }}</div>
          <div class="principal">
            <div class="titulo">
              {{ $admin->nombre }}
              @if($admin->id === (int) session('admin_id'))
                <span class="badge mostaza">TÚ</span>
              @endif
              <span class="badge {{ ['superadmin' => 'mostaza', 'coordinador' => 'verde', 'apoyo' => 'gris'][$admin->rol] ?? 'gris' }}" style="margin-left:6px;">{{ \App\Models\Admin::ROLES[$admin->rol] ?? $admin->rol }}</span>
            </div>
            <div class="detalle">{{ $admin->email }}@if($admin->ultimo_acceso_en) · último acceso {{ $admin->ultimo_acceso_en->format('d/m H:i') }}@else · nunca ha ingresado @endif</div>
          </div>
          <div class="acciones">
            @if($admin->activo)
              <span class="badge verde">activa</span>
            @else
              <span class="badge rojo">inactiva</span>
            @endif
            <button type="button" class="btn secundario mini" onclick="toggleEditar({{ $admin->id }})">✏️ Editar</button>
          </div>
        </div>
        <div id="editar-{{ $admin->id }}" class="oculto" style="border-top:1px solid rgba(255,255,255,.05);background:rgba(13,31,20,.5);">
          <form method="POST" action="{{ route('admin.equipo.update', $admin) }}" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;padding:18px 22px;">
            @csrf
            <div><label>Nombre</label><input type="text" name="nombre" value="{{ $admin->nombre }}" maxlength="100" required></div>
            <div><label>Correo</label><input type="email" name="email" value="{{ $admin->email }}" autocomplete="off" required></div>
            <div><label>Nueva contraseña (opcional)</label><input type="password" name="password" placeholder="Sin cambiar" minlength="6" autocomplete="new-password"></div>
            <div>
              <label>Rol</label>
              <select name="rol" @if($admin->id === (int) session('admin_id')) disabled @endif>
                @foreach(\App\Models\Admin::ROLES as $valor => $etiqueta)
                  <option value="{{ $valor }}" @selected($admin->rol === $valor || old('rol') === $valor)>{{ $etiqueta }}</option>
                @endforeach
              </select>
              @if($admin->id === (int) session('admin_id'))
                <input type="hidden" name="rol" value="{{ $admin->rol }}">
              @endif
            </div>
            <div>
              <label>Estado</label>
              <select name="activo" @if($admin->id === (int) session('admin_id')) disabled @endif>
                <option value="1" @selected($admin->activo)>Activa</option>
                <option value="0" @selected(!$admin->activo)>Inactiva</option>
              </select>
              @if($admin->id === (int) session('admin_id'))
                <input type="hidden" name="activo" value="1">
              @endif
            </div>
            <div style="display:flex;align-items:end;gap:10px;">
              <button type="submit" class="btn mini">Guardar</button>
              <button type="button" class="btn secundario mini" onclick="toggleEditar({{ $admin->id }})">Cancelar</button>
            </div>
          </form>
          <form method="POST" action="{{ route('admin.equipo.destroy', $admin) }}" style="padding:0 22px 18px;" onsubmit="return confirm('¿Eliminar definitivamente la cuenta de {{ $admin->nombre }}?');">
            @csrf
            @unless($admin->id === (int) session('admin_id'))
              <button type="submit" class="btn secundario mini" style="color:#f0a5a5;border-color:rgba(220,80,80,.4);">🗑️ Eliminar cuenta</button>
            @endunless
          </form>
        </div>
      @endforeach
    </div>
  </div>
@endsection

@push('styles')
<style>
  .oculto{display:none;}
  select{appearance:none;}
</style>
@endpush

@push('scripts')
<script>
  function toggleEditar(id){
    document.getElementById('editar-' + id).classList.toggle('oculto');
  }
</script>
@endpush
