<?php
$user = session()->get('user');
// Determinar foto actual del usuario según vínculo
$avatarUrl = null;
if (!empty($employee['Photo'])) $avatarUrl = base_url('uploads/' . $employee['Photo']);
elseif (!empty($customer['Photo'])) $avatarUrl = base_url('uploads/' . $customer['Photo']);
elseif (!empty($profile_photo)) $avatarUrl = base_url('uploads/' . $profile_photo);
?>
<?php if (session()->getFlashdata('mensaje')): ?><div class="alerta success"><?= esc(session()->getFlashdata('mensaje')) ?></div><?php endif; ?>
<?php if (session()->getFlashdata('error')): ?><div class="alerta error"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>

<div class="card">
  <div class="profile-card">
    <div style="display:flex; flex-direction:column; align-items:center; gap:14px;">
      <?php if ($avatarUrl): ?>
        <img src="<?= esc($avatarUrl) ?>" alt="avatar" data-testid="profile-photo" style="width:128px;height:128px;border-radius:50%;object-fit:cover;border:4px solid var(--coral); box-shadow:0 8px 24px rgba(0,0,0,.12);">
      <?php else: ?>
        <div class="p-avatar"><?= strtoupper(substr($user['full_name'], 0, 1)) ?></div>
      <?php endif; ?>

      <form action="<?= base_url('perfil/foto') ?>" method="post" enctype="multipart/form-data" style="display:flex; flex-direction:column; gap:8px; align-items:center;">
        <label class="btn btn-secondary" style="cursor:pointer;" for="file-photo" data-testid="btn-choose-photo">
          <i class="fa-solid fa-camera"></i> Cambiar foto
          <input id="file-photo" type="file" name="Photo" accept="image/*" required onchange="this.form.submit()" style="display:none;" data-testid="input-profile-photo">
        </label>
        <small style="color:var(--text-muted); font-size:.72rem;">JPG / PNG / GIF · máx 2MB</small>
      </form>
    </div>

    <div style="width:100%;">
      <div style="font-size:.7rem; letter-spacing:2.5px; text-transform:uppercase; color:var(--coral); font-weight:700; margin-bottom: 6px;">Cuenta</div>
      <h2 style="margin-bottom: 10px;"><?= esc($user['full_name']) ?></h2>
      <span class="role-pill role-<?= esc($user['role']) ?>"><?= ucfirst($user['role']) ?></span>

      <div class="profile-info" style="margin-top: 24px;">
        <div class="pi-row"><div class="pi-label">Usuario</div><div class="pi-value"><?= esc($user['username']) ?></div></div>
        <div class="pi-row"><div class="pi-label">Email</div><div class="pi-value"><?= esc($user['email'] ?: '—') ?></div></div>

        <?php if (!empty($customer)): ?>
        <div class="pi-row"><div class="pi-label">Compañía</div><div class="pi-value"><?= esc($customer['CustomerName']) ?></div></div>
        <div class="pi-row"><div class="pi-label">Contacto</div><div class="pi-value"><?= esc($customer['ContactName']) ?></div></div>
        <div class="pi-row"><div class="pi-label">Dirección</div><div class="pi-value"><?= esc($customer['Address']) ?></div></div>
        <div class="pi-row"><div class="pi-label">Ciudad / País</div><div class="pi-value"><?= esc($customer['City']) ?> · <?= esc($customer['Country']) ?></div></div>
        <?php endif; ?>

        <?php if (!empty($employee)): ?>
        <div class="pi-row"><div class="pi-label">Nombre legal</div><div class="pi-value"><?= esc($employee['FirstName']) ?> <?= esc($employee['LastName']) ?></div></div>
        <div class="pi-row"><div class="pi-label">Fecha de nacimiento</div><div class="pi-value"><?= esc($employee['BirthDate']) ?></div></div>
        <?php endif; ?>
      </div>

      <?php if ($user['role'] === 'cliente' && isset($my_orders)): ?>
      <div class="stat-strip">
        <div class="ss-item"><div class="ss-label">Pedidos realizados</div><div class="ss-value"><?= number_format($my_orders) ?></div></div>
        <div class="ss-item"><div class="ss-label">Total comprado</div><div class="ss-value">$<?= number_format($my_total, 0) ?></div></div>
        <div class="ss-item"><div class="ss-label">En carrito</div><div class="ss-value"><?= (int) array_sum(session()->get('cart') ?? []) ?></div></div>
      </div>
      <?php endif; ?>

      <?php if ($user['role'] === 'empleado' && isset($handled)): ?>
      <div class="stat-strip">
        <div class="ss-item"><div class="ss-label">Pedidos gestionados</div><div class="ss-value"><?= number_format($handled) ?></div></div>
        <div class="ss-item"><div class="ss-label">Ingresos generados</div><div class="ss-value">$<?= number_format($handled_total, 0) ?></div></div>
        <div class="ss-item"><div class="ss-label">Rol</div><div class="ss-value" style="font-size:1.1rem;">Empleado</div></div>
      </div>
      <?php endif; ?>

      <?php if ($user['role'] === 'cliente'): ?>
        <div style="margin-top: 24px;"><a href="<?= base_url('mis-pedidos') ?>" class="btn btn-primary"><i class="fa-solid fa-clipboard-list"></i> Ver mis pedidos</a></div>
      <?php endif; ?>
    </div>
  </div>
</div>
