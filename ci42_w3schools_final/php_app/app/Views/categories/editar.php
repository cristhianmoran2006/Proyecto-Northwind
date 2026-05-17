<div class="card" style="max-width:680px;">
<?php if (!empty($errores)): ?><div class="error-list"><?php foreach ($errores as $e): ?><div>• <?= esc($e) ?></div><?php endforeach; ?></div><?php endif; ?>
<form action="<?= base_url('categories/update/' . $item['CategoryID']) ?>" method="post">
  <div class="form-grid">
    <div class="full"><label>Nombre *</label><input type="text" name="CategoryName" value="<?= esc($item['CategoryName']) ?>" required></div>
    <div class="full"><label>Descripción *</label><textarea name="Description" rows="3" required><?= esc($item['Description']) ?></textarea></div>
  </div>
  <div style="margin-top:20px;display:flex;gap:10px;justify-content:flex-end;">
    <a href="<?= base_url('categories') ?>" class="btn btn-secondary">Cancelar</a>
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Actualizar</button>
  </div>
</form></div>
