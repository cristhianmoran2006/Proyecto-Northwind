<?php
$role = session()->get('user.role');
$canEdit = in_array($role, ['admin','empleado'], true);
$canDel  = $role === 'admin';
$countries = array_values(array_unique(array_map(fn($i) => $i['Country'] ?? '', $items)));
sort($countries);
?>
<?php if (session()->getFlashdata('mensaje')): ?><div class="alerta success"><?= esc(session()->getFlashdata('mensaje')) ?></div><?php endif; ?>
<?php if (session()->getFlashdata('error')): ?><div class="alerta error"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>
<div class="topbar" style="margin-top:-8px;">
  <div></div>
  <?php if ($canEdit): ?><a href="<?= base_url('customers/create') ?>" class="btn btn-primary" data-testid="btn-new-customer"><i class="fa-solid fa-plus"></i> Nuevo Cliente</a><?php endif; ?>
</div>
<div class="toolbar">
  <div class="search-input"><i class="fa-solid fa-magnifying-glass"></i>
    <input id="cu-q" type="text" placeholder="Buscar nombre, contacto, ciudad, país..." data-testid="search-customers" autocomplete="off">
  </div>
  <select id="cu-country">
    <option value="">Todos los países</option>
    <?php foreach ($countries as $c) if ($c !== ''): ?><option value="<?= esc($c) ?>"><?= esc($c) ?></option><?php endif; ?>
  </select>
  <span class="search-count" id="cu-count"><?= count($items) ?> resultado(s)</span>
</div>
<div class="table-wrap">
  <table>
    <thead><tr><th></th><th>#</th><th>Cliente</th><th>Contacto</th><th>Ciudad</th><th>País</th><th></th></tr></thead>
    <tbody id="cu-body" data-testid="table-customers">
    <?php foreach ($items as $r): ?>
    <tr>
      <td>
        <?php if (!empty($r['Photo'])): ?>
          <img src="<?= base_url('uploads/' . $r['Photo']) ?>" alt="foto" style="width:42px;height:42px;border-radius:50%;object-fit:cover;border:2px solid var(--bg);">
        <?php else: ?>
          <div style="width:42px;height:42px;border-radius:50%;background:linear-gradient(135deg,var(--coral),var(--sun));color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.8rem;"><?= strtoupper(substr($r['ContactName']??'?',0,1)) ?></div>
        <?php endif; ?>
      </td>
      <td><?= (int)$r['CustomerID'] ?></td>
      <td><strong><?= esc($r['CustomerName']) ?></strong><br><span style="font-size:.78rem;color:var(--text-muted);"><?= esc($r['Address']) ?></span></td>
      <td><?= esc($r['ContactName']) ?></td>
      <td><?= esc($r['City']) ?> · <span style="font-family:var(--font-mono);font-size:.78rem;"><?= esc($r['PostalCode']) ?></span></td>
      <td><span class="badge badge-info"><?= esc($r['Country']) ?></span></td>
      <td class="actions">
        <?php if ($canEdit): ?><a class="btn btn-sm btn-secondary" href="<?= base_url('customers/editar/' . $r['CustomerID']) ?>"><i class="fa-solid fa-pen"></i></a><?php endif; ?>
        <?php if ($canDel): ?> <a class="btn btn-sm btn-danger" href="<?= base_url('customers/delete/' . $r['CustomerID']) ?>" onclick="return askReason(event, this)"><i class="fa-solid fa-trash"></i></a><?php endif; ?>
      </td>
    </tr>
    <?php endforeach; if (empty($items)): ?><tr><td colspan="7" class="empty">Sin clientes.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
<script>
function askReason(ev, link) {
  ev.preventDefault();
  const r = prompt('Eliminar requiere indicar una razón (queda registrada en bitácora):');
  if (!r || !r.trim()) { alert('Debes indicar una razón.'); return false; }
  window.location.href = link.href + '?reason=' + encodeURIComponent(r.trim());
  return false;
}
(function(){const q=document.getElementById('cu-q'),s=document.getElementById('cu-country'),b=document.getElementById('cu-body'),c=document.getElementById('cu-count');let t=null;
async function L(){const r=await fetch(`<?= base_url('search/customers') ?>?q=${encodeURIComponent(q.value.trim())}&country=${encodeURIComponent(s.value)}`);const d=await r.json();b.innerHTML=d.html;c.textContent=d.count+' resultado(s)';}
q.addEventListener('input',()=>{clearTimeout(t);t=setTimeout(L,200);});s.addEventListener('change',L);})();
</script>
