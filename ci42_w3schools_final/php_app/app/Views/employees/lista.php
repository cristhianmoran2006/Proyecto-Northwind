<?php $role=session()->get('user.role');$canDel=$role==='admin'; ?>
<?php if (session()->getFlashdata('mensaje')): ?><div class="alerta success"><?= esc(session()->getFlashdata('mensaje')) ?></div><?php endif; ?>
<div class="topbar" style="margin-top:-8px;"><div></div>
  <?php if ($canDel): ?><a href="<?= base_url('employees/create') ?>" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Nuevo Empleado</a><?php endif; ?>
</div>
<div class="toolbar"><div class="search-input"><i class="fa-solid fa-magnifying-glass"></i>
  <input id="g-q" type="text" placeholder="Buscar nombre, apellido, notas..." autocomplete="off" data-testid="search-employees"></div>
  <span class="search-count" id="g-count"><?= count($items) ?> resultado(s)</span></div>
<div class="table-wrap"><table>
  <thead><tr><th></th><th>#</th><th>Apellido</th><th>Nombre</th><th>Nacimiento</th><th>Notas</th><th></th></tr></thead>
  <tbody id="g-body">
  <?php foreach ($items as $r): ?>
  <tr>
    <td>
      <?php if (!empty($r['Photo'])): ?>
        <img src="<?= base_url('uploads/' . $r['Photo']) ?>" alt="foto" style="width:42px;height:42px;border-radius:50%;object-fit:cover;border:2px solid var(--bg);">
      <?php else: ?>
        <div style="width:42px;height:42px;border-radius:50%;background:linear-gradient(135deg,var(--ocean),var(--plum));color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.8rem;"><?= strtoupper(substr($r['FirstName']??'?',0,1).substr($r['LastName']??'',0,1)) ?></div>
      <?php endif; ?>
    </td>
    <td><?= (int)$r['EmployeeID'] ?></td><td><strong><?= esc($r['LastName']) ?></strong></td><td><?= esc($r['FirstName']) ?></td>
    <td><?= esc($r['BirthDate']) ?></td><td style="max-width:380px;"><?= esc(mb_strimwidth($r['Notes'] ?? '', 0, 120, '...')) ?></td>
    <td class="actions"><?php if ($canDel): ?>
      <a class="btn btn-sm btn-secondary" href="<?= base_url('employees/editar/' . $r['EmployeeID']) ?>"><i class="fa-solid fa-pen"></i></a>
      <a class="btn btn-sm btn-danger" href="<?= base_url('employees/delete/' . $r['EmployeeID']) ?>" onclick="return confirm('¿Eliminar?')"><i class="fa-solid fa-trash"></i></a>
    <?php endif; ?></td></tr>
  <?php endforeach; if(empty($items)):?><tr><td colspan="7" class="empty">Sin empleados.</td></tr><?php endif; ?>
  </tbody></table></div>
<script>
(function(){const q=document.getElementById('g-q'),b=document.getElementById('g-body'),c=document.getElementById('g-count');let t=null;
async function L(){const r=await fetch(`<?= base_url('search/employees') ?>?q=${encodeURIComponent(q.value.trim())}`);const d=await r.json();b.innerHTML=d.html;c.textContent=d.count+' resultado(s)';}
q.addEventListener('input',()=>{clearTimeout(t);t=setTimeout(L,200);});})();
</script>
