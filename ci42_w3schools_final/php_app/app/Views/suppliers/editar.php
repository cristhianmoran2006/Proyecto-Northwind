<div class="card" style="max-width:760px;">
<?php if (!empty($errores)): ?><div class="error-list"><?php foreach ($errores as $e): ?><div>• <?= esc($e) ?></div><?php endforeach; ?></div><?php endif; ?>
<form action="<?= base_url('suppliers/update/' . $item['SupplierID']) ?>" method="post">
  <div class="form-grid">
    <div class="full"><label>Nombre del proveedor *</label><input type="text" name="SupplierName" value="<?= esc($item['SupplierName']) ?>" required></div>
    <div><label>Persona de contacto *</label><input type="text" name="ContactName" value="<?= esc($item['ContactName']) ?>" required></div>
    <div><label>Teléfono *</label><input type="text" name="Phone" value="<?= esc($item['Phone']) ?>" required></div>
    <div class="full"><label>Dirección *</label><input type="text" name="Address" value="<?= esc($item['Address']) ?>" required></div>
    <div><label>Ciudad *</label><input type="text" name="City" value="<?= esc($item['City']) ?>" required></div>
    <div><label>Código postal *</label><input type="text" name="PostalCode" value="<?= esc($item['PostalCode']) ?>" required></div>
    <div class="full"><label>País *</label><input type="text" name="Country" value="<?= esc($item['Country']) ?>" required></div>
  </div>
  <div style="margin-top:20px;display:flex;gap:10px;justify-content:flex-end;">
    <a href="<?= base_url('suppliers') ?>" class="btn btn-secondary">Cancelar</a>
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Actualizar</button>
  </div>
</form></div>
