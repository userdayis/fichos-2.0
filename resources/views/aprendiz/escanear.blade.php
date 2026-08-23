@extends('layouts.aprendiz')

@section('titulo', 'Escanear Mesa · Fichos')

@section('contenido')
  <div class="topbar">
    <a href="{{ route('progreso') }}" style="font-family:monospace;font-size:11px;color:rgba(246,241,228,.45);text-decoration:none;">← PROGRESO</a>
    <form method="POST" action="{{ route('salir') }}">
      @csrf
      <button type="submit" class="salir">SALIR ✕</button>
    </form>
  </div>

  <div class="eyebrow">Escanear mesa</div>
  <h1>Apunta la cámara</h1>
  <p class="sub">Enfoca el código QR ubicado en la mesa.</p>

  <div id="lector"></div>

  <div id="resultado" class="card oculto">
    <div id="r-icono" class="icono"></div>
    <strong id="r-titulo" style="font-size:17px;"></strong>
    <p id="r-mensaje" style="font-size:13.5px;line-height:1.5;color:rgba(246,241,228,.75);text-align:center;"></p>
    <div class="acciones">
      <button type="button" class="btn" id="btn-otra">📷 Escanear otra mesa</button>
      <a href="{{ route('progreso') }}" class="btn secundario">Ver mi progreso</a>
    </div>
  </div>
@endsection

@push('styles')
<style>
  #lector{width:100%;border-radius:14px;overflow:hidden;background:#000;}
  #lector video{border-radius:14px !important;}
  .oculto{display:none;}
  #resultado{align-items:center;text-align:center;margin-top:16px;}
  .icono{font-size:44px;}
  .acciones{display:flex;flex-direction:column;gap:10px;width:100%;}
  .estado-ok{border-color:rgba(60,143,92,.5);}
  .estado-duplicada{border-color:rgba(231,169,60,.55);}
  .estado-limite,.estado-invalida{border-color:rgba(220,80,80,.45);}
</style>
@endpush

