<?php
$role = session()->get('user.role');
$isAdmin = $role === 'admin';
$isEmp   = $role === 'empleado';
$myEmpId = (int) session()->get('user.employee_id');
$STATES = ['nuevo','facturado','enviado','entregado','cancelado'];
$LABELS = ['nuevo'=>'Nuevo','facturado'=>'Facturado','enviado'=>'Enviado','entregado'=>'Entregado','cancelado'=>'Cancelado'];
$db = \Config\Database::connect();
$shippers = $db->table('shippers')->get()->getResultArray();
$employees = $isAdmin ? $db->table('employees')->orderBy('EmployeeID','ASC')->get()->getResultArray() : [];
?>
<?php if (session()->getFlashdata('mensaje')): ?><div class="alerta success"><?= esc(session()->getFlashdata('mensaje')) ?></div><?php endif; ?>
<?php if (session()->getFlashdata('error')): ?><div class="alerta error"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>
<div class="toolbar">
  <div class="search-input"><i class="fa-solid fa-magnifying-glass"></i>
    <input id="o-q" type="text" placeholder="Buscar cliente, empleado, transportista..." oninput="filtrarOrden()" autocomplete="off" data-testid="search-orders">
  </div>
  <select id="o-status" onchange="filtrarOrden()" data-testid="filter-status">
    <option value="">Todos los estados</option>
    <?php foreach ($STATES as $s): ?><option value="<?= $s ?>"><?= $LABELS[$s] ?></option><?php endforeach; ?>
  </select>
  <span class="search-count" id="o-count"><?= count($items) ?> resultado(s)</span>
  <?php if ($isAdmin): ?><a href="<?= base_url('orders/create') ?>" class="btn btn-primary" data-testid="btn-new-order"><i class="fa-solid fa-plus"></i> Nueva</a><?php endif; ?>
</div>

