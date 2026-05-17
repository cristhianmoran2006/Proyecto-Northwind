<div class="cart-grid">
  <div class="card">
    <h3 style="margin-bottom: 18px;"><i class="fa-solid fa-clipboard-check" style="color: var(--coral);"></i> Revisión del pedido</h3>
    <?php foreach ($rows as $r): ?>
    <div class="cart-item">
      <div class="ci-img" style="background-image:url('<?= esc($r['ImageURL']) ?>')"></div>
      <div>
        <div class="ci-title"><?= esc($r['ProductName']) ?></div>
        <div class="ci-meta"><span class="badge badge-info"><?= esc($r['CategoryName']) ?></span> · <?= esc($r['Unit']) ?></div>
      </div>
      <div style="font-family: var(--font-mono); font-weight:600;"><?= $r['qty'] ?> × $<?= number_format($r['Price'], 2) ?></div>
      <div class="ci-price">$<?= number_format($r['subtotal'], 2) ?></div>
    </div>
    <?php endforeach; ?>

    <form method="post" action="<?= base_url('carrito/place') ?>" style="margin-top: 26px;">
      <div class="form-grid">
        <div class="full">
          <label>Transportista preferido</label>
          <select name="shipper_id" required>
            <?php foreach ($shippers as $s): ?>
              <option value="<?= $s['ShipperID'] ?>"><?= esc($s['ShipperName']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="full">
          <label>Notas para el pedido (opcional)</label>
          <textarea name="note" rows="3" placeholder="Instrucciones de entrega, dirección alternativa..."></textarea>
        </div>
      </div>
      <div style="display:flex; gap:10px; justify-content:space-between; align-items:center; margin-top: 22px; flex-wrap: wrap;">
        <a href="<?= base_url('carrito') ?>" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Volver al carrito</a>
        <button type="submit" class="btn btn-accent" data-testid="btn-place-order" style="padding: 14px 30px; font-size: .9rem;"><i class="fa-solid fa-paper-plane"></i> Realizar pedido · $<?= number_format($total, 2) ?></button>
      </div>
    </form>
  </div>

  <aside class="cart-summary">
    <h3>Total a pagar</h3>
    <div class="summary-row"><span>Productos</span><span class="tabular"><?= $count ?></span></div>
    <div class="summary-row"><span>Subtotal</span><span class="tabular">$<?= number_format($total, 2) ?></span></div>
    <div class="summary-row total"><span>Total</span><span class="tabular">$<?= number_format($total, 2) ?></span></div>
    <div style="margin-top: 22px; padding: 14px; background: var(--sun-soft); border-radius: var(--radius); font-size: .78rem; line-height: 1.5;">
      <strong>Próximos pasos:</strong><br>
      1. Confirmas tu pedido y queda <em>pendiente</em>.<br>
      2. Un empleado verifica stock y <em>confirma</em>.<br>
      3. Se <em>despacha</em> con el transportista.<br>
      4. Se marca como <em>entregado</em>.
    </div>
  </aside>
</div>
