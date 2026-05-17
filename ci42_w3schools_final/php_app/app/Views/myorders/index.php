<?php if (empty($orders)): ?>
<div class="empty-state" style="grid-column:1/-1;">
  <i class="fa-solid fa-clipboard-list"></i>
  <p>Aún no has realizado ningún pedido.</p>
  <a href="<?= base_url('catalogo') ?>" class="btn btn-primary" style="margin-top:18px;"><i class="fa-solid fa-store"></i> Explorar catálogo</a>
</div>
<?php else: ?>

<div class="table-wrap">
  <table>
    <thead><tr><th>Pedido</th><th>Fecha</th><th>Transportista</th><th>Total</th><th>Estado</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($orders as $o): ?>
    <tr>
      <td><strong class="tabular">#<?= (int) $o['OrderID'] ?></strong></td>
      <td><?= esc($o['OrderDate']) ?></td>
      <td><?= esc($o['ShipperName'] ?? '—') ?></td>
      <td class="tabular"><strong>$<?= number_format($o['Total'], 2) ?></strong></td>
      <td><span class="status-pill status-<?= esc($o['Status']) ?>"><?= ucfirst($o['Status']) ?></span></td>
      <td class="actions">
        <a class="btn btn-sm btn-secondary" href="<?= base_url('mis-pedidos/' . $o['OrderID']) ?>">Ver <i class="fa-solid fa-arrow-right"></i></a>
      </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php endif; ?>
