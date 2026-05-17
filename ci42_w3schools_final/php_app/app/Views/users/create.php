<div class="card" style="max-width:760px;">
<?php if (!empty($errores)): ?><div class="error-list"><?php foreach ($errores as $e): ?><div>• <?= esc($e) ?></div><?php endforeach; ?></div><?php endif; ?>
<?php if (session()->getFlashdata('error')): ?><div class="alerta error"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>
<form action="<?= base_url('users/store') ?>" method="post">
  <div class="form-grid">
    <div><label>Username *</label><input type="text" name="username" value="<?= esc($old['username'] ?? '') ?>" required minlength="3"></div>
    <div><label>Contraseña *</label><input type="password" name="password" required minlength="3"></div>
    <div class="full"><label>Nombre completo *</label><input type="text" name="full_name" value="<?= esc($old['full_name'] ?? '') ?>" required></div>
    <div class="full"><label>Email</label><input type="email" name="email" value="<?= esc($old['email'] ?? '') ?>"></div>
    <div><label>Rol *</label>
      <select name="role" id="role-sel" required onchange="toggleLink()">
        <option value="cliente"  <?= (($old['role'] ?? 'cliente') === 'cliente') ? 'selected' : '' ?>>Cliente</option>
        <option value="empleado" <?= (($old['role'] ?? '') === 'empleado') ? 'selected' : '' ?>>Empleado</option>
        <option value="admin"    <?= (($old['role'] ?? '') === 'admin') ? 'selected' : '' ?>>Admin</option>
      </select>
    </div>
    <div><label>Estado *</label>
      <select name="status" required>
        <option value="activo"   <?= (($old['status'] ?? 'activo') === 'activo') ? 'selected' : '' ?>>Activo</option>
        <option value="inactivo" <?= (($old['status'] ?? '') === 'inactivo') ? 'selected' : '' ?>>Inactivo</option>
      </select>
    </div>

    <div class="full" id="link-emp" style="display:none; background:#FFF4F0; padding:14px 16px; border-radius:10px; border-left:4px solid var(--coral);">
      <label><strong>Vincular a empleado *</strong> (solo aparecen empleados sin user)</label>
      <select name="employee_id" data-testid="select-link-employee">
        <option value="">-- Seleccionar empleado --</option>
        <?php foreach ($unlinked_employees as $e): ?>
          <option value="<?= (int)$e['EmployeeID'] ?>"><?= '#' . (int)$e['EmployeeID'] . ' · ' . esc($e['FirstName'] . ' ' . $e['LastName']) ?></option>
        <?php endforeach; ?>
      </select>
      <small style="color:var(--text-muted); font-size:.74rem;"><?= count($unlinked_employees) ?> empleado(s) sin vincular disponibles</small>
    </div>

    <div class="full" id="link-cus" style="display:none; background:#FFF4F0; padding:14px 16px; border-radius:10px; border-left:4px solid var(--coral);">
      <label><strong>Vincular a cliente *</strong> (solo aparecen clientes sin user)</label>
      <select name="customer_id" data-testid="select-link-customer">
        <option value="">-- Seleccionar cliente --</option>
        <?php foreach ($unlinked_customers as $c): ?>
          <option value="<?= (int)$c['CustomerID'] ?>"><?= '#' . (int)$c['CustomerID'] . ' · ' . esc($c['CustomerName']) . ' · ' . esc($c['City'] . ', ' . $c['Country']) ?></option>
        <?php endforeach; ?>
      </select>
      <small style="color:var(--text-muted); font-size:.74rem;"><?= count($unlinked_customers) ?> cliente(s) sin vincular disponibles</small>
    </div>
  </div>
  <div style="margin-top:20px;display:flex;gap:10px;justify-content:flex-end;">
    <a href="<?= base_url('users') ?>" class="btn btn-secondary">Cancelar</a>
    <button type="submit" class="btn btn-primary" data-testid="btn-save-user"><i class="fa-solid fa-floppy-disk"></i> Registrar</button>
  </div>
</form>
</div>
<script>
function toggleLink() {
  const r = document.getElementById('role-sel').value;
  document.getElementById('link-emp').style.display = (r === 'empleado') ? '' : 'none';
  document.getElementById('link-cus').style.display = (r === 'cliente')  ? '' : 'none';
}
toggleLink();
</script>
