<div class="card">
  <h3 style="margin-bottom: 12px;"><i class="fa-solid fa-shield-halved" style="color: var(--coral);"></i> Log de acciones administrativas <span class="h-pill"><?= count($rows) ?> registros</span></h3>
  <p style="color: var(--text-muted); font-size:.88rem; margin-bottom: 18px;">Cada cambio realizado por un administrador queda registrado con la razón obligatoria, los campos modificados y el usuario responsable.</p>

  <table>
    <thead><tr><th>Fecha</th><th>Entidad</th><th>Acción</th><th>Razón</th><th>Cambios</th><th>Usuario</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
    <tr>
      <td style="font-family:var(--font-mono); font-size:.78rem; color:var(--text-muted);"><?= esc($r['created_at']) ?></td>
      <td><strong><?= esc(ucfirst($r['entity_type'])) ?> #<?= (int)$r['entity_id'] ?></strong></td>
      <td>
        <?php $ac = $r['action']; ?>
        <span class="badge <?= $ac==='delete'?'badge-danger':($ac==='create'?'badge-success':'badge-warning') ?>"><?= strtoupper($ac) ?></span>
      </td>
      <td style="max-width: 280px; font-size:.85rem;"><?= esc($r['reason']) ?></td>
      <td style="max-width: 360px;">
        <?php if (!empty($r['changes'])): $ch = json_decode($r['changes'], true); ?>
          <details style="font-size:.78rem; font-family: var(--font-mono);">
            <summary style="cursor:pointer; color: var(--ocean); font-weight: 600;">Ver <?= count((array)$ch) ?> cambio(s)</summary>
            <div style="margin-top:8px;">
              <?php foreach ((array)$ch as $field => $c): ?>
                <div style="padding: 4px 0;"><strong><?= esc($field) ?>:</strong> <span style="color: var(--danger); text-decoration: line-through;"><?= esc($c['from'] ?? '∅') ?></span> → <span style="color: var(--success);"><?= esc($c['to']) ?></span></div>
              <?php endforeach; ?>
            </div>
          </details>
        <?php else: ?>—<?php endif; ?>
      </td>
      <td><span class="dot dot-info"><?= esc($r['username']) ?></span></td>
    </tr>
    <?php endforeach; if (empty($rows)): ?><tr><td colspan="6" class="empty">Sin acciones registradas.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
