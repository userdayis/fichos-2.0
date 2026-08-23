@extends('layouts.admin')

@section('titulo', 'Dashboard · Panel Fichos')

@section('contenido')
  <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
    <h1 style="margin-bottom:0;">Panel de Administrador</h1>
    <span class="badge verde"><span class="punto-vivo"></span> EN VIVO</span>
  </div>
  <p class="sub">Resumen general del Día del Aprendiz · se actualiza automáticamente.</p>

  <div class="panel" style="padding:16px 22px;margin-bottom:24px;display:flex;align-items:center;gap:14px;flex-wrap:wrap;">
    <strong style="font-size:13.5px;">Acciones rápidas:</strong>
    <a href="{{ route('admin.importar.show') }}" class="btn mini">📥 Importar aprendices</a>
    <a href="{{ route('preview.mesas') }}" class="btn secundario mini" target="_blank">🔲 Ver QRs de mesas</a>
    <a href="{{ route('admin.participaciones') }}" class="btn secundario mini">🔍 Buscar participaciones</a>
  </div>

  <div class="kpis">
    <div class="kpi">
      <div class="icono">🧑‍🎓</div>
      <div class="valor" id="kpi-aprendices">{{ $kpis['aprendices'] }}</div>
      <div class="etiqueta">Aprendices</div>
    </div>
    <div class="kpi">
      <div class="icono">📷</div>
      <div class="valor" id="kpi-escaneos">{{ $kpis['escaneos_totales'] }}</div>
      <div class="etiqueta">Escaneos totales</div>
    </div>
    <div class="kpi">
      <div class="icono">🍽️</div>
      <div class="valor" id="kpi-alimentacion">{{ $kpis['alimentacion_reclamada'] }}</div>
      <div class="etiqueta">Alimentación reclamada</div>
    </div>
    <div class="kpi">
      <div class="icono">🎯</div>
      <div class="valor" id="kpi-electivas">{{ $kpis['escaneos_electivas'] }}</div>
      <div class="etiqueta">Escaneos electivas</div>
    </div>
  </div>

  <div class="panel panel-pad">
    <h2 style="font-size:17px;margin-bottom:4px;">Progreso por mesa</h2>
    <p class="sub" style="margin-bottom:18px;">Obligatoria: % de aprendices que la reclamaron. Electivas: escaneos sobre el total esperado (2 por aprendiz).</p>

    <div class="lista">
      @foreach($mesas as $mesa)
        <div class="fila" data-mesa-id="{{ $mesa->id }}">
          <div class="principal">
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
              <span class="titulo">{{ $mesa->nombre }}</span>
              <span class="badge {{ $mesa->tipo === 'obligatoria' ? 'mostaza' : 'verde' }}">{{ $mesa->tipo }}</span>
              @unless($mesa->activa)
                <span class="badge rojo">inactiva</span>
              @endunless
            </div>
            <div class="detalle">
              <span class="dato-escaneos">{{ $mesa->escaneos }}</span> escaneos ·
              <span class="dato-unicos">{{ $mesa->aprendices_unicos }}</span> aprendices distintos
            </div>
          </div>
          <div style="display:flex;align-items:center;gap:12px;width:min(320px,40%);">
            <div class="progreso-track">
              <div class="progreso-fill {{ $mesa->tipo === 'obligatoria' ? '' : 'mustard' }}" style="width:{{ $mesa->porcentaje }}%;"></div>
            </div>
            <span class="dato-porcentaje" style="font-family:monospace;font-size:13px;font-weight:700;min-width:44px;text-align:right;">{{ $mesa->porcentaje }}%</span>
          </div>
        </div>
      @endforeach
    </div>
  </div>
@endsection

@push('scripts')
<script>
  const STATS_URL = '{{ route("admin.stats") }}';
  const CSRF = document.querySelector('meta[name=csrf-token]');

  function set(id, valor){ const el = document.getElementById(id); if (el) el.textContent = valor; }

  async function refrescar(){
    if (document.hidden) return;
    try {
      const res = await fetch(STATS_URL, {
        headers: { 'Accept':'application/json', 'X-CSRF-TOKEN': CSRF ? CSRF.content : '' }
      });
      const data = await res.json();
      set('kpi-aprendices', data.kpis.aprendices);
      set('kpi-escaneos', data.kpis.escaneos_totales);
      set('kpi-alimentacion', data.kpis.alimentacion_reclamada);
      set('kpi-electivas', data.kpis.escaneos_electivas);

      data.mesas.forEach(m => {
        const fila = document.querySelector('[data-mesa-id="'+m.id+'"]');
        if (!fila) return;
        fila.querySelector('.dato-escaneos').textContent = m.escaneos;
        fila.querySelector('.dato-unicos').textContent = m.aprendices_unicos;
        fila.querySelector('.dato-porcentaje').textContent = m.porcentaje + '%';
        fila.querySelector('.progreso-fill').style.width = m.porcentaje + '%';
      });
    } catch (e) {}
  }

  setInterval(refrescar, 4000);
</script>
@endpush