<div class="table-wrap">
<table>
  <thead><tr><th>Pedido</th><th>Cliente</th><th>Empleado</th><th>Fecha</th><th>Total</th><th>Estado</th><th>Acciones</th></tr></thead>
  <tbody id="o-body">
  <?php foreach ($items as $r):
    $s = strtolower(implode(' ', [$r['CustomerName']??'', $r['FirstName']??'', $r['LastName']??'', $r['ShipperName']??'']));
    $st = $r['Status'] ?? 'nuevo';
    $orderEmpId = (int)($r['EmployeeID'] ?? 0);
    $isMine = $isEmp && $orderEmpId === $myEmpId;
    $isUnassigned = $orderEmpId === 0;
    $canActOnIt = $isAdmin || $isMine; // empleado solo si es suyo
  ?>
  <tr data-search="<?= esc($s) ?>" data-status="<?= esc($st) ?>" data-testid="order-row-<?= (int)$r['OrderID'] ?>">
    <td><strong class="tabular">#<?= (int)$r['OrderID'] ?></strong></td>
    <td><?= esc($r['CustomerName']) ?><br><span style="font-size:.7rem; color:var(--text-muted);">ID #<?= (int)$r['CustomerID'] ?></span></td>
    <td>
      <?php if ($orderEmpId): ?>
        <?= esc(trim(($r['FirstName']??'').' '.($r['LastName']??''))) ?>
        <br><span style="font-size:.7rem; color:var(--text-muted);">ID #<?= $orderEmpId ?></span>
      <?php else: ?>
        <span style="color:var(--coral); font-weight:600;">— Sin asignar —</span>
      <?php endif; ?>
    </td>
    <td style="font-family:var(--font-mono); font-size:.82rem;"><?= esc($r['OrderDate']) ?></td>
    <td class="tabular"><strong>$<?= number_format($r['Total'] ?? 0, 2) ?></strong></td>
    <td><span class="status-pill status-<?= esc($st) ?>" data-testid="status-<?= (int)$r['OrderID'] ?>"><?= $LABELS[$st] ?? ucfirst($st) ?></span></td>
    <td class="actions">
      <a class="btn btn-sm btn-secondary" href="<?= base_url('orders/detalles/' . $r['OrderID']) ?>" title="Ver detalle" data-testid="btn-view-<?= (int)$r['OrderID'] ?>"><i class="fa-solid fa-eye"></i></a>
      <?php if (in_array($st, ['facturado','enviado','entregado'], true)): ?>
        <a class="btn btn-sm btn-secondary" href="<?= base_url('orders/' . $r['OrderID'] . '/invoice') ?>" target="_blank" title="Factura" data-testid="btn-invoice-<?= (int)$r['OrderID'] ?>"><i class="fa-solid fa-file-invoice"></i></a>
      <?php endif; ?>

      <?php // EMPLEADO: pedido sin asignar → botón TOMAR
      if ($isEmp && $isUnassigned && $st === 'nuevo'): ?>
        <form method="post" action="<?= base_url('orders/' . $r['OrderID'] . '/take') ?>" style="display:inline;">
          <button class="btn btn-sm btn-accent" type="submit" title="Tomar este pedido" data-testid="btn-take-<?= (int)$r['OrderID'] ?>">
            <i class="fa-solid fa-hand"></i> Tomar
          </button>
        </form>
      <?php endif; ?>

      <?php // Acciones del workflow: solo si admin o empleado dueño
      if ($canActOnIt && $st === 'nuevo' && !$isUnassigned): ?>
        <form method="post" action="<?= base_url('orders/' . $r['OrderID'] . '/transition/facturado') ?>" style="display:inline;">
          <button class="btn btn-sm btn-accent" type="submit" title="Facturar" data-testid="btn-invoice-action-<?= (int)$r['OrderID'] ?>"><i class="fa-solid fa-file-invoice-dollar"></i> Facturar</button>
        </form>
      <?php elseif ($canActOnIt && $st === 'facturado'): ?>
        <button type="button" class="btn btn-sm btn-accent" onclick="openShip(<?= $r['OrderID'] ?>)" title="Enviar" data-testid="btn-ship-action-<?= (int)$r['OrderID'] ?>"><i class="fa-solid fa-truck-fast"></i> Enviar</button>
      <?php elseif ($canActOnIt && $st === 'enviado'): ?>
        <form method="post" action="<?= base_url('orders/' . $r['OrderID'] . '/transition/entregado') ?>" style="display:inline;">
          <button class="btn btn-sm btn-success" type="submit" title="Marcar entregado" data-testid="btn-deliver-action-<?= (int)$r['OrderID'] ?>"><i class="fa-solid fa-box-open"></i> Entregar</button>
        </form>
      <?php endif; ?>

      <?php if ($canActOnIt && in_array($st, ['nuevo','facturado','enviado'], true)): ?>
        <form method="post" action="<?= base_url('orders/' . $r['OrderID'] . '/transition/cancelado') ?>" style="display:inline;" onsubmit="return confirm('¿Cancelar pedido? Se devolverá el stock.')">
          <button class="btn btn-sm btn-danger" type="submit" title="Cancelar" data-testid="btn-cancel-<?= (int)$r['OrderID'] ?>"><i class="fa-solid fa-xmark"></i></button>
        </form>
      <?php endif; ?>

      <?php if ($isAdmin): ?>
        <button type="button" class="btn btn-sm btn-secondary" onclick="openReassign(<?= $r['OrderID'] ?>, '<?= esc(addslashes(trim(($r['FirstName']??'').' '.($r['LastName']??'')))) ?>')" title="Reasignar empleado" data-testid="btn-reassign-<?= (int)$r['OrderID'] ?>"><i class="fa-solid fa-shuffle"></i></button>
        <a class="btn btn-sm btn-secondary" href="<?= base_url('orders/editar/' . $r['OrderID']) ?>" title="Editar" data-testid="btn-edit-<?= (int)$r['OrderID'] ?>"><i class="fa-solid fa-pen"></i></a>
        <a class="btn btn-sm btn-danger" href="<?= base_url('orders/delete/' . $r['OrderID']) ?>" onclick="return askReason(event, this)" title="Eliminar (requiere razón)" data-testid="btn-delete-<?= (int)$r['OrderID'] ?>"><i class="fa-solid fa-trash"></i></a>
      <?php endif; ?>
    </td>
  </tr>
  <?php endforeach; if (empty($items)): ?><tr><td colspan="7" class="empty">Sin órdenes.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>

