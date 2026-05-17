<div class="card" style="max-width:760px;">
<?php if (!empty($errores)): ?><div class="error-list"><?php foreach ($errores as $e): ?><div>• <?= esc($e) ?></div><?php endforeach; ?></div><?php endif; ?>
<form action="<?= base_url('suppliers/store') ?>" method="post">
  <div class="form-grid">
    <div class="full"><label>Nombre del proveedor *</label><input type="text" name="SupplierName" value="<?= esc($old['SupplierName'] ?? '') ?>" required></div>
    <div><label>Persona de contacto *</label><input type="text" name="ContactName" value="<?= esc($old['ContactName'] ?? '') ?>" required></div>
    <div><label>Teléfono *</label><input type="text" name="Phone" value="<?= esc($old['Phone'] ?? '') ?>" required></div>
    <div class="full"><label>Dirección *</label><input type="text" name="Address" value="<?= esc($old['Address'] ?? '') ?>" required></div>
    <div><label>Ciudad *</label><input type="text" name="City" value="<?= esc($old['City'] ?? '') ?>" required></div>
    <div><label>Código postal *</label><input type="text" name="PostalCode" value="<?= esc($old['PostalCode'] ?? '') ?>" required></div>
    <div class="full"><label>País *</label><input type="text" name="Country" value="<?= esc($old['Country'] ?? '') ?>" required></div>
  </div>
  <div style="margin-top:20px;display:flex;gap:10px;justify-content:flex-end;">
    <a href="<?= base_url('suppliers') ?>" class="btn btn-secondary">Cancelar</a>
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Registrar</button>
  </div>
</form></div>
