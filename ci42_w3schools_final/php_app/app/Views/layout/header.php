<?php
$session = session();
$user = $session->get('user') ?? null;
$role = $user['role'] ?? null;
$titulo = $titulo ?? 'Northstock';
$current = current_url(true);
$path = '/' . ltrim($current->getPath(), '/');
function _isActive($pattern, $path) {
    return str_starts_with($path, $pattern) ? 'active' : '';
}
$eyebrowMap = [
    'Dashboard'           => 'Resumen general',
    'Productos'           => 'Catálogo · Inventario',
    'Categorías'          => 'Organización · Maestros',
    'Proveedores'         => 'Red comercial',
    'Clientes'            => 'Cuentas · CRM',
    'Empleados'           => 'Equipo interno',
    'Envíos'              => 'Logística · Transportistas',
    'Órdenes'             => 'Pedidos · Ventas',
    'Usuarios'            => 'Administración del sistema',
    'Reportes'            => 'Inteligencia · KPIs',
    'Auditoría de pedidos'=> 'Bitácora · Trazabilidad',
    'Log de cambios admin'=> 'Auditoría · Acciones administrativas',
    'Mis estadísticas'    => 'Tu desempeño · Métricas',
    'Tu carrito'          => 'Selección actual · Pre-checkout',
    'Confirmar pedido'    => 'Checkout · Último paso',
    'Mis pedidos'         => 'Historial · Seguimiento',
    'Mi perfil'           => 'Cuenta personal',
];
$eyebrow = $eyebrowMap[$titulo] ?? 'Northstock · Database';

// Cart count for cliente
$cartCount = 0;
if ($role === 'cliente') {
    $c = session()->get('cart') ?? [];
    $cartCount = array_sum($c);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($titulo) ?> · Northstock</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,400;1,9..144,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('css/styles.css') ?>">
</head>
<body class="<?= $role === 'cliente' ? 'layout-cliente' : ($user ? 'layout-app' : 'layout-auth') ?>">

<?php if ($user): ?>
<header class="topnav">
  <div class="topnav-inner">
    <a href="<?= base_url($role === 'cliente' ? 'catalogo' : 'dashboard') ?>" class="brand" data-testid="brand">
      <span class="brand-mark">N</span>
      <span class="brand-text">
        <span class="brand-name">Northstock</span>
        <span class="brand-tag">W3Schools Database</span>
      </span>
    </a>

    <nav class="nav-links">
    <?php if ($role === 'cliente'): ?>
      <a href="<?= base_url('catalogo') ?>"     class="<?= _isActive('/catalogo',    $path) ?>"><i class="fa-solid fa-store"></i> Catálogo</a>
      <a href="<?= base_url('mis-pedidos') ?>"  class="<?= _isActive('/mis-pedidos', $path) ?>"><i class="fa-solid fa-clipboard-list"></i> Mis pedidos</a>
      <a href="<?= base_url('perfil') ?>"       class="<?= _isActive('/perfil',      $path) ?>"><i class="fa-solid fa-user"></i> Perfil</a>
    <?php else: ?>
      <a href="<?= base_url('dashboard') ?>"  class="<?= _isActive('/dashboard',  $path) ?>"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>
      <a href="<?= base_url('products') ?>"   class="<?= _isActive('/products',   $path) ?>"><i class="fa-solid fa-box"></i> Productos</a>
      <a href="<?= base_url('orders') ?>"     class="<?= _isActive('/orders',     $path) ?>"><i class="fa-solid fa-receipt"></i> Órdenes</a>
      <a href="<?= base_url('customers') ?>"  class="<?= _isActive('/customers',  $path) ?>"><i class="fa-solid fa-users"></i> Clientes</a>
      <a href="<?= base_url('categories') ?>" class="<?= _isActive('/categories', $path) ?>"><i class="fa-solid fa-tags"></i> Categorías</a>
      <a href="<?= base_url('suppliers') ?>"  class="<?= _isActive('/suppliers',  $path) ?>"><i class="fa-solid fa-truck"></i> Proveedores</a>
      <a href="<?= base_url('employees') ?>"  class="<?= _isActive('/employees',  $path) ?>"><i class="fa-solid fa-id-badge"></i> Empleados</a>
      <a href="<?= base_url('shippers') ?>"   class="<?= _isActive('/shippers',   $path) ?>"><i class="fa-solid fa-paper-plane"></i> Envíos</a>
      <a href="<?= base_url('reports') ?>"    class="<?= _isActive('/reports',    $path) ?>"><i class="fa-solid fa-chart-line"></i> Reportes</a>
      <?php if ($role === 'empleado'): ?>
        <a href="<?= base_url('reports/mine') ?>" class="<?= str_contains($path, '/reports/mine') ? 'active' : '' ?>"><i class="fa-solid fa-user-chart"></i> Mis stats</a>
      <?php endif; ?>
      <?php if ($role === 'admin'): ?>
        <a href="<?= base_url('users') ?>" class="<?= _isActive('/users', $path) ?>"><i class="fa-solid fa-user-shield"></i> Usuarios</a>
      <?php endif; ?>
    <?php endif; ?>
    </nav>

    <div class="nav-user">
      <?php if ($role === 'cliente'): ?>
        <a href="<?= base_url('carrito') ?>" class="cart-btn" data-testid="nav-cart">
          <i class="fa-solid fa-cart-shopping"></i>
          <?php if ($cartCount > 0): ?><span class="cart-badge"><?= $cartCount ?></span><?php endif; ?>
        </a>
      <?php endif; ?>
      <a href="<?= base_url('perfil') ?>" class="user-pill" data-testid="user-pill" title="Mi perfil">
        <div class="avatar"><?= strtoupper(substr($user['full_name'], 0, 1)) ?></div>
        <div class="user-meta">
          <div class="user-name"><?= esc($user['full_name']) ?></div>
          <div class="user-tag"><?= esc($role) ?></div>
        </div>
      </a>
      <a href="<?= base_url('logout') ?>" class="btn-logout" title="Cerrar sesión" data-testid="btn-logout"><i class="fa-solid fa-right-from-bracket"></i></a>
    </div>
  </div>
</header>
<?php endif; ?>

<main class="<?= $user ? ($role === 'cliente' ? 'main-cliente' : 'main-app') : 'main-auth' ?>">

<?php if ($user && $titulo !== 'Catálogo de Productos'): ?>
<div class="page-header">
  <div>
    <div class="eyebrow"><?= esc($eyebrow) ?></div>
    <h1><?= esc($titulo) ?></h1>
  </div>
  <div class="ph-actions" id="ph-actions"></div>
</div>
<?php endif; ?>

<?php if ($flash = session()->getFlashdata('mensaje')): ?>
<div class="alert alert-success" data-testid="flash-success"><i class="fa-solid fa-circle-check"></i> <?= esc($flash) ?></div>
<?php endif; ?>
<?php if ($flash = session()->getFlashdata('error')): ?>
<div class="alert alert-danger" data-testid="flash-error"><i class="fa-solid fa-triangle-exclamation"></i> <?= esc($flash) ?></div>
<?php endif; ?>
