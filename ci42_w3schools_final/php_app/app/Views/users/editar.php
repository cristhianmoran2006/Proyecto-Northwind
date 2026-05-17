<div class="card" style="max-width:760px;">
<?php if (!empty($errores)): ?><div class="error-list"><?php foreach ($errores as $e): ?><div>• <?= esc($e) ?></div><?php endforeach; ?></div><?php endif; ?>
<?php if (session()->getFlashdata('error')): ?><div class="alerta error"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>
<form action="<?= base_url('users/update/' . $item['id']) ?>" method="post">
  <div class="form-grid">
    <div><label>Username *</label><input type="text" name="username" value="<?= esc($item['username']) ?>" required minlength="3"></div>
    <div><label>Nueva contraseña</label><input type="password" name="password" minlength="3" placeholder="(opcional, min 3)"></div>
    <div class="full"><label>Nombre completo *</label><input type="text" name="full_name" value="<?= esc($item['full_name']) ?>" required></div>
    <div class="full"><label>Email</label><input type="email" name="email" value="<?= esc($item['email']) ?>"></div>
    <div><label>Rol *</label>
      <select name="role" id="role-sel" required onchange="toggleLink()">
        <?php foreach (['cliente'=>'Cliente','empleado'=>'Empleado','admin'=>'Admin'] as $k=>$v): ?>
          <option value="<?= $k ?>" <?= $item['role']===$k?'selected':'' ?>><?= $v ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div><label>Estado *</label>
      <select name="status" required>
        <option value="activo"   <?= $item['status']==='activo'?'selected':'' ?>>Activo</option>
        <option value="inactivo" <?= $item['status']==='inactivo'?'selected':'' ?>>Inactivo</option>
      </select>
    </div>

    <div class="full" id="link-emp" style="display:none; background:#FFF4F0; padding:14px 16px; border-radius:10px; border-left:4px solid var(--coral);">
      <label><strong>Vincular a empleado</strong></label>
      <select name="employee_id">
        <option value="">-- Sin vincular --</option>
        <?php foreach ($unlinked_employees as $e): ?>
          <option value="<?= (int)$e['EmployeeID'] ?>" <?= ((int)($item['employee_id']??0) === (int)$e['EmployeeID']) ? 'selected' : '' ?>><?= '#' . (int)$e['EmployeeID'] . ' · ' . esc($e['FirstName'] . ' ' . $e['LastName']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="full" id="link-cus" style="display:none; background:#FFF4F0; padding:14px 16px; border-radius:10px; border-left:4px solid var(--coral);">
      <label><strong>Vincular a cliente</strong></label>
      <select name="customer_id">
        <option value="">-- Sin vincular --</option>
        <?php foreach ($unlinked_customers as $c): ?>
          <option value="<?= (int)$c['CustomerID'] ?>" <?= ((int)($item['customer_id']??0) === (int)$c['CustomerID']) ? 'selected' : '' ?>><?= '#' . (int)$c['CustomerID'] . ' · ' . esc($c['CustomerName']) . ' · ' . esc($c['City'] . ', ' . $c['Country']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>
  <div style="margin-top:20px;display:flex;gap:10px;justify-content:flex-end;">
    <a href="<?= base_url('users') ?>" class="btn btn-secondary">Cancelar</a>
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Actualizar</button>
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
