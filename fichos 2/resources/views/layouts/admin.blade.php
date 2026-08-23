<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('titulo', 'Panel de Control · Fichos')</title>
<style>
  :root{
    --bg:#0d1f14; --panel:#203928; --panel-2:#14251a;
    --cream:#efece1; --mustard:#e6ad43; --sena:#39A900; --sena-light:#53C31A;
  }
  *{box-sizing:border-box;margin:0;padding:0;}
  body{background:var(--bg);color:var(--cream);font-family:'Inter',system-ui,-apple-system,sans-serif;min-height:100vh;}

  /* ===== Topbar ===== */
  .topbar{background:rgba(13,31,20,.92);border-bottom:1px solid rgba(255,255,255,.08);position:sticky;top:0;z-index:40;}
  .topbar-inner{max-width:1100px;margin:0 auto;height:64px;display:flex;align-items:center;gap:18px;padding:0 16px;}
  .logo{width:38px;height:38px;border-radius:9px;background:var(--sena);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:11px;letter-spacing:.02em;flex-shrink:0;}
  .brand .t1{font-weight:700;font-size:15px;line-height:1.2;}
  .brand .t2{font-size:11px;color:rgba(239,236,225,.5);font-family:monospace;letter-spacing:.06em;}
  nav.links{display:flex;gap:4px;margin-left:auto;align-items:center;}
  nav.links a{
    display:flex;align-items:center;gap:7px;padding:8px 14px;border-radius:10px;
    font-size:13.5px;color:rgba(239,236,225,.65);text-decoration:none;white-space:nowrap;
  }
  nav.links a:hover{background:rgba(255,255,255,.06);color:var(--cream);}
  nav.links a.activo{background:var(--sena);color:#fff;font-weight:600;}
  nav.links a svg{width:17px;height:17px;}
  .user-chip{
    width:34px;height:34px;border-radius:50%;background:var(--mustard);color:#4a3200;
    display:flex;align-items:center;justify-content:center;font-weight:800;font-size:14px;margin-left:6px;
  }

  /* ===== Contenido ===== */
  main{max-width:1100px;margin:0 auto;padding:28px 16px 60px;}
  h1{font-size:clamp(22px,3.5vw,30px);letter-spacing:-.01em;margin-bottom:4px;}
  .sub{color:rgba(239,236,225,.55);font-size:13.5px;margin-bottom:26px;line-height:1.5;}

  .panel{background:var(--panel);border:1px solid rgba(255,255,255,.1);border-radius:18px;box-shadow:0 10px 30px rgba(0,0,0,.25);}
  .panel-pad{padding:22px;}

  /* KPI cards */
  .kpis{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;margin-bottom:24px;}
  .kpi{background:var(--panel);border:1px solid rgba(255,255,255,.1);border-radius:18px;padding:18px 20px;}
  .kpi .icono{font-size:20px;margin-bottom:8px;}
  .kpi .valor{font-size:32px;font-weight:800;letter-spacing:-.02em;line-height:1;}
  .kpi .etiqueta{font-family:monospace;font-size:10.5px;text-transform:uppercase;letter-spacing:.12em;color:rgba(239,236,225,.5);margin-top:8px;}

  /* Botones */
  .btn{display:inline-flex;align-items:center;gap:8px;background:var(--mustard);color:#4a3200;border:none;border-radius:12px;padding:11px 20px;font-size:14px;font-weight:700;cursor:pointer;text-decoration:none;transition:filter .15s;}
  .btn:hover{filter:brightness(1.08);}
  .btn.secundario{background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.2);color:rgba(239,236,225,.85);font-weight:500;}
  .btn.secundario:hover{background:rgba(255,255,255,.1);}
  .btn.mini{padding:7px 14px;font-size:12.5px;border-radius:9px;}

  /* Badges */
  .badge{display:inline-block;font-family:monospace;font-size:10px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;padding:3px 10px;border-radius:100px;}
  .badge.verde{background:rgba(57,169,0,.18);color:#8fe06a;}
  .badge.mostaza{background:rgba(230,173,67,.16);color:var(--mustard);}
  .badge.rojo{background:rgba(220,80,80,.15);color:#f0a5a5;}
  .badge.gris{background:rgba(255,255,255,.08);color:rgba(239,236,225,.6);}

  /* Listas divididas */
  .lista{display:flex;flex-direction:column;}
  .fila{display:flex;align-items:center;gap:14px;padding:14px 22px;border-top:1px solid rgba(255,255,255,.05);}
  .fila:first-child{border-top:none;}
  .fila .principal{flex:1;min-width:0;}
  .fila .titulo{font-weight:600;font-size:14.5px;}
  .fila .detalle{font-size:12.5px;color:rgba(239,236,225,.5);margin-top:2px;font-family:monospace;}
  .fila .acciones{display:flex;align-items:center;gap:10px;flex-shrink:0;}

  /* Barras de progreso */
  .progreso-track{height:9px;background:rgba(255,255,255,.09);border-radius:100px;overflow:hidden;flex:1;}
  .progreso-fill{height:100%;background:linear-gradient(90deg,var(--sena),var(--sena-light));border-radius:100px;transition:width .6s ease;}
  .progreso-fill.mustard{background:linear-gradient(90deg,#c98f2b,var(--mustard));}

  /* Formularios */
  label{font-family:monospace;font-size:11px;text-transform:uppercase;letter-spacing:.1em;color:rgba(239,236,225,.55);display:block;margin-bottom:6px;}
  input[type="text"],input[type="email"],input[type="password"],input[type="file"],select{
    width:100%;background:var(--panel-2);border:1px solid rgba(255,255,255,.2);border-radius:12px;
    padding:12px 14px;color:var(--cream);font-size:15px;outline:none;
  }
  input:focus,select:focus{border-color:var(--mustard);}
  input.mono{font-family:ui-monospace,monospace;letter-spacing:.04em;}

  /* Alertas */
  .alerta{border-radius:12px;padding:13px 16px;font-size:13.5px;line-height:1.6;margin-bottom:18px;}
  .alerta.ok{background:rgba(57,169,0,.14);border:1px solid rgba(57,169,0,.35);color:#a8e88a;}
  .alerta.error{background:rgba(180,50,50,.18);border:1px solid rgba(220,80,80,.4);color:#f0a5a5;}

  .grid-2{display:grid;grid-template-columns:1fr 1fr;gap:18px;}
  @media(max-width:720px){.grid-2{grid-template-columns:1fr;}}

  .punto-vivo{display:inline-block;width:8px;height:8px;border-radius:50%;background:var(--sena-light);animation:pulsar 1.6s infinite;}
  @keyframes pulsar{0%,100%{opacity:1;}50%{opacity:.35;}}

  .buscador-form{display:flex;gap:12px;flex-wrap:wrap;}
  .buscador-form input[type="text"]{flex:1;min-width:200px;width:auto;}

  /* ===== Perfil de usuario ===== */
  .user-menu{position:relative;margin-left:6px;}
  .user-btn{background:none;border:none;cursor:pointer;display:block;padding:0;border-radius:50%;}
  .user-pop{
    position:absolute;top:calc(100% + 12px);right:0;width:260px;
    background:var(--panel-2);border:1px solid rgba(255,255,255,.14);border-radius:16px;
    box-shadow:0 18px 45px rgba(0,0,0,.5);padding:20px;display:none;z-index:60;
  }
  .user-pop.abierto{display:block;}
  .user-pop::before{
    content:'';position:absolute;top:-7px;right:14px;width:12px;height:12px;
    background:var(--panel-2);border-left:1px solid rgba(255,255,255,.14);border-top:1px solid rgba(255,255,255,.14);
    transform:rotate(45deg);
  }
  .user-pop .pop-avatar{
    width:52px;height:52px;border-radius:50%;background:var(--mustard);color:#4a3200;
    display:flex;align-items:center;justify-content:center;font-weight:800;font-size:22px;margin-bottom:10px;
  }
  .user-pop .pop-nombre{font-weight:700;font-size:15px;line-height:1.3;}
  .user-pop .pop-email{font-family:monospace;font-size:12px;color:rgba(239,236,225,.55);margin-top:2px;word-break:break-all;}
  .user-pop .pop-dato{margin-top:12px;padding-top:12px;border-top:1px solid rgba(255,255,255,.08);font-size:12px;color:rgba(239,236,225,.55);line-height:1.6;}
  .user-pop .btn{width:100%;justify-content:center;margin-top:16px;}
</style>
@stack('styles')
</head>
<body>
@if(session('admin_id'))
<header class="topbar">
  <div class="topbar-inner">
    <div class="logo">F/2</div>
    <div class="brand">
      <div class="t1">Día del Aprendiz</div>
      <div class="t2">PANEL DE CONTROL</div>
    </div>
    <nav class="links">
      <a href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard')) class="activo" @endif>
        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75"/></svg>
        Dashboard
      </a>
      <a href="{{ route('admin.importar.show') }}" @if(request()->routeIs('admin.importar.*')) class="activo" @endif>
        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
        Importar
      </a>
      <a href="{{ route('admin.aprendices') }}" @if(request()->routeIs('admin.aprendices')) class="activo" @endif>
        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
        Aprendices
      </a>
      <a href="{{ route('admin.mesas') }}" @if(request()->routeIs('admin.mesas')) class="activo" @endif>
        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72"/></svg>
        Mesas
      </a>
      <a href="{{ route('admin.participaciones') }}" @if(request()->routeIs('admin.participaciones')) class="activo" @endif>
        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        Participaciones
      </a>
      @if(auth_admin()?->rol === \App\Models\Admin::ROL_SUPERADMIN)
      <a href="{{ route('admin.equipo') }}" @if(request()->routeIs('admin.equipo*')) class="activo" @endif>
        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/></svg>
        Equipo
      </a>
      @endif
      <div class="user-menu">
        <button type="button" class="user-btn" onclick="togglePerfil(event)" title="Mi cuenta">
          <span class="user-chip">{{ substr(auth_admin_nombre(), 0, 1) }}</span>
        </button>
        @php $adminActual = auth_admin(); @endphp
        <div id="user-pop" class="user-pop">
          <div class="pop-avatar">{{ substr($adminActual?->nombre ?? 'A', 0, 1) }}</div>
          <div class="pop-nombre">{{ $adminActual?->nombre }}</div>
          <div class="pop-email">{{ $adminActual?->email }}</div>
          <div class="pop-dato">
            Rol: <span class="badge {{ ['superadmin' => 'mostaza', 'coordinador' => 'verde', 'apoyo' => 'gris'][$adminActual?->rol] ?? 'gris' }}">{{ \App\Models\Admin::ROLES[$adminActual?->rol] ?? $adminActual?->rol }}</span><br>
            Último acceso: {{ $adminActual?->ultimo_acceso_en?->format('d/m/Y H:i') ?? '—' }}
          </div>
          <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="btn secundario mini">🚪 Cerrar sesión</button>
          </form>
        </div>
      </div>
    </nav>
  </div>
</header>
@endif

<main>
  @yield('contenido')
</main>

@stack('scripts')
<script>
  function togglePerfil(e){
    e.stopPropagation();
    document.getElementById('user-pop').classList.toggle('abierto');
  }
  document.addEventListener('click', function(e){
    var pop = document.getElementById('user-pop');
    if (pop && pop.classList.contains('abierto') && !pop.contains(e.target)) {
      pop.classList.remove('abierto');
    }
  });
</script>
</body>
</html>
