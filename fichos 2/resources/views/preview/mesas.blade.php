<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mesas — Preview FASE 1</title>
<style>
  :root{
    --forest:#12271B; --forest-2:#1B3A26; --cream:#F6F1E4;
    --amber:#E7A93C; --ok:#3C8F5C;
  }
  *{box-sizing:border-box;margin:0;padding:0;}
  body{
    background:radial-gradient(circle at 20% 10%, rgba(231,169,60,0.08), transparent 40%), var(--forest);
    color:var(--cream); font-family:system-ui,-apple-system,sans-serif;
    min-height:100vh; padding:24px 16px 60px;
  }
  .wrap{max-width:720px;margin:0 auto;}
  .eyebrow{font-size:11px;letter-spacing:.18em;text-transform:uppercase;color:var(--amber);margin-bottom:8px;font-family:monospace;text-align:center;}
  h1{font-size:clamp(24px,4vw,34px);text-align:center;margin-bottom:6px;letter-spacing:-0.01em;}
  .sub{color:rgba(246,241,228,.6);font-size:13.5px;text-align:center;margin-bottom:32px;}
  .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:16px;}
  .card{
    background:rgba(246,241,228,.06);border:1px solid rgba(246,241,228,.12);
    border-radius:14px;padding:20px;display:flex;flex-direction:column;align-items:center;gap:12px;
  }
  .card.obligatoria{border-color:rgba(231,169,60,.45);}
  .qr{background:#fff;padding:10px;border-radius:10px;width:180px;height:180px;display:flex;align-items:center;justify-content:center;}
  .qr svg{width:100%;height:100%;}
  .nombre{font-weight:700;font-size:15px;}
  .badge{font-family:monospace;font-size:10px;font-weight:700;letter-spacing:.05em;padding:4px 9px;border-radius:100px;}
  .badge.obligatoria{background:rgba(231,169,60,.16);color:var(--amber);}
  .badge.electiva{background:rgba(60,143,92,.2);color:#6fc48d;}
  .uuid{font-family:monospace;font-size:9.5px;color:rgba(246,241,228,.35);word-break:break-all;text-align:center;line-height:1.4;}
  footer{text-align:center;font-family:monospace;font-size:11px;color:rgba(246,241,228,.35);margin-top:36px;}

  .btn-ampliar{
    font-family:monospace;font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;
    background:transparent;color:var(--cream);border:1px solid rgba(246,241,228,.25);
    border-radius:8px;padding:7px 14px;cursor:pointer;transition:border-color .15s, color .15s;
  }
  .btn-ampliar:hover{border-color:var(--amber);color:var(--amber);}

  /* Modal */
  .overlay{
    display:none;position:fixed;inset:0;z-index:50;
    background:rgba(10,20,14,.88);backdrop-filter:blur(4px);
    align-items:center;justify-content:center;padding:24px;
  }
  .overlay.open{display:flex;}
  .modal{
    position:relative;background:#fff;color:#12271B;border-radius:16px;
    width:min(560px,100%);max-height:92vh;overflow:auto;
    padding:36px 32px 28px;display:flex;flex-direction:column;align-items:center;gap:14px;
    text-align:center;
  }
  .modal .qr-grande{width:min(420px,72vw);aspect-ratio:1/1;background:#fff;}
  .modal .qr-grande svg{width:100%;height:100%;}
  .modal .nombre{font-size:22px;}
  .modal .uuid{color:rgba(18,39,27,.45);}
  .btn-cerrar{
    position:absolute;top:10px;right:12px;background:none;border:none;
    font-size:26px;line-height:1;color:rgba(18,39,27,.4);cursor:pointer;
  }
  .btn-cerrar:hover{color:#12271B;}
  .btn-imprimir{
    margin-top:6px;background:var(--forest-2);color:var(--cream);
    border:none;border-radius:9px;padding:11px 22px;font-size:13.5px;font-weight:700;
    letter-spacing:.03em;cursor:pointer;
  }
  .btn-imprimir:hover{background:var(--forest);}

  @media print{
    body{background:#fff !important;padding:0;}
    .wrap{display:none;}
    .overlay{display:flex !important;position:static;background:#fff !important;backdrop-filter:none;padding:0;}
    .modal{box-shadow:none;width:auto;max-height:none;padding:16px;border-radius:0;}
    .btn-cerrar,.btn-imprimir,.modal .badge{display:none;}
    .modal .uuid{display:block !important;}
  }
</style>
</head>
<body>
<div class="wrap">
  <div style="text-align:center;margin-bottom:18px;">
    <a href="/admin" style="font-family:monospace;font-size:11px;color:#E7A93C;text-decoration:none;letter-spacing:.1em;">← VOLVER AL PANEL</a>
  </div>
  <div class="eyebrow">Solo administradores · Impresión de mesas físicas</div>
  <h1>Mesas y códigos QR</h1>
  <p class="sub">Estos códigos son privados: cada uno se imprime y pega en su mesa física. No compartir fuera del equipo organizador.</p>

  @if(session('flash_qr'))
    <div style="background:rgba(231,169,60,.14);border:1px solid rgba(231,169,60,.4);border-radius:10px;padding:12px 16px;margin-bottom:20px;font-size:13.5px;color:#f0d9a8;text-align:center;">
      🔄 {{ session('flash_qr') }}
    </div>
  @endif

  <div class="grid">
    @foreach($mesas as $mesa)
      <div class="card {{ $mesa->tipo }}">
        <div class="badge {{ $mesa->tipo }}">{{ strtoupper($mesa->tipo) }}</div>
        <div class="qr">{!! $qrs[$mesa->id] !!}</div>
        <div class="nombre">{{ $mesa->nombre }}</div>
        <div class="uuid">{{ $mesa->codigo_qr }}</div>
        <button type="button" class="btn-ampliar" data-nombre="{{ $mesa->nombre }}" data-tipo="{{ $mesa->tipo }}" data-uuid="{{ $mesa->codigo_qr }}">⤢ Ampliar / Imprimir</button>
      </div>
    @endforeach
  </div>

  <footer>Boceto de referencia · datos de ejemplo · FASE 1 completada</footer>
</div>

<div class="overlay" id="overlay">
  <div class="modal" id="print-area">
    <button type="button" class="btn-cerrar" id="btn-cerrar" aria-label="Cerrar">&times;</button>
    <div class="badge" id="m-badge"></div>
    <div class="qr-grande" id="m-qr"></div>
    <div class="nombre" id="m-nombre"></div>
    <div class="uuid" id="m-uuid"></div>
    <button type="button" class="btn-imprimir" id="btn-imprimir">🖨️ Imprimir este QR</button>
  </div>
</div>

<script>
  const overlay = document.getElementById('overlay');
  const mQr = document.getElementById('m-qr');

  function abrirModal(card){
    const qrSvg = card.querySelector('.qr').innerHTML;
    mQr.innerHTML = qrSvg;
    document.getElementById('m-badge').textContent = card.querySelector('.badge').textContent;
    document.getElementById('m-badge').className = 'badge ' + card.dataset.tipo;
    document.getElementById('m-nombre').textContent = card.dataset.nombre;
    document.getElementById('m-uuid').textContent = card.dataset.uuid;
    overlay.classList.add('open');
  }

  function cerrarModal(){ overlay.classList.remove('open'); }

  document.querySelectorAll('.btn-ampliar').forEach(btn => {
    btn.addEventListener('click', e => abrirModal(e.target.closest('.card')));
  });
  document.getElementById('btn-cerrar').addEventListener('click', cerrarModal);
  overlay.addEventListener('click', e => { if (e.target === overlay) cerrarModal(); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') cerrarModal(); });
  document.getElementById('btn-imprimir').addEventListener('click', () => window.print());
</script>
</body>
</html>
