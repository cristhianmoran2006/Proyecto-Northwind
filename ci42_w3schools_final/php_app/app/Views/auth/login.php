<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Acceso · Northstock</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,400;1,9..144,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?= base_url('css/styles.css') ?>">
</head>
<body class="layout-auth">

<div class="auth-wrap">
  <section class="auth-form">
    <div class="auth-form-brand">
      <span class="brand-mark">N</span>
      <span class="brand-text">
        <span class="brand-name">Northstock</span>
        <span class="brand-tag">W3Schools Database</span>
      </span>
    </div>

    <div class="auth-form-inner">
      <div class="eyebrow" style="position: relative; right: 1000px;">Acceso al sistema</div>
      <h1>Bienvenido <em>de vuelta</em></h1>
      <p class="subtitle">Gestiona tu inventario, ventas y clientes con la elegancia de un sistema diseñado para crecer con tu operación.</p>

      <?php if (!empty($error)): ?>
        <div class="alert alert-danger" data-testid="login-error"><i class="fa-solid fa-triangle-exclamation"></i> <?= esc($error) ?></div>
      <?php endif; ?>
      <?php if ($flash = session()->getFlashdata('mensaje')): ?>
        <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= esc($flash) ?></div>
      <?php endif; ?>

      <form method="post" action="<?= base_url('login') ?>">
        <div class="input-group">
          <label for="username">Usuario</label>
          <input id="username" type="text" name="username" placeholder="tu.usuario" autofocus autocomplete="username" required data-testid="input-username">
        </div>
        <div class="input-group">
          <label for="password">Contraseña</label>
          <input id="password" type="password" name="password" placeholder="••••••••" autocomplete="current-password" required data-testid="input-password">
        </div>
        <button type="submit" class="btn btn-primary" data-testid="btn-login">Iniciar sesión <i class="fa-solid fa-arrow-right" style="margin-left:6px;"></i></button>
      </form>

      <div class="auth-creds">
        <strong>Credenciales de prueba</strong>
        <div class="creds-row"><span class="role-pill role-admin"><i class="fa-solid fa-shield"></i> Admin</span><span><code>admin</code> · <code>admin123</code></span></div>
        <div class="creds-row"><span class="role-pill role-empleado"><i class="fa-solid fa-briefcase"></i> Empleado</span><span><code>empleado01</code>..<code>empleado10</code> · <code>123</code></span></div>
        <div class="creds-row"><span class="role-pill role-cliente"><i class="fa-solid fa-user"></i> Cliente</span><span><code>cliente01</code>..<code>cliente91</code> · <code>123</code></span></div>
      </div>
    </div>
  </section>

  <aside class="auth-hero">
    <span class="deco">EST · 2026 · CI4 · MARIADB</span>
    <div class="auth-hero-top">
      <div class="auth-hero-eyebrow">Live · W3Schools DB</div>
      <h2>Tu inventario,<br>orquestado con <em>precisión</em>.</h2>
    </div>
    <div class="auth-hero-bottom">
      <p class="quote">Una base de datos bien diseñada no almacena información — cuenta la historia de cómo crece tu negocio, pedido tras pedido.</p>
      <span class="quote-author">Northstock Manual de Estilo</span>
    </div>
  </aside>
</div>

</body>
</html>
