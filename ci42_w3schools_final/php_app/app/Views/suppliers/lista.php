<?php $role=session()->get('user.role');$canEdit=in_array($role,['admin','empleado'],true);$canDel=$role==='admin'; ?>
<div class="topbar" style="margin-top:-8px;"><div></div>
  <?php if ($canDel): ?><a href="<?= base_url('suppliers/create') ?>" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Nuevo Proveedor</a><?php endif; ?>
</div>
<div class="toolbar"><div class="search-input"><i class="fa-solid fa-magnifying-glass"></i>
  <input id="g-q" type="text" placeholder="Buscar proveedor, contacto, ciudad, país, teléfono..." autocomplete="off" data-testid="search-suppliers"></div>
  <span class="search-count" id="g-count"><?= count($items) ?> resultado(s)</span></div>
<div class="table-wrap"><table>
  <thead><tr><th>#</th><th>Proveedor</th><th>Contacto</th><th>Ciudad</th><th>País</th><th>Teléfono</th><th></th></tr></thead>
  <tbody id="g-body" data-testid="table-suppliers">
  <?php foreach ($items as $r): ?>
  <tr><td><?= (int)$r['SupplierID'] ?></td><td><strong><?= esc($r['SupplierName']) ?></strong></td><td><?= esc($r['ContactName']) ?></td>
    <td><?= esc($r['City']) ?></td><td><span class="badge badge-info"><?= esc($r['Country']) ?></span></td><td><?= esc($r['Phone']) ?></td>
    <td class="actions"><?php if ($canDel): ?>
      <a class="btn btn-sm btn-secondary" href="<?= base_url('suppliers/editar/' . $r['SupplierID']) ?>"><i class="fa-solid fa-pen"></i></a>
      <a class="btn btn-sm btn-danger" href="<?= base_url('suppliers/delete/' . $r['SupplierID']) ?>" onclick="return confirm('¿Eliminar?')"><i class="fa-solid fa-trash"></i></a>
    <?php endif; ?></td></tr>
  <?php endforeach; if(empty($items)):?><tr><td colspan="7" class="empty">Sin proveedores.</td></tr><?php endif; ?>
  </tbody></table></div>
<script>
(function(){const q=document.getElementById('g-q'),b=document.getElementById('g-body'),c=document.getElementById('g-count');let t=null;
async function L(){const r=await fetch(`<?= base_url('search/suppliers') ?>?q=${encodeURIComponent(q.value.trim())}`);const d=await r.json();b.innerHTML=d.html;c.textContent=d.count+' resultado(s)';}
q.addEventListener('input',()=>{clearTimeout(t);t=setTimeout(L,200);});})();
</script>
