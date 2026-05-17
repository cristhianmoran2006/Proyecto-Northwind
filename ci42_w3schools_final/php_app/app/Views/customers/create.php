<div class="card" style="max-width:760px;">
<?php if (!empty($errores)): ?><div class="error-list"><?php foreach ($errores as $e): ?><div>• <?= esc($e) ?></div><?php endforeach; ?></div><?php endif; ?>
<form action="<?= base_url('customers/store') ?>" method="post" enctype="multipart/form-data">
  <div class="form-grid">
    <div class="full"><label>Nombre del cliente *</label><input type="text" name="CustomerName" value="<?= esc($old['CustomerName'] ?? '') ?>" required data-testid="input-customer-name"></div>
    <div><label>Persona de contacto *</label><input type="text" name="ContactName" value="<?= esc($old['ContactName'] ?? '') ?>" required></div>
    <div><label>Código postal *</label><input type="text" name="PostalCode" value="<?= esc($old['PostalCode'] ?? '') ?>" required></div>
    <div class="full"><label>Dirección *</label><input type="text" name="Address" value="<?= esc($old['Address'] ?? '') ?>" required></div>
    <div><label>Ciudad *</label><input type="text" name="City" value="<?= esc($old['City'] ?? '') ?>" required></div>
    <div><label>País *</label><input type="text" name="Country" value="<?= esc($old['Country'] ?? '') ?>" required></div>
    <div class="full"><label>Foto del cliente (opcional, máx 2MB)</label><input type="file" name="Photo" accept="image/*" data-testid="input-customer-photo"></div>
  </div>
  <div style="margin-top:20px;display:flex;gap:10px;justify-content:flex-end;">
    <a href="<?= base_url('customers') ?>" class="btn btn-secondary">Cancelar</a>
    <button type="submit" class="btn btn-primary" data-testid="btn-save-customer"><i class="fa-solid fa-floppy-disk"></i> Registrar</button>
  </div>
</form>
</div>
