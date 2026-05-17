<div class="card" style="max-width:760px;">
<?php
$isAdmin = session()->get('user.role') === 'admin';
$photo = $item['Photo'] ?? null;
?>
<?php if (!empty($errores)): ?><div class="error-list"><?php foreach ($errores as $e): ?><div>• <?= esc($e) ?></div><?php endforeach; ?></div><?php endif; ?>
<?php if (session()->getFlashdata('error')): ?><div class="alerta error"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>
<form action="<?= base_url('customers/update/' . $item['CustomerID']) ?>" method="post" enctype="multipart/form-data">
  <?php if (!empty($photo)): ?>
  <div style="display:flex; align-items:center; gap:18px; margin-bottom: 18px;">
    <img src="<?= base_url('uploads/' . $photo) ?>" alt="foto" style="width:96px;height:96px;border-radius:50%;object-fit:cover;border:3px solid var(--coral);">
    <div><strong><?= esc($item['CustomerName']) ?></strong><div style="font-size:.8rem;color:var(--text-muted);">Foto actual</div></div>
  </div>
  <?php endif; ?>
  <div class="form-grid">
    <div class="full"><label>Nombre del cliente *</label><input type="text" name="CustomerName" value="<?= esc($item['CustomerName']) ?>" required></div>
    <div><label>Persona de contacto *</label><input type="text" name="ContactName" value="<?= esc($item['ContactName']) ?>" required></div>
    <div><label>Código postal *</label><input type="text" name="PostalCode" value="<?= esc($item['PostalCode']) ?>" required></div>
    <div class="full"><label>Dirección *</label><input type="text" name="Address" value="<?= esc($item['Address']) ?>" required></div>
    <div><label>Ciudad *</label><input type="text" name="City" value="<?= esc($item['City']) ?>" required></div>
    <div><label>País *</label><input type="text" name="Country" value="<?= esc($item['Country']) ?>" required></div>
    <div class="full"><label>Reemplazar foto (opcional)</label><input type="file" name="Photo" accept="image/*"></div>
    <?php if ($isAdmin): ?>
    <div class="full" style="background:#FFF4F0; padding: 14px 16px; border-radius: 10px; border-left: 4px solid var(--coral);">
      <label><strong>Razón del cambio *</strong> (obligatorio para administradores, queda registrado en bitácora)</label>
      <input type="text" name="admin_reason" required placeholder="Ej.: Corrección de dirección a pedido del cliente">
    </div>
    <?php endif; ?>
  </div>
  <div style="margin-top:20px;display:flex;gap:10px;justify-content:flex-end;">
    <a href="<?= base_url('customers') ?>" class="btn btn-secondary">Cancelar</a>
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Actualizar</button>
  </div>
</form>
</div>
