<?php $role=session()->get('user.role');$canEdit=in_array($role,['admin','empleado'],true);$canDel=$role==='admin'; ?>
<div class="topbar" style="margin-top:-8px;"><div></div>
  <?php if ($canDel): ?><a href="<?= base_url('categories/create') ?>" class="btn btn-primary" data-testid="btn-new-category"><i class="fa-solid fa-plus"></i> Nueva Categoría</a><?php endif; ?>
</div>
<div class="toolbar"><div class="search-input"><i class="fa-solid fa-magnifying-glass"></i>
  <input id="g-q" type="text" placeholder="Buscar categoría, descripción..." data-testid="search-categories" autocomplete="off"></div>
  <span class="search-count" id="g-count"><?= count($items) ?> resultado(s)</span></div>
<div class="table-wrap"><table>
  <thead><tr><th>#</th><th>Categoría</th><th>Descripción</th><th></th></tr></thead>
  <tbody id="g-body" data-testid="table-categories">
  <?php foreach ($items as $r): ?>
  <tr><td><?= (int)$r['CategoryID'] ?></td><td><strong><?= esc($r['CategoryName']) ?></strong></td><td><?= esc($r['Description']) ?></td>
    <td class="actions">
      <?php if ($canDel): ?><a class="btn btn-sm btn-secondary" href="<?= base_url('categories/editar/' . $r['CategoryID']) ?>"><i class="fa-solid fa-pen"></i></a>
      <a class="btn btn-sm btn-danger" href="<?= base_url('categories/delete/' . $r['CategoryID']) ?>" onclick="return confirm('¿Eliminar?')"><i class="fa-solid fa-trash"></i></a><?php endif; ?>
    </td></tr>
  <?php endforeach; if(empty($items)):?><tr><td colspan="4" class="empty">Sin categorías.</td></tr><?php endif; ?>
  </tbody></table></div>
<script>
(function(){const q=document.getElementById('g-q'),b=document.getElementById('g-body'),c=document.getElementById('g-count');let t=null;
async function L(){const r=await fetch(`<?= base_url('search/categories') ?>?q=${encodeURIComponent(q.value.trim())}`);const d=await r.json();b.innerHTML=d.html;c.textContent=d.count+' resultado(s)';}
q.addEventListener('input',()=>{clearTimeout(t);t=setTimeout(L,200);});})();
</script>
