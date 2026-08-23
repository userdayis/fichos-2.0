<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('titulo', 'Fichos')</title>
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
  .wrap{max-width:480px;margin:0 auto;}
  .eyebrow{font-size:11px;letter-spacing:.18em;text-transform:uppercase;color:var(--amber);margin-bottom:8px;font-family:monospace;text-align:center;}
  h1{font-size:clamp(22px,5vw,30px);text-align:center;margin-bottom:6px;letter-spacing:-0.01em;}
  .sub{color:rgba(246,241,228,.6);font-size:13.5px;text-align:center;margin-bottom:28px;line-height:1.5;}

  .card{
    background:rgba(246,241,228,.06);border:1px solid rgba(246,241,228,.12);
    border-radius:14px;padding:20px;display:flex;flex-direction:column;gap:10px;
  }
  label{font-family:monospace;font-size:11px;letter-spacing:.08em;text-transform:uppercase;color:rgba(246,241,228,.55);}
  input[type="text"]{
    width:100%;background:rgba(18,39,27,.6);border:1px solid rgba(246,241,228,.2);border-radius:9px;
    padding:13px 14px;color:var(--cream);font-size:16px;outline:none;
  }
  input[type="text"]:focus{border-color:var(--amber);}
  .btn{
    display:block;width:100%;background:var(--amber);color:#12271B;border:none;border-radius:9px;
    padding:13px;font-size:15px;font-weight:700;text-align:center;cursor:pointer;text-decoration:none;
  }
  .btn.secundario{
    display:block;width:100%;background:transparent;color:var(--cream);
    border:1px solid rgba(246,241,228,.25);border-radius:9px;padding:12px;font-size:14px;
    text-align:center;cursor:pointer;text-decoration:none;
  }
  .btn.secundario:hover{border-color:var(--amber);color:var(--amber);}
  .error-box{
    background:rgba(220,80,80,.12);border:1px solid rgba(220,80,80,.35);border-radius:8px;
    color:#f0a5a5;font-size:13px;padding:10px 12px;
  }
  .topbar{
    display:flex;justify-content:space-between;align-items:center;margin-bottom:26px;
  }
  .topbar .salir{
    font-family:monospace;font-size:11px;color:rgba(246,241,228,.45);text-decoration:none;
    background:none;border:none;cursor:pointer;letter-spacing:.05em;
  }
  .topbar .salir:hover{color:var(--amber);}

  .admin-link{
    position:fixed;bottom:14px;right:14px;z-index:50;
    font-family:monospace;font-size:10px;letter-spacing:.1em;text-transform:uppercase;
    color:rgba(246,241,228,.28);text-decoration:none;
    background:none;border:none;padding:6px 8px;border-radius:8px;
  }
  .admin-link:hover{color:var(--amber);}
</style>
@stack('styles')
</head>
<body>
<div class="wrap">
  @yield('contenido')
</div>
<a href="{{ route('admin.login') }}" class="admin-link" title="Acceso equipo de bienestar">admin</a>
@stack('scripts')
</body>
</html>
