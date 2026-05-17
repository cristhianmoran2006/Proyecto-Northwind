<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Factura <?= esc($order['InvoiceNumber'] ?? '#' . $order['OrderID']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?= base_url('css/styles.css') ?>">
<style>
@media print { body { background: #fff !important; } .no-print { display: none !important; } .invoice-page { box-shadow: none !important; margin: 0 !important; } }
.invoice-page {
  max-width: 880px; margin: 40px auto;
  background: #fff; padding: 60px;
  border-radius: var(--radius-lg);
  box-shadow: var(--shadow-lg);
  position: relative;
}
.inv-header { display: flex; justify-content: space-between; align-items: flex-start; padding-bottom: 30px; border-bottom: 2px solid var(--ink); margin-bottom: 30px; }
.inv-brand { display: flex; align-items: center; gap: 14px; }
.inv-brand .brand-mark { width: 56px; height: 56px; font-size: 1.8rem; border-radius: 14px; }
.inv-brand .brand-name { font-size: 1.6rem; }
.inv-brand .brand-tag { font-size: .68rem; }
.inv-meta { text-align: right; }
.inv-meta .label { font-size: .68rem; letter-spacing: 2.5px; text-transform: uppercase; color: var(--text-muted); font-weight: 700; }
.inv-meta .num { font-family: var(--font-display); font-size: 2rem; font-weight: 600; color: var(--ink); letter-spacing: -0.02em; margin: 4px 0; font-variant-numeric: tabular-nums; }
.inv-meta .date { font-family: var(--font-mono); font-size: .85rem; color: var(--text-muted); }
.inv-parties { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-bottom: 36px; }
.inv-parties .p-block .p-eyebrow { font-size: .65rem; letter-spacing: 2.5px; text-transform: uppercase; color: var(--coral); font-weight: 700; margin-bottom: 10px; }
.inv-parties .p-block .p-name { font-family: var(--font-display); font-size: 1.3rem; margin-bottom: 4px; }
.inv-parties .p-block .p-detail { font-size: .88rem; color: var(--text-muted); line-height: 1.5; }
.inv-table { width: 100%; border-collapse: collapse; margin-bottom: 26px; }
.inv-table thead th { padding: 14px 0; border-bottom: 1px solid var(--border); text-align: left; font-size: .65rem; letter-spacing: 2.5px; text-transform: uppercase; color: var(--text-muted); }
.inv-table tbody td { padding: 16px 0; border-bottom: 1px solid var(--border); }
.inv-table .num { text-align: right; font-family: var(--font-mono); font-variant-numeric: tabular-nums; }
.inv-totals { display: flex; justify-content: flex-end; }
.inv-totals .t-box { width: 320px; }
.inv-totals .t-row { display: flex; justify-content: space-between; padding: 8px 0; font-size: .92rem; }
.inv-totals .t-row.grand { padding-top: 18px; border-top: 2px solid var(--ink); font-family: var(--font-display); font-size: 2rem; font-weight: 600; }
.inv-footer { margin-top: 50px; padding-top: 24px; border-top: 1px solid var(--border); text-align: center; color: var(--text-muted); font-size: .78rem; }
.inv-footer .stamp { display: inline-block; padding: 8px 18px; border: 2px dashed var(--success); color: var(--success); border-radius: var(--radius); font-weight: 700; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 14px; }
</style>
</head>
<body style="background: var(--bg-2);">

<div class="no-print" style="position:fixed; top:20px; right:20px; z-index:100; display:flex; gap:10px;">
  <button onclick="window.print()" class="btn btn-primary" data-testid="btn-print-invoice"><i class="fa-solid fa-print"></i> Imprimir</button>
  <button onclick="goBack()" class="btn btn-secondary" data-testid="btn-back-invoice"><i class="fa-solid fa-arrow-left"></i> Volver</button>
</div>
<script>
function goBack() {
  // Si la pestaña fue abierta con target="_blank" (sin opener), no hay historia → cerramos
  if (window.opener && !window.opener.closed) { window.close(); return; }
  if (window.history.length > 1) { window.history.back(); return; }
  <?php $user = session()->get('user'); ?>
  window.location.href = '<?= ($user['role'] ?? '') === 'cliente' ? base_url('mis-pedidos') : base_url('orders') ?>';
}
</script>

<div class="invoice-page">
  <div class="inv-header">
    <div class="inv-brand">
      <span class="brand-mark">N</span>
      <span class="brand-text">
        <span class="brand-name">Northstock</span>
        <span class="brand-tag">W3SCHOOLS · INVOICE</span>
      </span>
    </div>
    <div class="inv-meta">
      <div class="label">Factura</div>
      <div class="num"><?= esc($order['InvoiceNumber'] ?? 'PEND-' . $order['OrderID']) ?></div>
      <div class="date">Emitida: <?= esc($order['InvoiceDate'] ?? '—') ?></div>
      <div style="margin-top:10px;"><span class="status-pill status-<?= esc($order['Status']) ?>"><?= ucfirst($order['Status']) ?></span></div>
    </div>
  </div>

  <div class="inv-parties">
    <div class="p-block">
      <div class="p-eyebrow">Facturar a</div>
      <div class="p-name"><?= esc($order['CustomerName']) ?></div>
      <div class="p-detail">
        <?= esc($order['ContactName']) ?><br>
        <?= esc($order['Address']) ?><br>
        <?= esc($order['City']) ?>, <?= esc($order['PostalCode']) ?><br>
        <?= esc($order['Country']) ?>
      </div>
    </div>
    <div class="p-block" style="text-align: right;">
      <div class="p-eyebrow">Detalles del pedido</div>
      <div class="p-detail" style="line-height: 1.8;">
        Pedido #<strong class="tabular"><?= (int) $order['OrderID'] ?></strong><br>
        Fecha: <strong><?= esc($order['OrderDate']) ?></strong><br>
        Transportista: <strong><?= esc($order['ShipperName'] ?? '—') ?></strong><br>
        Vendedor: <strong><?= esc(trim(($order['FirstName']??'').' '.($order['LastName']??''))) ?: '—' ?></strong>
      </div>
    </div>
  </div>

  <table class="inv-table">
    <thead><tr><th>Descripción</th><th class="num">Cantidad</th><th class="num">Precio unit.</th><th class="num">Subtotal</th></tr></thead>
    <tbody>
      <?php $subtotal = 0; foreach ($items as $it): $sub = $it['Quantity'] * $it['Price']; $subtotal += $sub; ?>
      <tr>
        <td>
          <strong style="font-family:var(--font-display);"><?= esc($it['ProductName']) ?></strong>
          <div style="font-size:.78rem; color:var(--text-muted); margin-top:2px;"><?= esc($it['CategoryName']) ?> · <?= esc($it['Unit']) ?></div>
        </td>
        <td class="num"><?= $it['Quantity'] ?></td>
        <td class="num">$<?= number_format($it['Price'], 2) ?></td>
        <td class="num"><strong>$<?= number_format($sub, 2) ?></strong></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div class="inv-totals">
    <div class="t-box">
      <div class="t-row"><span>Subtotal</span><span class="tabular">$<?= number_format($subtotal, 2) ?></span></div>
      <div class="t-row"><span>Envío</span><span style="color: var(--success);">Incluido</span></div>
      <div class="t-row"><span>IVA (incluido)</span><span class="tabular">$<?= number_format($subtotal * 0.18, 2) ?></span></div>
      <div class="t-row grand"><span>Total</span><span class="tabular">$<?= number_format($subtotal, 2) ?></span></div>
    </div>
  </div>

  <?php if (!empty($order['Note'])): ?>
  <div style="margin-top: 30px; padding: 18px; background: var(--sun-soft); border-radius: var(--radius);">
    <div style="font-size:.65rem; letter-spacing:2px; text-transform:uppercase; font-weight:700; color: var(--text-muted); margin-bottom:6px;">Nota del cliente</div>
    <div style="font-style: italic;">"<?= esc($order['Note']) ?>"</div>
  </div>
  <?php endif; ?>

  <div class="inv-footer">
    <?php if (in_array($order['Status'], ['entregado','cerrado'], true)): ?>
      <div class="stamp">✓ Pagado · Entregado</div>
    <?php endif; ?>
    <p>Gracias por su pedido · Northstock W3Schools Database 2026</p>
    <p style="margin-top: 6px; font-family: var(--font-mono); font-size: .7rem;">Esta factura es generada electrónicamente y es válida sin firma manuscrita.</p>
  </div>
</div>

</body>
</html>
