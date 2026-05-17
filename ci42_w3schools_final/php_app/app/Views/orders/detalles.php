<?php
$o = $orden;
$total = 0;
$role = session()->get('user.role');
$isAdmin = $role === 'admin';
$isOwnerEmp = $role === 'empleado' && (int)($o['EmployeeID'] ?? 0) === (int) session()->get('user.employee_id');
$from = $from ?? null;
$backUrl = ($from === 'mine') ? base_url('reports/mine') : base_url('orders');
$backLabel = ($from === 'mine') ? 'Volver a mis stats' : 'Volver a órdenes';
$db = \Config\Database::connect();
$customer = $db->table('customers')->where('CustomerID', $o['CustomerID'])->get(1)->getRowArray();
$employee = $o['EmployeeID'] ? $db->table('employees')->where('EmployeeID', $o['EmployeeID'])->get(1)->getRowArray() : null;
$shipper  = $db->table('shippers')->where('ShipperID', $o['ShipperID'])->get(1)->getRowArray();
$logs     = $db->table('order_logs')->where('OrderID', $orderId)->orderBy('id', 'DESC')->get()->getResultArray();
$LABELS = ['nuevo'=>'Nuevo','facturado'=>'Facturado','enviado'=>'Enviado','entregado'=>'Entregado','cancelado'=>'Cancelado'];
?>
<?php if (session()->getFlashdata('mensaje')): ?><div class="alerta success"><?= esc(session()->getFlashdata('mensaje')) ?></div><?php endif; ?>
<?php if (session()->getFlashdata('error')): ?><div class="alerta error"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;">
  <a href="<?= esc($backUrl) ?>" class="btn btn-secondary" data-testid="btn-back"><i class="fa-solid fa-arrow-left"></i> <?= esc($backLabel) ?></a>
  <div style="display:flex; gap:8px;">
    <?php if (in_array($o['Status'], ['facturado','enviado','entregado'], true)): ?>
      <a href="<?= base_url('orders/' . $orderId . '/invoice') ?>" target="_blank" class="btn btn-secondary"><i class="fa-solid fa-file-invoice"></i> Ver factura</a>
    <?php endif; ?>
    <?php if ($isAdmin): ?>
      <a href="<?= base_url('orders/editar/' . $orderId) ?>" class="btn btn-primary"><i class="fa-solid fa-pen"></i> Editar</a>
    <?php endif; ?>
  </div>
</div>

<div class="card" style="margin-bottom:18px;">
  <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:18px; margin-bottom:18px;">
    <div>
      <div style="font-size:.7rem; letter-spacing:2.5px; text-transform:uppercase; color:var(--coral); font-weight:700;">Pedido</div>
      <h2 style="font-size: 2.4rem;">#<?= (int) $orderId ?></h2>
      <div style="color:var(--text-muted); font-size:.9rem;">Realizado el <?= esc($o['OrderDate']) ?></div>
    </div>
    <div style="text-align:right;">
      <div style="font-size:.7rem; letter-spacing:2.5px; text-transform:uppercase; color:var(--text-muted); font-weight:700;">Total</div>
      <div style="font-family:var(--font-display); font-size:2.4rem; font-weight:600;">$<?= number_format($o['Total'] ?? 0, 2) ?></div>
      <span class="status-pill status-<?= esc($o['Status']) ?>"><?= esc($LABELS[$o['Status']] ?? $o['Status']) ?></span>
    </div>
  </div>

  <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:14px;">
    <div>
      <div style="font-size:.65rem; letter-spacing:2px; text-transform:uppercase; color:var(--text-muted); font-weight:700;">Cliente</div>
      <div style="font-weight:600;">#<?= (int)$o['CustomerID'] ?> · <?= esc($customer['CustomerName'] ?? '—') ?></div>
      <?php if ($customer): ?><div style="font-size:.8rem; color:var(--text-muted);"><?= esc($customer['City']) ?>, <?= esc($customer['Country']) ?></div><?php endif; ?>
    </div>
    <div>
      <div style="font-size:.65rem; letter-spacing:2px; text-transform:uppercase; color:var(--text-muted); font-weight:700;">Empleado a cargo</div>
      <?php if ($employee): ?>
        <div style="font-weight:600;">#<?= (int)$o['EmployeeID'] ?> · <?= esc($employee['FirstName'] . ' ' . $employee['LastName']) ?></div>
      <?php else: ?>
        <div style="font-weight:600; color:var(--coral);">— Sin asignar —</div>
      <?php endif; ?>
    </div>
    <div>
      <div style="font-size:.65rem; letter-spacing:2px; text-transform:uppercase; color:var(--text-muted); font-weight:700;">Transportista</div>
      <div style="font-weight:600;">#<?= (int)$o['ShipperID'] ?> · <?= esc($shipper['ShipperName'] ?? '—') ?></div>
    </div>
    <?php if (!empty($o['InvoiceNumber'])): ?>
    <div>
      <div style="font-size:.65rem; letter-spacing:2px; text-transform:uppercase; color:var(--text-muted); font-weight:700;">Factura</div>
      <div style="font-weight:600; font-family:var(--font-mono);"><?= esc($o['InvoiceNumber']) ?></div>
      <div style="font-size:.8rem; color:var(--text-muted);"><?= esc($o['InvoiceDate']) ?></div>
    </div>
    <?php endif; ?>
  </div>
