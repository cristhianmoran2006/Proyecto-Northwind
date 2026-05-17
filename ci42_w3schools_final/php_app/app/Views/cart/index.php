<?php $cartImgs = [
  'https://images.unsplash.com/photo-1542838132-92c53300491e?w=300&q=70',
]; ?>

<?php if (empty($rows)): ?>
  <div class="empty-state" style="grid-column:1/-1;">
    <i class="fa-solid fa-cart-shopping"></i>
    <p>Tu carrito está vacío.</p>
    <a href="<?= base_url('catalogo') ?>" class="btn btn-primary" style="margin-top:18px;"><i class="fa-solid fa-store"></i> Ir al catálogo</a>
  </div>
<?php else: ?>

<div class="cart-grid">
  <div class="card">
    <h3 style="margin-bottom: 8px;"><?= $count ?> producto<?= $count==1?'':'s' ?> en tu carrito</h3>
    <p style="color: var(--text-muted); font-size:.88rem; margin-bottom: 18px;">Ajusta cantidades o elimina productos antes de confirmar.</p>

    <?php foreach ($rows as $r): ?>
    <div class="cart-item">
      <div class="ci-img" style="background-image:url('<?= esc($r['ImageURL']) ?>')"></div>
      <div>
        <div class="ci-title"><?= esc($r['ProductName']) ?></div>
        <div class="ci-meta"><span class="badge badge-info"><?= esc($r['CategoryName']) ?></span> · <?= esc($r['Unit']) ?></div>
        <div class="stock-line <?= $r['Stock'] <= 0 ? 'stock-out' : ($r['Stock'] < 20 ? 'stock-low' : 'stock-ok') ?>">
          <i class="fa-solid fa-circle" style="font-size:.4rem"></i> <?= (int) $r['Stock'] ?> disponibles
        </div>
      </div>
      <form method="post" action="<?= base_url('carrito/update/' . $r['ProductID']) ?>" style="display:flex; gap:6px; align-items:center;">
        <input type="number" name="qty" class="qty-input" value="<?= $r['qty'] ?>" min="0" max="<?= $r['Stock'] ?>" onchange="this.form.submit()">
      </form>
      <div style="text-align:right;">
        <div class="ci-price">$<?= number_format($r['subtotal'], 2) ?></div>
        <a href="<?= base_url('carrito/remove/' . $r['ProductID']) ?>" style="color: var(--danger); font-size:.78rem;"><i class="fa-solid fa-trash"></i> Quitar</a>
      </div>
    </div>
    <?php endforeach; ?>

    <div style="display:flex; justify-content:flex-end; padding-top: 18px;">
      <a href="<?= base_url('carrito/clear') ?>" onclick="return confirm('¿Vaciar carrito?')" class="btn btn-secondary"><i class="fa-solid fa-broom"></i> Vaciar carrito</a>
    </div>
  </div>

  <aside class="cart-summary">
    <h3><i class="fa-solid fa-receipt" style="color: var(--coral);"></i> Resumen</h3>
    <div class="summary-row"><span>Productos</span><span class="tabular"><?= $count ?></span></div>
    <div class="summary-row"><span>Subtotal</span><span class="tabular">$<?= number_format($total, 2) ?></span></div>
    <div class="summary-row"><span>Envío</span><span style="color: var(--success); font-weight:600;">Gratis</span></div>
    <div class="summary-row total"><span>Total</span><span class="tabular">$<?= number_format($total, 2) ?></span></div>
    <a href="<?= base_url('carrito/checkout') ?>" class="btn btn-accent btn-block" style="margin-top: 22px; padding: 16px; font-size: .92rem;" data-testid="btn-checkout">
      <i class="fa-solid fa-arrow-right"></i> Confirmar pedido
    </a>
    <p style="font-size:.74rem; color: var(--text-muted); margin-top: 14px; text-align: center;">Tu pedido quedará en estado <strong>nuevo</strong> y se asignará automáticamente a un empleado.</p>
  </aside>
</div>

<?php endif; ?>
