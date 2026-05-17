<div class="card" style="max-width:680px;">
<?php if (!empty($errores)): ?><div class="error-list"><?php foreach ($errores as $e): ?><div>• <?= esc($e) ?></div><?php endforeach; ?></div><?php endif; ?>
<form action="<?= base_url('shippers/update/' . $item['ShipperID']) ?>" method="post">
  <div class="form-grid">
    <div class="full"><label>Empresa de envío *</label><input type="text" name="ShipperName" value="<?= esc($item['ShipperName']) ?>" required></div>
    <div class="full"><label>Teléfono *</label><input type="text" name="Phone" value="<?= esc($item['Phone']) ?>" required></div>
  </div>
  <div style="margin-top:20px;display:flex;gap:10px;justify-content:flex-end;">
    <a href="<?= base_url('shippers') ?>" class="btn btn-secondary">Cancelar</a>
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Actualizar</button>
  </div>
</form></div>