<!-- Modal: asignar shipper al enviar -->
<div id="shipModal" class="modal-overlay" style="display:none;">
  <div class="modal-card">
    <h3 style="margin-bottom:18px;"><i class="fa-solid fa-truck-fast" style="color:var(--coral);"></i> Asignar transportista y enviar</h3>
    <form id="shipForm" method="post">
      <label>Transportista *</label>
      <select name="shipper_id" required data-testid="select-shipper">
        <?php foreach ($shippers as $sh): ?>
          <option value="<?= $sh['ShipperID'] ?>">#<?= (int)$sh['ShipperID'] ?> · <?= esc($sh['ShipperName']) ?> · <?= esc($sh['Phone']) ?></option>
        <?php endforeach; ?>
      </select>
      <label style="margin-top:14px;">Nota (opcional)</label>
      <textarea name="note" rows="2" placeholder="Tracking, observaciones..."></textarea>
      <div style="display:flex; gap:10px; justify-content:flex-end; margin-top:18px;">
        <button type="button" class="btn btn-secondary" onclick="closeModal('shipModal')">Cancelar</button>
        <button type="submit" class="btn btn-accent" data-testid="btn-confirm-ship"><i class="fa-solid fa-paper-plane"></i> Enviar</button>
      </div>
    </form>
  </div>
</div>

<?php if ($isAdmin): ?>
<!-- Modal admin: reasignar empleado -->
<div id="reassignModal" class="modal-overlay" style="display:none;">
  <div class="modal-card">
    <h3 style="margin-bottom:8px;"><i class="fa-solid fa-shuffle" style="color:var(--coral);"></i> Reasignar pedido</h3>
    <p style="font-size:.85rem; color:var(--text-muted); margin-bottom:18px;">Actualmente asignado a <strong id="reassignCurrent">—</strong></p>
    <form id="reassignForm" method="post">
      <label>Nuevo empleado *</label>
      <select name="employee_id" required>
        <option value="">-- Seleccionar empleado --</option>
        <?php foreach ($employees as $e): ?>
          <option value="<?= (int)$e['EmployeeID'] ?>">#<?= (int)$e['EmployeeID'] ?> · <?= esc($e['FirstName'] . ' ' . $e['LastName']) ?></option>
        <?php endforeach; ?>
      </select>
      <label style="margin-top:14px;">Razón * (obligatoria, queda en bitácora)</label>
      <input type="text" name="reason" required placeholder="Ej.: Empleado anterior fuera de licencia">
      <div style="display:flex; gap:10px; justify-content:flex-end; margin-top:18px;">
        <button type="button" class="btn btn-secondary" onclick="closeModal('reassignModal')">Cancelar</button>
        <button type="submit" class="btn btn-primary">Reasignar</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<script>
// Mover modales al <body> para evitar problemas de stacking context (la animación de .main-app crea contexto)
document.addEventListener('DOMContentLoaded', () => {
  const ship = document.getElementById('shipModal'); if (ship) document.body.appendChild(ship);
  const re   = document.getElementById('reassignModal'); if (re) document.body.appendChild(re);
});
function openShip(orderId) {
  document.getElementById('shipForm').action = '<?= base_url('orders') ?>/' + orderId + '/transition/enviado';
  const m = document.getElementById('shipModal'); m.style.display = 'flex';
}
function openReassign(orderId, currentName) {
  document.getElementById('reassignForm').action = '<?= base_url('orders') ?>/' + orderId + '/reassign';
  document.getElementById('reassignCurrent').textContent = currentName || '— sin asignar —';
  const m = document.getElementById('reassignModal'); m.style.display = 'flex';
}
function closeModal(id) { document.getElementById(id).style.display = 'none'; }
// Click fuera del card cierra
document.addEventListener('click', (e) => {
  if (e.target.classList && e.target.classList.contains('modal-overlay')) {
    e.target.style.display = 'none';
  }
});
function askReason(ev, link) {
  ev.preventDefault();
  const reason = prompt('Eliminar requiere indicar una razón (queda registrada en bitácora):');
  if (!reason || !reason.trim()) { alert('Debes indicar una razón.'); return false; }
  window.location.href = link.href + '?reason=' + encodeURIComponent(reason.trim());
  return false;
}
function filtrarOrden() {
  const t = document.getElementById('o-q').value.toLowerCase().trim();
  const st = document.getElementById('o-status').value;
  let n = 0;
  document.querySelectorAll('#o-body tr').forEach(tr => {
    const m1 = !t || (tr.dataset.search || tr.textContent.toLowerCase()).includes(t);
    const m2 = !st || tr.dataset.status === st;
    tr.style.display = (m1 && m2) ? '' : 'none';
    if (m1 && m2) n++;
  });
  document.getElementById('o-count').textContent = n + ' resultado(s)';
}
</script>