</div>

<div class="card" style="margin-bottom:18px;">
  <h3 style="margin-bottom: 14px;"><i class="fa-solid fa-box" style="color:var(--coral);"></i> Productos</h3>
  <table>
    <thead><tr><th>#</th><th>Producto</th><th>Cantidad</th><th>Precio</th><th>Subtotal</th></tr></thead>
    <tbody>
    <?php foreach ($detalles as $d): $total += $d['Subtotal']; ?>
      <tr>
        <td>#<?= (int)$d['OrderDetailID'] ?></td>
        <td><strong><?= esc($d['ProductName']) ?></strong></td>
        <td class="tabular"><?= (int)$d['Quantity'] ?></td>
        <td class="tabular">$<?= number_format($d['Price'], 2) ?></td>
        <td class="tabular"><strong>$<?= number_format($d['Subtotal'], 2) ?></strong></td>
      </tr>
    <?php endforeach; if (empty($detalles)): ?><tr><td colspan="5" class="empty">Sin productos.</td></tr><?php endif; ?>
    </tbody>
    <tfoot><tr style="font-weight:600; background: var(--bg-2);"><td colspan="4" style="text-align:right;">TOTAL</td><td class="tabular">$<?= number_format($total, 2) ?></td></tr></tfoot>
  </table>
</div>

<?php if (!empty($logs)): ?>
<div class="card">
  <h3 style="margin-bottom: 14px;"><i class="fa-solid fa-clock-rotate-left" style="color:var(--coral);"></i> Historial</h3>
  <?php foreach ($logs as $l): ?>
  <div style="display:flex; gap:14px; padding:12px 0; border-bottom:1px solid var(--border);">
    <div style="font-family:var(--font-mono); font-size:.78rem; color:var(--text-muted); width: 160px;"><?= esc($l['created_at']) ?></div>
    <div style="flex:1;">
      <?php if ($l['status_from']): ?><span class="status-pill status-<?= esc($l['status_from']) ?>"><?= esc($LABELS[$l['status_from']] ?? $l['status_from']) ?></span> <i class="fa-solid fa-arrow-right" style="margin:0 6px; color:var(--text-muted);"></i><?php endif; ?>
      <span class="status-pill status-<?= esc($l['status_to']) ?>"><?= esc($LABELS[$l['status_to']] ?? $l['status_to']) ?></span>
      <?php if (!empty($l['note'])): ?><div style="font-size:.85rem; color:var(--text-muted); margin-top:4px; font-style:italic;"><?= esc($l['note']) ?></div><?php endif; ?>
    </div>
    <div style="font-size:.78rem; color:var(--text-muted);"><i class="fa-solid fa-user"></i> <?= esc($l['username'] ?? '—') ?></div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>
