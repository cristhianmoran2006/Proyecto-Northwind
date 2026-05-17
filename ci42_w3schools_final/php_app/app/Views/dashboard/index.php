<div class="bento">
  <div class="b-card featured" data-testid="stat-ingresos">
    <div class="b-eyebrow">Ingresos totales · Estimado</div>
    <div class="b-value"><span class="b-curr">$</span><?= number_format($stats['ingresos'], 0) ?></div>
    <div class="b-sub">Calculado a partir del histórico de pedidos × precio unitario</div>
  </div>
  <div class="b-card warm" data-testid="stat-productos">
    <div class="b-icon"><i class="fa-solid fa-box"></i></div>
    <div class="b-eyebrow">Productos</div>
    <div class="b-value tabular"><?= number_format($stats['productos']) ?></div>
    <div class="b-sub">en catálogo activo</div>
  </div>
  <div class="b-card cream" data-testid="stat-ordenes">
    <div class="b-icon"><i class="fa-solid fa-receipt"></i></div>
    <div class="b-eyebrow">Órdenes</div>
    <div class="b-value tabular"><?= number_format($stats['ordenes']) ?></div>
    <div class="b-sub">pedidos procesados</div>
  </div>
  <div class="b-card ocean" data-testid="stat-clientes">
    <div class="b-icon"><i class="fa-solid fa-users"></i></div>
    <div class="b-eyebrow">Clientes</div>
    <div class="b-value tabular"><?= number_format($stats['clientes']) ?></div>
    <div class="b-sub">cuentas en CRM</div>
  </div>
  <div class="b-card" data-testid="stat-categorias">
    <div class="b-icon"><i class="fa-solid fa-tags"></i></div>
    <div class="b-eyebrow">Categorías</div>
    <div class="b-value tabular"><?= number_format($stats['categorias']) ?></div>
    <div class="b-sub">familias de producto</div>
  </div>
  <div class="b-card purple" data-testid="stat-proveedores">
    <div class="b-icon"><i class="fa-solid fa-truck"></i></div>
    <div class="b-eyebrow">Proveedores</div>
    <div class="b-value tabular"><?= number_format($stats['proveedores']) ?></div>
    <div class="b-sub">red comercial</div>
  </div>
  <div class="b-card" data-testid="stat-empleados">
    <div class="b-icon"><i class="fa-solid fa-id-badge"></i></div>
    <div class="b-eyebrow">Empleados</div>
    <div class="b-value tabular"><?= number_format($stats['empleados']) ?></div>
    <div class="b-sub">en plantilla</div>
  </div>
  <div class="b-card" data-testid="stat-usuarios">
    <div class="b-icon"><i class="fa-solid fa-user-shield"></i></div>
    <div class="b-eyebrow">Usuarios sistema</div>
    <div class="b-value tabular"><?= number_format($stats['usuarios']) ?></div>
    <div class="b-sub">con acceso activo</div>
  </div>
</div>

<div class="dash-grid">
  <div class="card">
    <h3><i class="fa-solid fa-trophy"></i> Productos más vendidos <span class="h-pill">Top 5</span></h3>
    <table>
      <thead><tr><th>Producto</th><th style="text-align: right;">Unidades</th></tr></thead>
      <tbody>
        <?php foreach ($top as $i => $t): ?>
          <tr>
            <td>
              <span class="rank-num"><?= str_pad($i+1, 2, '0', STR_PAD_LEFT) ?></span>
              <strong><?= esc($t['ProductName']) ?></strong>
            </td>
            <td style="text-align: right;" class="tabular"><strong><?= number_format($t['vendidos']) ?></strong></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div class="card">
    <h3><i class="fa-solid fa-chart-simple"></i> Distribución por categoría</h3>
    <?php $max = max(array_column($porCat, 'total')) ?: 1; foreach ($porCat as $pc): $w = round($pc['total'] / $max * 100); ?>
      <div class="bar-row">
        <div class="br-top"><span><?= esc($pc['CategoryName']) ?></span><strong class="tabular"><?= $pc['total'] ?></strong></div>
        <div class="br-track"><div class="br-fill" style="width: <?= $w ?>%;"></div></div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<div class="card" style="margin-top: 22px;">
  <h3><i class="fa-solid fa-clock-rotate-left"></i> Últimas órdenes registradas <span class="h-pill">Recientes</span></h3>
  <table>
    <thead><tr><th>Orden</th><th>Cliente</th><th>Fecha</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($ultOrdenes as $o): ?>
      <tr>
        <td><strong class="tabular">#<?= (int) $o['OrderID'] ?></strong></td>
        <td><?= esc($o['CustomerName'] ?? '—') ?></td>
        <td><span class="dot dot-success"><?= esc($o['OrderDate']) ?></span></td>
        <td class="actions"><a class="btn btn-sm btn-secondary" href="<?= base_url('orders/detalles/' . $o['OrderID']) ?>">Ver detalle <i class="fa-solid fa-arrow-right"></i></a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
