<div class="bento" style="grid-template-columns: repeat(4, 1fr);">
  <div class="b-card featured">
    <div class="b-eyebrow">Mis ingresos generados</div>
    <div class="b-value"><span class="b-curr">$</span><?= number_format($stats['ingresos'], 0) ?></div>
    <div class="b-sub"><?= esc($user['full_name']) ?> · Empleado</div>
  </div>
  <div class="b-card cream"><div class="b-icon"><i class="fa-solid fa-receipt"></i></div><div class="b-eyebrow">Total pedidos</div><div class="b-value tabular"><?= number_format($stats['total']) ?></div></div>
  <div class="b-card warm"><div class="b-icon"><i class="fa-solid fa-clock"></i></div><div class="b-eyebrow">Nuevos</div><div class="b-value tabular"><?= (int)($stats['nuevos'] ?? 0) ?></div></div>
  <div class="b-card purple"><div class="b-icon"><i class="fa-solid fa-file-invoice"></i></div><div class="b-eyebrow">Facturados</div><div class="b-value tabular"><?= (int)($stats['facturados'] ?? 0) ?></div></div>
  <div class="b-card ocean"><div class="b-icon"><i class="fa-solid fa-truck-fast"></i></div><div class="b-eyebrow">Enviados</div><div class="b-value tabular"><?= (int)($stats['enviados'] ?? 0) ?></div></div>
  <div class="b-card"><div class="b-icon"><i class="fa-solid fa-box-open"></i></div><div class="b-eyebrow">Entregados</div><div class="b-value tabular"><?= (int)($stats['completados'] ?? 0) ?></div></div>
  <div class="b-card"><div class="b-icon"><i class="fa-solid fa-ban"></i></div><div class="b-eyebrow">Cancelados</div><div class="b-value tabular"><?= (int)($stats['cancelados'] ?? 0) ?></div></div>
</div>

<div class="card">
  <h3 style="margin-bottom: 18px;"><i class="fa-solid fa-list-check" style="color: var(--coral);"></i> Mis últimas operaciones</h3>
  <table>
    <thead><tr><th>Pedido</th><th>Cliente</th><th>Fecha</th><th>Total</th><th>Estado</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($orders as $o): ?>
      <tr>
        <td><strong class="tabular">#<?= (int) $o['OrderID'] ?></strong></td>
        <td><?= esc($o['CustomerName'] ?? '—') ?></td>
        <td style="font-family:var(--font-mono); font-size:.82rem;"><?= esc($o['OrderDate']) ?></td>
        <td class="tabular"><strong>$<?= number_format($o['Total'], 2) ?></strong></td>
        <td><span class="status-pill status-<?= esc($o['Status']) ?>"><?= ucfirst($o['Status']) ?></span></td>
        <td><a class="btn btn-sm btn-secondary" href="<?= base_url('orders/detalles/' . $o['OrderID'] . '?from=mine') ?>" data-testid="btn-view-mine-<?= (int)$o['OrderID'] ?>">Ver <i class="fa-solid fa-arrow-right"></i></a></td>
      </tr>
    <?php endforeach; if (empty($orders)): ?><tr><td colspan="6" class="empty">Sin pedidos asignados.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
