<div class="card" style="max-width:820px;">
<?php if (!empty($errores)): ?><div class="error-list"><?php foreach ($errores as $e): ?><div>• <?= esc($e) ?></div><?php endforeach; ?></div><?php endif; ?>
<form action="<?= base_url('products/update/' . $item['ProductID']) ?>" method="post">
  <div class="form-grid">
    <div class="full"><label>Nombre del producto *</label><input type="text" name="ProductName" value="<?= esc($item['ProductName']) ?>" required></div>
    <div><label>Categoría *</label>
      <select name="CategoryID" required>
        <?php foreach ($categories as $c): ?><option value="<?= $c['CategoryID'] ?>" <?= ($item['CategoryID'] == $c['CategoryID'] ? 'selected' : '') ?>><?= esc($c['CategoryName']) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div><label>Proveedor *</label>
      <select name="SupplierID" required>
        <?php foreach ($suppliers as $s): ?><option value="<?= $s['SupplierID'] ?>" <?= ($item['SupplierID'] == $s['SupplierID'] ? 'selected' : '') ?>><?= esc($s['SupplierName']) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div><label>Unidad *</label><input type="text" name="Unit" value="<?= esc($item['Unit']) ?>" required></div>
    <div><label>Precio (USD) *</label><input type="number" name="Price" step="0.01" min="0.01" value="<?= esc($item['Price']) ?>" required></div>
    <div><label>Stock actual <small style="color:var(--text-muted); text-transform:none; letter-spacing:0; font-weight:400;">(modificar para ajustar)</small></label><input type="number" name="Stock" min="0" value="<?= (int) $item['Stock'] ?>"></div>
    <div class="full">
      <label>URL de imagen del producto</label>
      <input type="url" name="ImageURL" id="img-url" value="<?= esc($item['ImageURL'] ?? '') ?>" placeholder="https://..." onchange="prev()">
      <div style="margin-top:10px;"><img id="img-prev" src="<?= esc($item['ImageURL'] ?? '') ?>" style="max-width:200px; max-height:140px; border-radius:var(--radius); display:<?= !empty($item['ImageURL']) ? 'block' : 'none' ?>;" onerror="this.style.display='none'"></div>
    </div>
    <?php if (session()->get('user.role') === 'admin'): ?>
    <div class="full" style="background: var(--warning-soft); padding: 18px; border-radius: var(--radius); border-left: 4px solid var(--warning);">
      <label style="color: #7C4513;"><i class="fa-solid fa-shield"></i> Razón del cambio (obligatorio para admin)</label>
      <textarea name="admin_reason" rows="2" placeholder="Ej: Corrección de precio mal cargado, actualización de imagen oficial..." required style="background:#fff;"></textarea>
      <small style="color:var(--text-muted); font-size:.72rem;">Este motivo queda registrado en la bitácora de auditoría administrativa.</small>
    </div>
    <?php endif; ?>
  </div>
  <div style="margin-top:20px;display:flex;gap:10px;justify-content:flex-end;">
    <a href="<?= base_url('products') ?>" class="btn btn-secondary"><i class="fa-solid fa-xmark"></i> Cancelar</a>
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Actualizar</button>
  </div>
</form>
</div>
<script>function prev(){const u=document.getElementById('img-url').value;const p=document.getElementById('img-prev');if(u){p.src=u;p.style.display='block';}else p.style.display='none';}</script>
