<div class="card" style="max-width:760px;">
<?php if (!empty($errores)): ?><div class="error-list"><?php foreach ($errores as $e): ?><div>• <?= esc($e) ?></div><?php endforeach; ?></div><?php endif; ?>
<form action="<?= base_url('employees/store') ?>" method="post">
  <div class="form-grid">
    <div><label>Apellido *</label><input type="text" name="LastName" value="<?= esc($old['LastName'] ?? '') ?>" required></div>
    <div><label>Nombre *</label><input type="text" name="FirstName" value="<?= esc($old['FirstName'] ?? '') ?>" required></div>
    <div class="full"><label>Fecha de nacimiento *</label><input type="date" name="BirthDate" max="<?= date('Y-m-d', strtotime('-18 years')) ?>" value="<?= esc($old['BirthDate'] ?? '') ?>" required></div>
    <div class="full"><label>Notas</label><textarea name="Notes" rows="4"><?= esc($old['Notes'] ?? '') ?></textarea></div>
  </div>
  <div style="margin-top:20px;display:flex;gap:10px;justify-content:flex-end;">
    <a href="<?= base_url('employees') ?>" class="btn btn-secondary">Cancelar</a>
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Registrar</button>
  </div>
</form></div>
