<div class="card">
  <h3 style="margin-bottom: 18px;"><i class="fa-solid fa-shield-halved" style="color: var(--coral);"></i> Bitácora completa de pedidos <span class="h-pill"><?= count($logs) ?> eventos</span></h3>
  <p style="color: var(--text-muted); font-size: .88rem; margin-bottom: 18px;">Registro de cada cambio de estado en pedidos, con timestamp, usuario y nota opcional.</p>

  <div class="table-wrap" style="border:none; box-shadow:none;">
    <table>
      <thead><tr><th>Fecha</th><th>Pedido</th><th>Cliente</th><th>Transición</th><th>Usuario</th><th>Nota</th></tr></thead>
      <tbody>
      <?php foreach ($logs as $l): ?>
      <tr>
        <td style="font-family:var(--font-mono); font-size:.78rem; color:var(--text-muted);"><?= esc($l['created_at']) ?></td>
        <td><strong class="tabular">#<?= (int) $l['OrderID'] ?></strong><div style="font-size:.72rem; color:var(--text-muted); font-family: var(--font-mono);">$<?= number_format($l['Total'] ?? 0, 0) ?></div></td>
        <td><?= esc($l['CustomerName'] ?? '—') ?></td>
        <td>
          <?php if ($l['status_from']): ?>
            <span class="status-pill status-<?= esc($l['status_from']) ?>"><?= ucfirst($l['status_from']) ?></span>
            <i class="fa-solid fa-arrow-right" style="margin:0 6px; color: var(--text-muted);"></i>
          <?php endif; ?>
          <span class="status-pill status-<?= esc($l['status_to']) ?>"><?= ucfirst($l['status_to']) ?></span>
        </td>
        <td><span class="dot dot-info"><?= esc($l['username'] ?? '—') ?></span></td>
        <td style="font-style: italic; color: var(--text-muted); font-size:.85rem;"><?= esc($l['note'] ?: '—') ?></td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($logs)): ?><tr><td colspan="6" class="empty">Sin eventos registrados.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
