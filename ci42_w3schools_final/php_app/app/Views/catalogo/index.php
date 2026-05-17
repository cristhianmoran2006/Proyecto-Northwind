<div class="catalog-hero">
  <div class="eyebrow">Tienda · Selección curada</div>
  <h1>Catálogo <em>de productos</em></h1>
  <p>Encuentra lo que buscas escribiendo en tiempo real. Combina filtros de categoría y proveedor para refinar resultados al instante.</p>
  <div class="catalog-search">
    <div class="search-input">
      <i class="fa-solid fa-magnifying-glass"></i>
      <input id="cat-q" type="text" placeholder="Buscar producto, categoría, proveedor..." autocomplete="off" data-testid="catalog-search">
    </div>
    <select id="cat-cat" data-testid="catalog-filter-category">
      <option value="0">Todas las categorías</option>
      <?php foreach ($categories as $c): ?>
        <option value="<?= (int) $c['CategoryID'] ?>"><?= esc($c['CategoryName']) ?></option>
      <?php endforeach; ?>
    </select>
    <select id="cat-sup" data-testid="catalog-filter-supplier">
      <option value="0">Todos los proveedores</option>
      <?php foreach ($suppliers as $s): ?>
        <option value="<?= (int) $s['SupplierID'] ?>"><?= esc($s['SupplierName']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div style="margin-top: 16px;"><span class="search-count" id="cat-count">Cargando...</span></div>
</div>

<div id="cat-grid" class="product-grid" data-testid="product-grid">
  <div class="empty-state"><i class="fa-solid fa-spinner fa-spin"></i><p>Cargando catálogo...</p></div>
</div>

<script>
(function() {
  const q = document.getElementById('cat-q');
  const catSel = document.getElementById('cat-cat');
  const supSel = document.getElementById('cat-sup');
  const grid = document.getElementById('cat-grid');
  const counter = document.getElementById('cat-count');
  let timer = null;

  async function load() {
    const url = `<?= base_url('catalogo/search') ?>?q=${encodeURIComponent(q.value.trim())}&cat=${catSel.value}&sup=${supSel.value}`;
    try {
      const r = await fetch(url);
      const data = await r.json();
      counter.textContent = data.count + ' producto(s) encontrados';
      if (!data.items.length) {
        grid.innerHTML = `<div class="empty-state"><i class="fa-solid fa-magnifying-glass"></i><p>Ningún producto coincide con tu búsqueda.</p></div>`;
        return;
      }
      grid.innerHTML = data.items.map((it, idx) => {
        const stock = parseInt(it.Stock||0);
        const stockClass = stock <= 0 ? 'stock-out' : (stock < 20 ? 'stock-low' : 'stock-ok');
        const stockLabel = stock <= 0 ? 'AGOTADO' : (stock < 20 ? `Solo ${stock} disponibles` : `${stock} en stock`);
        const img = it.ImageURL || it._img;
        const outClass = stock <= 0 ? 'out-of-stock' : '';
        return `
        <div class="product-card ${outClass}" data-testid="product-card-${it.ProductID}" style="animation-delay:${Math.min(idx*30,400)}ms">
          <div class="pc-img" style="background-image:url('${img}')">
            <span class="pc-cat">${it.CategoryName || '—'}</span>
            ${stock<=0?'<span class="pc-out">AGOTADO</span>':''}
          </div>
          <div class="pc-body">
            <div class="pc-title">${escapeHtml(it.ProductName)}</div>
            <div class="pc-supplier"><i class="fa-solid fa-truck-fast"></i> ${escapeHtml(it.SupplierName || '—')}</div>
            <div class="stock-line ${stockClass}"><i class="fa-solid fa-circle" style="font-size:.4rem"></i> ${stockLabel}</div>
            <div class="pc-bottom">
              <div class="pc-price"><span class="pc-curr">$</span>${parseFloat(it.Price).toFixed(2)}</div>
              ${stock <= 0
                ? '<button type="button" class="btn-cart" disabled style="opacity:.4;cursor:not-allowed;background:var(--text-muted);color:#fff;"><i class="fa-solid fa-ban"></i> Agotado</button>'
                : `<form method="post" action="<?= base_url('carrito/add') ?>/${it.ProductID}" onsubmit="return addCart(event, this, ${it.ProductID})"><button type="submit" class="btn-cart"><i class="fa-solid fa-plus"></i> Carrito</button></form>`
              }
            </div>
          </div>
        </div>`;
      }).join('');
    } catch(e) {
      grid.innerHTML = `<div class="empty-state"><i class="fa-solid fa-circle-exclamation"></i><p>Error cargando productos.</p></div>`;
    }
  }

  function escapeHtml(s) { return (s||'').replace(/[&<>"']/g, c => ({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c])); }
  function debounced() { clearTimeout(timer); timer = setTimeout(load, 200); }

  window.addCart = async function(ev, form, id) {
    ev.preventDefault();
    try {
      const r = await fetch(form.action, {method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}});
      const d = await r.json();
      if (d.ok) {
        const badge = document.querySelector('.cart-badge');
        if (badge) { badge.textContent = d.count; badge.style.animation='pop .4s'; setTimeout(()=>badge.style.animation='',500); }
        else { const cb = document.querySelector('.cart-btn'); if (cb) cb.insertAdjacentHTML('beforeend', `<span class="cart-badge">${d.count}</span>`); }
        const btn = form.querySelector('button');
        const orig = btn.innerHTML;
        btn.innerHTML = '<i class="fa-solid fa-check"></i> Agregado';
        btn.style.background = 'var(--success)'; btn.style.color = '#fff';
        setTimeout(()=>{btn.innerHTML=orig; btn.style.background=''; btn.style.color='';},1200);
      }
    } catch(e) { form.submit(); }
    return false;
  };

  q.addEventListener('input', debounced);
  catSel.addEventListener('change', load);
  supSel.addEventListener('change', load);
  load();
})();
</script>
