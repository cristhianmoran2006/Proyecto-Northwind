<div class="bento" style="grid-template-columns: repeat(<?= count($byStatus) ?>, 1fr);">
  <?php $palette = ['pendiente'=>'cream','confirmado'=>'ocean','despachado'=>'purple','entregado'=>'warm','cancelado'=>''];
   $icons = ['pendiente'=>'clock','confirmado'=>'check','despachado'=>'truck-fast','entregado'=>'box-open','cancelado'=>'ban'];
   foreach ($byStatus as $s): ?>
  <div class="b-card <?= $palette[$s['Status']] ?? '' ?>">
    <div class="b-icon"><i class="fa-solid fa-<?= $icons[$s['Status']] ?? 'circle' ?>"></i></div>
    <div class="b-eyebrow"><?= ucfirst($s['Status']) ?></div>
    <div class="b-value tabular"><?= number_format($s['total']) ?></div>
    <div class="b-sub">$<?= number_format($s['monto'], 0) ?> en monto</div>
  </div>
  <?php endforeach; ?>
</div>

<div class="dash-grid">
  <div class="card">
    <h3><i class="fa-solid fa-chart-pie"></i> Ventas por categoría <span class="h-pill">Confirmadas</span></h3>
    <table>
      <thead><tr><th>Categoría</th><th>Pedidos</th><th>Unidades</th><th style="text-align:right;">Ingresos</th></tr></thead>
      <tbody>
        <?php foreach ($byCat as $c): ?>
        <tr>
          <td><strong><?= esc($c['CategoryName']) ?></strong></td>
          <td class="tabular"><?= (int) $c['pedidos'] ?></td>
          <td class="tabular"><?= number_format($c['unidades']) ?></td>
          <td class="tabular" style="text-align:right;"><strong>$<?= number_format($c['ingresos'], 2) ?></strong></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div class="card">
    <h3><i class="fa-solid fa-triangle-exclamation"></i> Bajo stock <span class="h-pill">≤ 30</span></h3>
    <?php if (empty($lowStock)): ?>
      <p style="color: var(--text-muted); font-style: italic;">Sin productos con bajo stock 👍</p>
    <?php else: foreach ($lowStock as $p): ?>
      <div style="display:flex; justify-content:space-between; padding: 10px 0; border-bottom: 1px solid var(--border);">
        <div>
          <strong><?= esc($p['ProductName']) ?></strong>
          <div style="font-size:.75rem; color:var(--text-muted);"><?= esc($p['CategoryName']) ?> · <?= esc($p['Unit']) ?></div>
        </div>
        <span class="status-pill <?= $p['Stock'] <= 10 ? 'status-cancelado' : 'status-pendiente' ?>"><?= (int) $p['Stock'] ?> u.</span>
      </div>
    <?php endforeach; endif; ?>
  </div>
</div>

<div class="card" style="margin-top: 20px;">
  <h3><i class="fa-solid fa-user-tie"></i> Ventas por empleado</h3>
  <table>
    <thead><tr><th>Empleado</th><th>Pedidos</th><th style="text-align:right;">Ingresos</th></tr></thead>
    <tbody>
      <?php foreach ($byEmp as $e): ?>
      <tr>
        <td><strong><?= esc($e['empleado']) ?></strong></td>
        <td class="tabular"><?= (int) $e['pedidos'] ?></td>
        <td class="tabular" style="text-align:right;"><strong>$<?= number_format($e['ingresos'], 2) ?></strong></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<div class="card" style="margin-top: 20px;">
  <h3><i class="fa-solid fa-arrows-up-down"></i> Movimientos de stock recientes <a href="<?= base_url('reports/audit') ?>" class="h-pill" style="margin-left:auto;">Ver auditoría completa <i class="fa-solid fa-arrow-right"></i></a></h3>
  <table>
    <thead><tr><th>Fecha</th><th>Producto</th><th>Tipo</th><th>Cantidad</th><th>Antes → Después</th><th>Usuario</th></tr></thead>
    <tbody>
      <?php foreach ($stockMoves as $m): ?>
      <tr>
        <td style="font-family:var(--font-mono); font-size:.78rem; color:var(--text-muted);"><?= esc($m['created_at']) ?></td>
        <td><?= esc($m['ProductName'] ?? '—') ?></td>
        <td><span class="badge <?= $m['movement_type']==='venta'||$m['movement_type']==='salida' ? 'badge-danger' : 'badge-success' ?>"><?= esc($m['movement_type']) ?></span></td>
        <td class="tabular" style="font-weight:600; color:<?= $m['quantity']<0?'var(--danger)':'var(--success)' ?>;"><?= $m['quantity']>0?'+':'' ?><?= $m['quantity'] ?></td>
        <td class="tabular"><?= $m['stock_before'] ?> → <?= $m['stock_after'] ?></td>
        <td><?= esc($m['username'] ?? '—') ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
