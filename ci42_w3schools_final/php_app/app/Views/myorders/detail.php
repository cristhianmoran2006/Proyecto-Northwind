<?php
$steps = [
    'nuevo'      => ['label'=>'Nuevo',      'icon'=>'fa-clock'],
    'facturado'  => ['label'=>'Facturado',  'icon'=>'fa-file-invoice-dollar'],
    'enviado'    => ['label'=>'Enviado',    'icon'=>'fa-truck-fast'],
    'entregado'  => ['label'=>'Entregado',  'icon'=>'fa-box-open'],
];
$order_keys = array_keys($steps);
$current_index = array_search($order['Status'], $order_keys);
$is_cancelled = $order['Status'] === 'cancelado';
?>

<div class="card" style="margin-bottom: 22px;">
  <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:18px; margin-bottom: 24px;">
    <div>
      <div style="font-size:.72rem; letter-spacing:2px; text-transform:uppercase; color:var(--text-muted); font-weight:700; margin-bottom: 4px;">Pedido</div>
      <h2 style="font-size: 2.4rem;">#<?= (int) $order['OrderID'] ?></h2>
      <div style="color: var(--text-muted); font-size: .9rem; margin-top: 6px;">Realizado el <?= esc($order['OrderDate']) ?></div>
    </div>
    <div style="text-align:right;">
      <div style="font-size:.72rem; letter-spacing:2px; text-transform:uppercase; color:var(--text-muted); font-weight:700; margin-bottom: 4px;">Total</div>
      <div style="font-family:var(--font-display); font-size:2.4rem; font-weight:600;">$<?= number_format($order['Total'], 2) ?></div>
      <span class="status-pill status-<?= esc($order['Status']) ?>" style="margin-top: 6px;"><?= ucfirst($order['Status']) ?></span>
    </div>
  </div>

  <?php if (!$is_cancelled): ?>
  <div class="timeline">
    <?php foreach ($steps as $key => $s): $idx = array_search($key, $order_keys);
      $class = $idx < $current_index ? 'done' : ($idx === $current_index ? 'current' : '');
    ?>
    <div class="step <?= $class ?>">
      <div class="dot"><i class="fa-solid <?= $s['icon'] ?>"></i></div>
      <div class="label"><?= $s['label'] ?></div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php else: ?>
  <div style="padding: 18px; background: var(--danger-soft); border-radius: var(--radius); color: #7A2A22; text-align:center; font-weight: 600;">
    <i class="fa-solid fa-ban"></i> Este pedido fue cancelado.
  </div>
  <?php endif; ?>

  <div style="margin-top: 24px; display:grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px;">
    <div><div style="font-size:.65rem; letter-spacing:2px; text-transform:uppercase; color:var(--text-muted); font-weight:700;">Cliente</div><div style="font-weight:600;"><?= esc($order['CustomerName'] ?? '—') ?></div></div>
    <div><div style="font-size:.65rem; letter-spacing:2px; text-transform:uppercase; color:var(--text-muted); font-weight:700;">Entrega en</div><div style="font-weight:600;"><?= esc($order['City'] ?? '—') ?>, <?= esc($order['Country'] ?? '—') ?></div></div>
    <div><div style="font-size:.65rem; letter-spacing:2px; text-transform:uppercase; color:var(--text-muted); font-weight:700;">Transportista</div><div style="font-weight:600;"><?= esc($order['ShipperName'] ?? '—') ?></div></div>
    <?php if (!empty($order['InvoiceNumber'])): ?>
    <div><div style="font-size:.65rem; letter-spacing:2px; text-transform:uppercase; color:var(--text-muted); font-weight:700;">Factura</div><div style="font-weight:600; font-family:var(--font-mono);"><?= esc($order['InvoiceNumber']) ?></div></div>
    <?php endif; ?>
    <?php if (!empty($order['Note'])): ?>
    <div><div style="font-size:.65rem; letter-spacing:2px; text-transform:uppercase; color:var(--text-muted); font-weight:700;">Nota</div><div style="font-style:italic;"><?= esc($order['Note']) ?></div></div>
    <?php endif; ?>
  </div>
</div>

<div class="card" style="margin-bottom: 22px;">
  <h3 style="margin-bottom: 18px;"><i class="fa-solid fa-box" style="color: var(--coral);"></i> Productos en el pedido</h3>
  <?php foreach ($items as $r): ?>
  <div class="cart-item">
    <div class="ci-img" style="background-image:url('<?= esc($r['ImageURL']) ?>')"></div>
    <div>
      <div class="ci-title"><?= esc($r['ProductName']) ?></div>
      <div class="ci-meta"><span class="badge badge-info"><?= esc($r['CategoryName']) ?></span> · <?= esc($r['Unit']) ?></div>
    </div>
    <div style="font-family:var(--font-mono); font-weight:600;"><?= $r['Quantity'] ?> × $<?= number_format($r['Price'], 2) ?></div>
    <div class="ci-price">$<?= number_format($r['Quantity'] * $r['Price'], 2) ?></div>
  </div>
  <?php endforeach; ?>
</div>

<?php if (!empty($logs)): ?>
<div class="card">
  <h3 style="margin-bottom: 18px;"><i class="fa-solid fa-clock-rotate-left" style="color: var(--coral);"></i> Historial del pedido</h3>
  <?php foreach ($logs as $l): ?>
  <div style="display:flex; gap:14px; padding:12px 0; border-bottom:1px solid var(--border);">
    <div style="font-family: var(--font-mono); font-size:.78rem; color:var(--text-muted); width: 150px;"><?= esc($l['created_at']) ?></div>
    <div style="flex:1;">
      <?php if ($l['status_from']): ?>
        <span class="status-pill status-<?= esc($l['status_from']) ?>"><?= ucfirst($l['status_from']) ?></span>
        <i class="fa-solid fa-arrow-right" style="margin: 0 8px; color: var(--text-muted);"></i>
      <?php endif; ?>
      <span class="status-pill status-<?= esc($l['status_to']) ?>"><?= ucfirst($l['status_to']) ?></span>
      <?php if (!empty($l['note'])): ?><div style="font-size:.85rem; color:var(--text-muted); margin-top:4px; font-style:italic;"><?= esc($l['note']) ?></div><?php endif; ?>
    </div>
    <div style="font-size:.78rem; color:var(--text-muted);"><i class="fa-solid fa-user"></i> <?= esc($l['username'] ?? '—') ?></div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<div style="margin-top: 22px; display:flex; gap:10px;">
  <a href="<?= base_url('mis-pedidos') ?>" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Volver a mis pedidos</a>
  <?php if (in_array($order['Status'], ['facturado','enviado','entregado'], true)): ?>
    <a href="<?= base_url('mis-pedidos/' . $order['OrderID'] . '/factura') ?>" target="_blank" class="btn btn-accent"><i class="fa-solid fa-file-invoice"></i> Ver factura</a>
  <?php endif; ?>
</div>
