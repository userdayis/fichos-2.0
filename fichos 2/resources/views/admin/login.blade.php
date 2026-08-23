@extends('layouts.admin')

@section('titulo', 'Ingresar Admin · Fichos')

@section('contenido')
  <div class="eyebrow">Panel de coordinación</div>
  <h1>Acceso administrativo</h1>

  <form method="POST" action="{{ route('admin.login.post') }}" class="card" style="max-width:400px;margin:0 auto;">
    @csrf
    <label for="email">Correo</label>
    <input type="email" id="email" name="email" value="{{ old('email') }}" autofocus autocomplete="username">
    <label for="password">Contraseña</label>
    <input type="password" id="password" name="password" autocomplete="current-password">
    @error('email')
      <div class="error-box">{{ $message }}</div>
    @enderror
    <div style="height:6px;"></div>
    <button type="submit" class="btn">Ingresar →</button>
  </form>
@endsection
