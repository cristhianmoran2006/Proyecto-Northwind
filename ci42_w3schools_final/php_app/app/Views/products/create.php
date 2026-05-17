<div class="card" style="max-width:820px;">
<?php if (!empty($errores)): ?>
<div class="error-list"><?php foreach ($errores as $e): ?><div>• <?= esc($e) ?></div><?php endforeach; ?></div>
<?php endif; ?>
<form action="<?= base_url('products/store') ?>" method="post">
  <div class="form-grid">
    <div class="full"><label>Nombre del producto *</label><input type="text" name="ProductName" value="<?= esc($old['ProductName'] ?? '') ?>" required></div>
    <div><label>Categoría *</label>
      <select name="CategoryID" required><option value="">— Seleccionar —</option>
        <?php foreach ($categories as $c): ?><option value="<?= $c['CategoryID'] ?>" <?= (($old['CategoryID'] ?? '') == $c['CategoryID'] ? 'selected' : '') ?>><?= esc($c['CategoryName']) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div><label>Proveedor *</label>
      <select name="SupplierID" required><option value="">— Seleccionar —</option>
        <?php foreach ($suppliers as $s): ?><option value="<?= $s['SupplierID'] ?>" <?= (($old['SupplierID'] ?? '') == $s['SupplierID'] ? 'selected' : '') ?>><?= esc($s['SupplierName']) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div><label>Unidad *</label><input type="text" name="Unit" value="<?= esc($old['Unit'] ?? '') ?>" placeholder="ej. 24 botellas de 750ml" required></div>
    <div><label>Precio (USD) *</label><input type="number" name="Price" step="0.01" min="0.01" value="<?= esc($old['Price'] ?? '') ?>" required></div>
    <div><label>Stock inicial</label><input type="number" name="Stock" min="0" value="<?= esc($old['Stock'] ?? '0') ?>"></div>
    <div class="full">
      <label>URL de imagen del producto</label>
      <input type="url" name="ImageURL" id="img-url" value="<?= esc($old['ImageURL'] ?? '') ?>" placeholder="https://..." onchange="prev()">
      <div style="margin-top:10px;"><img id="img-prev" src="<?= esc($old['ImageURL'] ?? '') ?>" style="max-width:200px; max-height:140px; border-radius:var(--radius); display:<?= !empty($old['ImageURL']) ? 'block' : 'none' ?>;" onerror="this.style.display='none'"></div>
    </div>
  </div>
  <div style="margin-top:20px;display:flex;gap:10px;justify-content:flex-end;">
    <a href="<?= base_url('products') ?>" class="btn btn-secondary"><i class="fa-solid fa-xmark"></i> Cancelar</a>
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Registrar</button>
  </div>
</form>
</div>
<script>function prev(){const u=document.getElementById('img-url').value;const p=document.getElementById('img-prev');if(u){p.src=u;p.style.display='block';}else p.style.display='none';}</script>
