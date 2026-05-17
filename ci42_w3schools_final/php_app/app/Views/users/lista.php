<?php
$current = (int) session()->get('user.id');
$db = \Config\Database::connect();
// Enriquecer con datos del cliente/empleado vinculado
$linkInfo = [];
$empIds = array_filter(array_map(fn($i) => $i['employee_id'], $items));
$cusIds = array_filter(array_map(fn($i) => $i['customer_id'], $items));
if (!empty($empIds)) {
    $emps = $db->table('employees')->select('EmployeeID, FirstName, LastName')->whereIn('EmployeeID', array_values($empIds))->get()->getResultArray();
    foreach ($emps as $e) $linkInfo['e_' . $e['EmployeeID']] = $e['FirstName'] . ' ' . $e['LastName'];
}
if (!empty($cusIds)) {
    $cus = $db->table('customers')->select('CustomerID, CustomerName, City, Country')->whereIn('CustomerID', array_values($cusIds))->get()->getResultArray();
    foreach ($cus as $c) $linkInfo['c_' . $c['CustomerID']] = $c['CustomerName'] . ' · ' . $c['City'] . ', ' . $c['Country'];
}
$counts = ['all'=>count($items),'admin'=>0,'empleado'=>0,'cliente'=>0];
foreach ($items as $i) $counts[$i['role']] = ($counts[$i['role']] ?? 0) + 1;
?>
<div style="display:flex; gap: 8px; flex-wrap: wrap; margin-bottom: 18px;">
  <button class="role-tab active" data-role=""><i class="fa-solid fa-list"></i> Todos <span><?= $counts['all'] ?></span></button>
  <button class="role-tab" data-role="admin"><i class="fa-solid fa-shield"></i> Admin <span><?= $counts['admin'] ?></span></button>
  <button class="role-tab" data-role="empleado"><i class="fa-solid fa-briefcase"></i> Empleados <span><?= $counts['empleado'] ?></span></button>
  <button class="role-tab" data-role="cliente"><i class="fa-solid fa-user"></i> Clientes <span><?= $counts['cliente'] ?></span></button>
</div>

<div class="toolbar">
  <div class="search-input"><i class="fa-solid fa-magnifying-glass"></i>
    <input id="u-q" type="text" placeholder="Buscar usuario, nombre, email..." oninput="filtrarUsers()" data-testid="search-users" autocomplete="off"></div>
  <span class="search-count" id="u-count"><?= count($items) ?> resultado(s)</span>
  <a href="<?= base_url('users/create') ?>" class="btn btn-primary" data-testid="btn-new-user"><i class="fa-solid fa-plus"></i> Nuevo</a>
</div>