@push('scripts')
<script src="{{ asset('vendor/html5-qrcode.min.js') }}"></script>
<script>
  const lector = new Html5Qrcode('lector');
  const resultado = document.getElementById('resultado');
  let escaneando = false;
  let pausado = false;

  /* ===== Sonidos ===== */
  let audioCtx = null;
  function asegurarAudio(){
    if (!audioCtx) {
      const Ctx = window.AudioContext || window.webkitAudioContext;
      if (!Ctx) return null;
      audioCtx = new Ctx();
    }
    if (audioCtx.state === 'suspended') audioCtx.resume();
    return audioCtx;
  }
  document.addEventListener('touchstart', asegurarAudio, { once:true });
  document.addEventListener('click', asegurarAudio, { once:true });

  function tono(freq, inicio, duracion, tipo, volumen){
    const ctx = audioCtx;
    if (!ctx || ctx.state !== 'running') return;
    const osc = ctx.createOscillator();
    const gain = ctx.createGain();
    const t = ctx.currentTime + inicio;
    osc.type = tipo || 'sine';
    osc.frequency.value = freq;
    gain.gain.setValueAtTime(0.0001, t);
    gain.gain.exponentialRampToValueAtTime(volumen || 0.22, t + 0.02);
    gain.gain.exponentialRampToValueAtTime(0.0001, t + duracion);
    osc.connect(gain);
    gain.connect(ctx.destination);
    osc.start(t);
    osc.stop(t + duracion + 0.05);
  }

  function sonarExito(){
    asegurarAudio();
    tono(880.00, 0.00, 0.14);          /* La5 */
    tono(1318.51, 0.11, 0.28);         /* Mi6 */
  }

  function sonarError(){
    asegurarAudio();
    tono(392.00, 0.00, 0.16, 'triangle', 0.18);   /* Sol4 */
    tono(261.63, 0.16, 0.26, 'triangle', 0.18);   /* Do4 */
  }

  function errorCamara(err){
    let mensaje = 'No pudimos acceder a la cámara.';
    const detalle = (err && err.message ? err.message : String(err)).toLowerCase();

    if (!window.isSecureContext) {
      mensaje = 'La cámara solo funciona sobre conexión segura. Ingresa al sitio con https://';
    } else if (detalle.includes('permission') || detalle.includes('denied') || detalle.includes('notallowed')) {
      mensaje = 'Permiso de cámara denegado. Habilítalo en los ajustes del navegador (ícono 🔒 junto a la dirección) y vuelve a intentar.';
    } else if (detalle.includes('notfound') || detalle.includes('no camera') || detalle.includes('devices')) {
      mensaje = 'No encontramos ninguna cámara en este dispositivo.';
    } else if (detalle.includes('secure') || detalle.includes('https')) {
      mensaje = 'La cámara requiere conexión segura. Ingresa con https://';
    }

    document.getElementById('lector').innerHTML =
      '<p style="padding:24px;color:#f0a5a5;font-size:13.5px;line-height:1.6;">📷 ' + mensaje + '</p>';
  }

  function mostrarResultado(data){
    const estados = {
      ok:          { icono:'✅', clase:'estado-ok',        titulo:'¡Registrado!' },
      duplicada:   { icono:'⚠️', clase:'estado-duplicada', titulo:'Ya la has escaneado' },
      limite:      { icono:'🚫', clase:'estado-limite',    titulo:'Límite alcanzado' },
      invalida:    { icono:'❌', clase:'estado-invalida', titulo:'QR inválido' },
      sesion_expirada:{ icono:'🔒', clase:'estado-limite', titulo:'Sesión expirada' }
    };
    const e = estados[data.estado] || estados.invalida;
    if (data.estado === 'ok') {
      sonarExito();
      if (navigator.vibrate) navigator.vibrate(120);
    } else {
      sonarError();
      if (navigator.vibrate) navigator.vibrate([80, 60, 80]);
    }
    resultado.className = 'card ' + e.clase;
    document.getElementById('r-icono').textContent = e.icono;
    document.getElementById('r-titulo').textContent = e.titulo;
    document.getElementById('r-mensaje').textContent = data.mensaje || '';
    resultado.classList.remove('oculto');
    if (data.estado === 'sesion_expirada') {
      document.getElementById('btn-otra').classList.add('oculto');
      setTimeout(() => window.location.href = '{{ route("ingresar") }}', 2500);
    }
  }

  function mostrarFallo(titulo, mensaje){
    resultado.className = 'card estado-limite';
    document.getElementById('r-icono').textContent = '📡';
    document.getElementById('r-titulo').textContent = titulo;
    document.getElementById('r-mensaje').textContent = mensaje;
    resultado.classList.remove('oculto');
    sonarError();
    if (navigator.vibrate) navigator.vibrate([80, 60, 80]);
  }

  async function registrar(codigo){
    pausado = true;
    try {
      const res = await fetch('{{ route("participaciones.store") }}', {
        method:'POST',
        headers:{
          'Content-Type':'application/json',
          'X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content,
          'Accept':'application/json'
        },
        body:JSON.stringify({ codigo: codigo })
      });

      if (res.status === 419 || res.status === 401) {
        await lector.stop().catch(() => {});
        escaneando = false;
        document.getElementById('lector').style.display = 'none';
        mostrarResultado({
          estado:'sesion_expirada',
          mensaje:'Tu sesión expiró o quedó abierta desde antes. Te llevamos al inicio para que ingreses tu documento otra vez.'
        });
        return;
      }

      let data;
      try {
        data = await res.json();
      } catch (e) {
        throw new Error('respuesta_invalida');
      }

      await lector.stop().catch(() => {});
      escaneando = false;
      document.getElementById('lector').style.display = 'none';
      mostrarResultado(data);
    } catch (err) {
      pausado = false;
      await lector.stop().catch(() => {});
      escaneando = false;
      document.getElementById('lector').style.display = 'none';
      mostrarFallo(
        'Sin conexión',
        'No pudimos registrar el escaneo. Verifica tu internet y toca "Escanear otra mesa" para reintentar.'
      );
    }
  }

  async function iniciar(){
    document.getElementById('lector').style.display = '';
    resultado.classList.add('oculto');
    pausado = false;
    if (!escaneando) {
      try {
        await lector.start(
          { facingMode:'environment' },
          { fps:10, qrbox:{ width:230, height:230 } },
          (texto) => { if (!pausado && texto) registrar(texto); },
          () => {}
        );
        escaneando = true;
      } catch (err) {
        errorCamara(err);
      }
    }
  }

  document.getElementById('btn-otra').addEventListener('click', iniciar);
  iniciar();
</script>
@endpush
