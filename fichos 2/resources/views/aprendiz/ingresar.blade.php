@extends('layouts.aprendiz')

@section('titulo', 'Ingresar · Fichos')

@section('contenido')
  <div class="eyebrow">Día del Aprendiz</div>
  <h1>¡Bienvenido!</h1>
  <p class="sub">Ingresa tu número de documento para ver tu progreso y escanear las mesas.</p>

  <form method="POST" action="{{ route('ingresar.post') }}" class="card" style="padding:22px;">
    @csrf
    <label for="documento">Número de documento</label>
    <input type="text" id="documento" name="documento" value="{{ old('documento') }}"
           placeholder="Ej: 1045678901" autofocus autocomplete="off" inputmode="numeric">
    @error('documento')
      <div class="error-box">{{ $message }}</div>
    @enderror
    <div style="height:16px;"></div>
    <button type="submit" class="btn">Ingresar →</button>
  </form>
@endsection
