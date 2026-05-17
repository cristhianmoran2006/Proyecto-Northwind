<?php
$catIdx = []; foreach ($categories as $c) { $catIdx[$c['CategoryID']] = $c['CategoryName']; }
$supIdx = []; foreach ($suppliers  as $s) { $supIdx[$s['SupplierID']] = $s['SupplierName']; }
$role = session()->get('user.role');
$canEdit = in_array($role, ['admin','empleado'], true);
$canDel  = $role === 'admin';
?>
<div class="toolbar">
  <div class="search-input">
    <i class="fa-solid fa-magnifying-glass"></i>
    <input id="prod-q" type="text" placeholder="Buscar palabra por palabra: nombre, unidad, categoría, proveedor..." autocomplete="off" data-testid="search-products">
  </div>
  <select id="prod-cat" data-testid="filter-category">
    <option value="0">Todas las categorías</option>
    <?php foreach ($categories as $c): ?><option value="<?= (int) $c['CategoryID'] ?>"><?= esc($c['CategoryName']) ?></option><?php endforeach; ?>
  </select>
  <select id="prod-sup" data-testid="filter-supplier">
    <option value="0">Todos los proveedores</option>
    <?php foreach ($suppliers as $s): ?><option value="<?= (int) $s['SupplierID'] ?>"><?= esc($s['SupplierName']) ?></option><?php endforeach; ?>
  </select>
  <span class="search-count" id="prod-count"><?= count($items) ?> resultado(s)</span>
  <?php if ($canEdit): ?><a href="<?= base_url('products/create') ?>" class="btn btn-primary" data-testid="btn-new-product"><i class="fa-solid fa-plus"></i> Nuevo</a><?php endif; ?>
</div>

<div class="table-wrap">
  <table>
    <thead><tr><th></th><th>Producto</th><th>Categoría</th><th>Proveedor</th><th>Stock</th><th>Precio</th><th></th></tr></thead>
    <tbody id="prod-body" data-testid="table-products">
    <?php if (!empty($items)): foreach ($items as $r): $stock=(int)($r['Stock']??0);
      $stockClass = $stock<=0?'status-cancelado':($stock<20?'status-pendiente':'status-entregado');
    ?>
    <tr>
      <td style="width: 60px;">
        <?php if (!empty($r['ImageURL'])): ?>
          <div style="width:48px; height:48px; border-radius:10px; background-image:url('<?= esc($r['ImageURL']) ?>'); background-size:cover; background-position:center;"></div>
        <?php else: ?>
          <div style="width:48px; height:48px; border-radius:10px; background:var(--bg-2); display:flex; align-items:center; justify-content:center; color:var(--text-faint);"><i class="fa-solid fa-box"></i></div>
        <?php endif; ?>
      </td>
      <td><strong><?= esc($r['ProductName']) ?></strong><div style="font-size:.74rem; color:var(--text-muted); font-family:var(--font-mono);">#<?= (int)$r['ProductID'] ?> · <?= esc($r['Unit']) ?></div></td>
      <td><span class="badge badge-info"><?= esc($catIdx[$r['CategoryID']] ?? '-') ?></span></td>
      <td><?= esc($supIdx[$r['SupplierID']] ?? '-') ?></td>
      <td><span class="status-pill <?= $stockClass ?>"><?= $stock ?> u.</span></td>
      <td><strong class="tabular">$ <?= number_format($r['Price'], 2) ?></strong></td>
      <td class="actions">
        <?php if ($canEdit): ?><a class="btn btn-sm btn-secondary" href="<?= base_url('products/editar/' . $r['ProductID']) ?>"><i class="fa-solid fa-pen"></i></a><?php endif; ?>
        <?php if ($canDel): ?> <a class="btn btn-sm btn-danger" href="<?= base_url('products/delete/' . $r['ProductID']) ?>" onclick="return confirm('¿Eliminar?')"><i class="fa-solid fa-trash"></i></a><?php endif; ?>
      </td>
    </tr>
    <?php endforeach; else: ?><tr><td colspan="7" class="empty">No hay productos.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>

<script>
(function() {
  const q = document.getElementById('prod-q'), c = document.getElementById('prod-cat'), s = document.getElementById('prod-sup');
  const body = document.getElementById('prod-body'), counter = document.getElementById('prod-count');
  let t = null;
  async function load() {
    const url = `<?= base_url('search/products') ?>?q=${encodeURIComponent(q.value.trim())}&cat=${c.value}&sup=${s.value}`;
    const r = await fetch(url); const d = await r.json();
    body.innerHTML = d.html; counter.textContent = d.count + ' resultado(s)';
  }
  q.addEventListener('input', () => { clearTimeout(t); t = setTimeout(load, 200); });
  c.addEventListener('change', load); s.addEventListener('change', load);
})();
</script>