<div class="table-wrap">
  <table>
    <thead><tr><th>Usuario</th><th>Nombre</th><th>Email</th><th>Rol</th><th>Vinculado a</th><th>Estado</th><th>Último ingreso</th><th></th></tr></thead>
    <tbody id="u-body" data-testid="table-users">
    <?php foreach ($items as $r): $link = '';
      if (!empty($r['employee_id']) && isset($linkInfo['e_' . $r['employee_id']])) $link = $linkInfo['e_' . $r['employee_id']];
      elseif (!empty($r['customer_id']) && isset($linkInfo['c_' . $r['customer_id']])) $link = $linkInfo['c_' . $r['customer_id']];
    ?>
    <tr data-search="<?= esc(strtolower($r['username'].' '.$r['full_name'].' '.($r['email']??'').' '.$link)) ?>" data-role="<?= esc($r['role']) ?>">
      <td>
        <div style="display:flex; align-items:center; gap:10px;">
          <div class="avatar" style="width:34px; height:34px; border-radius:10px; flex-shrink:0;"><?= strtoupper(substr($r['full_name'], 0, 1)) ?></div>
          <div>
            <strong style="font-family:var(--font-mono); font-size:.84rem;"><?= esc($r['username']) ?></strong>
            <div style="font-size:.7rem; color:var(--text-muted);">ID #<?= (int)$r['id'] ?></div>
          </div>
        </div>
      </td>
      <td><?= esc($r['full_name']) ?></td>
      <td style="font-family:var(--font-mono); font-size:.78rem; color:var(--text-muted);"><?= esc($r['email']) ?: '—' ?></td>
      <td><span class="role-pill role-<?= esc($r['role']) ?>"><?= ucfirst($r['role']) ?></span></td>
      <td>
        <?php if ($link): ?>
          <?php if ($r['employee_id']): ?>
            <a href="<?= base_url('employees') ?>" style="font-size:.85rem; color:var(--ink); font-weight:500;"><i class="fa-solid fa-briefcase" style="color:var(--coral); font-size:.7rem;"></i> <?= esc($link) ?></a>
          <?php else: ?>
            <a href="<?= base_url('customers') ?>" style="font-size:.85rem; color:var(--ink); font-weight:500;"><i class="fa-solid fa-user" style="color:var(--coral); font-size:.7rem;"></i> <?= esc($link) ?></a>
          <?php endif; ?>
        <?php else: ?>
          <span style="color:var(--text-faint);">—</span>
        <?php endif; ?>
      </td>
      <td>
        <?php if ($r['status'] === 'activo'): ?><span class="dot dot-success">Activo</span>
        <?php else: ?><span class="dot dot-danger">Inactivo</span><?php endif; ?>
      </td>
      <td style="font-family:var(--font-mono); font-size:.76rem; color:var(--text-muted);"><?= esc($r['last_login'] ?: '—') ?></td>
      <td class="actions">
        <a class="btn btn-sm btn-secondary" href="<?= base_url('users/editar/' . $r['id']) ?>" data-testid="btn-edit-user-<?= (int)$r['id'] ?>"><i class="fa-solid fa-pen"></i></a>
        <?php if ((int)$r['id'] !== $current): ?>
          <a class="btn btn-sm btn-danger" href="<?= base_url('users/delete/' . $r['id']) ?>" onclick="return confirm('¿Eliminar usuario?')" data-testid="btn-delete-user-<?= (int)$r['id'] ?>"><i class="fa-solid fa-trash"></i></a>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; if (empty($items)): ?><tr><td colspan="8" class="empty">Sin usuarios.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>

<style>
.role-tab {
  display: inline-flex; align-items: center; gap: 8px;
  padding: 10px 18px; border-radius: var(--radius-pill);
  background: var(--paper); color: var(--text-muted); border: 1px solid var(--border);
  font-weight: 600; font-size: .82rem; cursor: pointer; transition: all .2s var(--ease);
  font-family: inherit;
}
.role-tab:hover { background: var(--bg-2); color: var(--ink); }
.role-tab.active { background: var(--ink); color: var(--sun); border-color: var(--ink); }
.role-tab span { background: rgba(255,255,255,.18); padding: 2px 8px; border-radius: 9999px; font-size: .72rem; font-family: var(--font-mono); }
.role-tab:not(.active) span { background: var(--bg-2); color: var(--ink); }
</style>

<script>
let currentRole = '';
function filtrarUsers() {
  const t = document.getElementById('u-q').value.toLowerCase().trim();
  let n = 0;
  document.querySelectorAll('#u-body tr').forEach(tr => {
    const m1 = !t || (tr.dataset.search||'').includes(t);
    const m2 = !currentRole || tr.dataset.role === currentRole;
    tr.style.display = (m1 && m2) ? '' : 'none';
    if (m1 && m2) n++;
  });
  document.getElementById('u-count').textContent = n + ' resultado(s)';
}
document.querySelectorAll('.role-tab').forEach(tab => {
  tab.addEventListener('click', () => {
    document.querySelectorAll('.role-tab').forEach(t => t.classList.remove('active'));
    tab.classList.add('active');
    currentRole = tab.dataset.role;
    filtrarUsers();
  });
});
</script>
