<?php $role=session()->get('user.role');$canDel=$role==='admin'; ?>
<div class="topbar" style="margin-top:-8px;"><div></div>
  <?php if ($canDel): ?><a href="<?= base_url('shippers/create') ?>" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Nuevo Envío</a><?php endif; ?>
</div>
<div class="toolbar"><div class="search-input"><i class="fa-solid fa-magnifying-glass"></i>
  <input id="g-q" type="text" placeholder="Buscar empresa, teléfono..." autocomplete="off" data-testid="search-shippers"></div>
  <span class="search-count" id="g-count"><?= count($items) ?> resultado(s)</span></div>
<div class="table-wrap"><table>
  <thead><tr><th>#</th><th>Empresa</th><th>Teléfono</th><th></th></tr></thead>
  <tbody id="g-body">
  <?php foreach ($items as $r): ?>
  <tr><td><?= (int)$r['ShipperID'] ?></td><td><strong><?= esc($r['ShipperName']) ?></strong></td><td><?= esc($r['Phone']) ?></td>
    <td class="actions"><?php if ($canDel): ?>
      <a class="btn btn-sm btn-secondary" href="<?= base_url('shippers/editar/' . $r['ShipperID']) ?>"><i class="fa-solid fa-pen"></i></a>
      <a class="btn btn-sm btn-danger" href="<?= base_url('shippers/delete/' . $r['ShipperID']) ?>" onclick="return confirm('¿Eliminar?')"><i class="fa-solid fa-trash"></i></a>
    <?php endif; ?></td></tr>
  <?php endforeach; if(empty($items)):?><tr><td colspan="4" class="empty">Sin envíos.</td></tr><?php endif; ?>
  </tbody></table></div>
<script>
(function(){const q=document.getElementById('g-q'),b=document.getElementById('g-body'),c=document.getElementById('g-count');let t=null;
async function L(){const r=await fetch(`<?= base_url('search/shippers') ?>?q=${encodeURIComponent(q.value.trim())}`);const d=await r.json();b.innerHTML=d.html;c.textContent=d.count+' resultado(s)';}
q.addEventListener('input',()=>{clearTimeout(t);t=setTimeout(L,200);});})();
</script>
