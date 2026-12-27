/* ============================================================================
 * Storefront Core Engine (Cart, Wishlist, Live Search, Carousels, Chat FAB)
 * ============================================================================ */

function showToast(message, type = 'info') {
  const container = document.getElementById('toast-container');
  if (!container) return;
  const toast = document.createElement('div');
  const bg = type === 'success' ? 'bg-black' : type === 'error' ? 'bg-robe-discount' : 'bg-[#222222]';
  toast.className = `animate-toast max-w-sm px-4 py-3 rounded shadow-lg flex items-center gap-2.5 text-[13px] font-medium text-white pointer-events-auto border border-white/10 ${bg}`;
  toast.innerHTML = `<span>${message}</span>`;
  container.appendChild(toast);
  setTimeout(() => {
    toast.style.opacity = '0';
    toast.style.transition = 'opacity 0.25s ease';
    setTimeout(() => toast.remove(), 260);
  }, 2800);
}

function toggleRobeChatFab() {
  const actions = document.getElementById('robe-chat-actions');
  const toggle = document.getElementById('robe-chat-toggle');
  const iconOpen = document.getElementById('robe-chat-icon-open');
  const iconClose = document.getElementById('robe-chat-icon-close');
  if (!actions || !toggle) return;

  const isHidden = actions.classList.contains('hidden');
  if (isHidden) {
    actions.classList.remove('hidden');
    actions.classList.add('flex');
    if (iconOpen) iconOpen.classList.add('hidden');
    if (iconClose) iconClose.classList.remove('hidden');
    toggle.classList.remove('bg-black', 'border-[#4d4d4d]');
    toggle.classList.add('bg-red-600', 'border-red-600');
  } else {
    actions.classList.add('hidden');
    actions.classList.remove('flex');
    if (iconOpen) iconOpen.classList.remove('hidden');
    if (iconClose) iconClose.classList.add('hidden');
    toggle.classList.add('bg-black', 'border-[#4d4d4d]');
    toggle.classList.remove('bg-red-600', 'border-red-600');
  }
}

/* ============================================
 * UNIVERSAL CART ENGINE (LocalStorage)
 * ============================================ */
const StoreCartEngine = {
  key: 'cb_cart',
  get: function () {
    try {
      const data = localStorage.getItem(this.key);
      return data ? JSON.parse(data) : [];
    } catch (e) {
      return [];
    }
  },
  save: function (items) {
    try {
      localStorage.setItem(this.key, JSON.stringify(items));
    } catch (e) {}
    this.sync();
  },
  add: function (item, openDrawer = true) {
    let items = this.get();
    const targetName = String(item.name || '').trim().toLowerCase();
    const targetId = item.id ? String(item.id) : null;
    const targetVarId = item.variation_id ? String(item.variation_id) : '';
    const targetVariant = String(item.variant || '').trim().toLowerCase();

    const idx = items.findIndex((i) => {
      const sameItem = (targetId && i.id && String(i.id) === targetId) ||
        String(i.name || '').trim().toLowerCase() === targetName;
      const sameVar = targetVarId
        ? String(i.variation_id || '') === targetVarId
        : String(i.variant || '').trim().toLowerCase() === targetVariant;
      return sameItem && sameVar;
    });

    const qtyToAdd = parseInt(item.qty, 10) || 1;
    const siteName = (window.__APP_CONFIG && window.__APP_CONFIG.siteName) || 'Real Dream';

    if (idx > -1) {
      items[idx].qty = (parseInt(items[idx].qty, 10) || 1) + qtyToAdd;
      if (item.image) items[idx].image = item.image;
      if (item.variation_id) items[idx].variation_id = item.variation_id;
      if (item.variant) items[idx].variant = item.variant;
    } else {
      items.push({
        id: item.id || null,
        name: item.name || 'Product',
        price: parseFloat(item.price) || 0,
        image: item.image || '',
        barcode: item.barcode || item.sku || '',
        variation_id: item.variation_id || null,
        size: item.size || '',
        color: item.color || '',
        variant: item.variant || '',
        url: item.url || '#',
        is_free_delivery: item.is_free_delivery ? 1 : 0,
        qty: qtyToAdd,
      });
    }

    this.save(items);
    showToast(`Added "${item.name}" to cart`, 'success');

    if (typeof window.pushToDataLayer === 'function') {
      window.pushToDataLayer('add_to_cart', {
        currency: 'BDT',
        value: (parseFloat(item.price) || 0) * qtyToAdd,
        items: [{
          item_id: String(item.id || item.barcode || item.sku || item.name),
          item_name: item.name || 'Product',
          affiliation: siteName,
          currency: 'BDT',
          price: parseFloat(item.price) || 0,
          quantity: qtyToAdd,
        }],
      });
    }

    try {
      if (!window._hasGtm && typeof fbq === 'function') {
        fbq('track', 'AddToCart', {
          content_name: item.name || 'Product',
          content_ids: item.id ? [String(item.id)] : [String(item.barcode || item.name)],
          content_type: 'product',
          value: (parseFloat(item.price) || 0) * qtyToAdd,
          currency: 'BDT',
        });
      }
    } catch (e) {}

    if (openDrawer) {
      this.openDrawer();
    }
  },
  updateQty: function (index, delta) {
    let items = this.get();
    if (items[index]) {
      const newQty = (parseInt(items[index].qty, 10) || 1) + delta;
      if (newQty <= 0) {
        this.remove(index);
      } else {
        items[index].qty = newQty;
        this.save(items);
      }
    }
  },
  setQty: function (index, qty) {
    let items = this.get();
    if (items[index]) {
      const newQty = parseInt(qty, 10) || 1;
      if (newQty <= 0) {
        this.remove(index);
      } else {
        items[index].qty = newQty;
        this.save(items);
      }
    }
  },
  remove: function (index) {
    let items = this.get();
    if (items[index]) {
      const removed = items[index];
      const siteName = (window.__APP_CONFIG && window.__APP_CONFIG.siteName) || 'Real Dream';
      if (typeof window.pushToDataLayer === 'function') {
        window.pushToDataLayer('remove_from_cart', {
          currency: 'BDT',
          value: (parseFloat(removed.price) || 0) * (parseInt(removed.qty, 10) || 1),
          items: [{
            item_id: String(removed.id || removed.barcode || removed.sku || removed.name),
            item_name: removed.name || 'Product',
            affiliation: siteName,
            currency: 'BDT',
            price: parseFloat(removed.price) || 0,
            quantity: parseInt(removed.qty, 10) || 1,
          }],
        });
      }
      items.splice(index, 1);
      this.save(items);
      showToast(`Removed "${removed.name}" from cart`, 'info');
    }
  },
  clear: function () {
    this.save([]);
    showToast('Cart cleared', 'info');
  },
  clearState: function () {
    this.sync();
  },
  getCount: function () {
    return this.get().reduce((sum, i) => sum + (parseInt(i.qty, 10) || 1), 0);
  },
  getSubtotal: function () {
    return this.get().reduce((sum, i) => sum + ((parseFloat(i.price) || 0) * (parseInt(i.qty, 10) || 1)), 0);
  },
  sync: function () {
    const count = this.getCount();
    const subtotal = this.getSubtotal();
    const formatted = 'TK ' + Math.round(subtotal).toLocaleString('en-US');

    document.querySelectorAll('#top-cart-count, #desktop-cart-badge, #mobile-cart-badge, #cart-drawer-count, #sticky-cart-count').forEach((el) => {
      if (el) el.textContent = count;
    });

    document.querySelectorAll('#cart-drawer-subtotal, #desktop-cart-total, #sticky-cart-total').forEach((el) => {
      if (el) el.textContent = formatted;
    });

    this.renderDrawer();

    const detail = { items: this.get(), count, subtotal };
    window.dispatchEvent(new CustomEvent('storecart:updated', { detail }));
    window.dispatchEvent(new CustomEvent('cameracart:updated', { detail }));
  },
  openDrawer: function () {
    const drawer = document.getElementById('cart-drawer');
    const overlay = document.getElementById('cart-drawer-overlay');
    if (drawer && overlay) {
      drawer.classList.remove('translate-x-full');
      overlay.classList.remove('hidden');
      document.body.style.overflow = 'hidden';
    }
  },
  closeDrawer: function () {
    const drawer = document.getElementById('cart-drawer');
    const overlay = document.getElementById('cart-drawer-overlay');
    if (drawer && overlay) {
      drawer.classList.add('translate-x-full');
      overlay.classList.add('hidden');
      document.body.style.overflow = '';
    }
  },
  renderDrawer: function () {
    const container = document.getElementById('cart-drawer-items');
    const footer = document.getElementById('cart-drawer-footer');
    if (!container) return;

    const items = this.get();
    const homeUrl = (window.__APP_CONFIG && window.__APP_CONFIG.homeUrl) || '/';

    if (items.length === 0) {
      if (footer) footer.classList.add('hidden');
      container.innerHTML = `
        <div class="h-full flex flex-col items-center justify-center text-center py-20 px-4">
          <div class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center mb-4 text-gray-400">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
              <line x1="3" y1="6" x2="21" y2="6"/>
              <path stroke-linecap="round" stroke-linejoin="round" d="M16 10a4 4 0 01-8 0"/>
            </svg>
          </div>
          <p class="text-[15px] font-semibold text-gray-800 mb-4">Your cart is empty</p>
          <a href="${homeUrl}" onclick="StoreCart.closeDrawer()" class="inline-block bg-black hover:bg-[#222222] text-white text-[13px] font-semibold px-6 py-2.5 rounded transition-colors">
            Go To Home
          </a>
        </div>
      `;
      return;
    }

    if (footer) footer.classList.remove('hidden');

    let html = '';
    items.forEach((item, idx) => {
      const unitPrice = parseFloat(item.price) || 0;
      const qty = parseInt(item.qty, 10) || 1;
      const lineTotal = Math.round(unitPrice * qty).toLocaleString('en-US');
      const imgHtml = item.image
        ? `<img src="${item.image}" alt="${escapeAttrStr(item.name)}" class="w-full h-full object-cover" />`
        : `<div class="w-full h-full flex items-center justify-center text-gray-300"><svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg></div>`;

      html += `
        <div class="py-3.5 flex items-start gap-3">
          <a href="${item.url || '#'}" class="w-[62px] h-[74px] bg-gray-50 border border-gray-200 rounded-[3px] overflow-hidden shrink-0 block">
            ${imgHtml}
          </a>
          <div class="flex-1 min-w-0">
            <a href="${item.url || '#'}" class="text-[14px] font-medium text-black hover:text-robe-orange line-clamp-2 leading-snug block">${escapeHtmlStr(item.name)}</a>
            ${item.variant ? `<div class="mt-1"><span class="inline-block bg-gray-100 border border-gray-200 text-[#222222] text-[11px] font-semibold px-2 py-0.5 rounded-[3px]">${escapeHtmlStr(item.variant)}</span></div>` : ''}
            ${item.barcode ? `<div class="text-[11.5px] text-robe-muted mt-0.5">ID: ${escapeHtmlStr(item.barcode)}</div>` : ''}
            <div class="flex items-center justify-between mt-2.5">
              <div class="inline-flex items-center border border-gray-300 rounded-[3px] h-7">
                <button type="button" onclick="StoreCart.updateQty(${idx}, -1)" class="w-7 h-full flex items-center justify-center text-gray-700 hover:bg-gray-100 text-sm font-semibold cursor-pointer">−</button>
                <span class="w-7 text-center text-[12px] font-semibold text-black">${qty}</span>
                <button type="button" onclick="StoreCart.updateQty(${idx}, 1)" class="w-7 h-full flex items-center justify-center text-gray-700 hover:bg-gray-100 text-sm font-semibold cursor-pointer">+</button>
              </div>
              <div class="flex items-center gap-3">
                <span class="text-[13.5px] font-bold text-black">TK ${lineTotal}</span>
                <button type="button" onclick="StoreCart.remove(${idx})" aria-label="Remove item" class="text-gray-400 hover:text-robe-discount transition-colors cursor-pointer">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <polyline points="3 6 5 6 21 6"/>
                    <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6m3 0V4a1 1 0 011-1h6a1 1 0 011 1v2"/>
                  </svg>
                </button>
              </div>
            </div>
          </div>
        </div>
      `;
    });

    container.innerHTML = html;
  },
};

window.StoreCart = StoreCartEngine;
window.CameraCart = StoreCartEngine;

/* ============================================
 * UNIVERSAL WISHLIST ENGINE (LocalStorage)
 * ============================================ */
const StoreWishlistEngine = {
  key: 'camerawishlist_v1',
  get: function () {
    try {
      const data = localStorage.getItem(this.key);
      return data ? JSON.parse(data) : [];
    } catch (e) {
      return [];
    }
  },
  save: function (items) {
    try {
      localStorage.setItem(this.key, JSON.stringify(items));
    } catch (e) {}
    this.sync();
  },
  has: function (idOrName) {
    const items = this.get();
    return items.some((i) => (i.id && String(i.id) === String(idOrName)) || (i.name && i.name.toLowerCase() === String(idOrName).toLowerCase()));
  },
  add: function (item) {
    let items = this.get();
    const exists = items.some((i) => (item.id && String(i.id) === String(item.id)) || (i.name && i.name.toLowerCase() === String(item.name || '').toLowerCase()));
    if (exists) {
      showToast(`"${item.name}" is already in your wishlist`, 'info');
      return false;
    }
    const siteName = (window.__APP_CONFIG && window.__APP_CONFIG.siteName) || 'Real Dream';
    items.unshift({
      id: item.id || null,
      name: item.name || 'Product',
      price: parseFloat(item.price) || 0,
      old_price: parseFloat(item.old_price) || 0,
      image: item.image || '',
      url: item.url || (item.slug ? `/product-details/${item.slug}` : (item.id ? `/product-details/${item.id}` : '#')),
      slug: item.slug || item.id || '',
      brand: item.brand || siteName,
      in_stock: item.in_stock !== false,
    });
    this.save(items);
    showToast(`Added "${item.name}" to wishlist`, 'success');

    if (typeof window.pushToDataLayer === 'function') {
      window.pushToDataLayer('add_to_wishlist', {
        currency: 'BDT',
        value: parseFloat(item.price) || 0,
        items: [{
          item_id: String(item.id || item.slug || item.name),
          item_name: item.name || 'Product',
          affiliation: siteName,
          currency: 'BDT',
          price: parseFloat(item.price) || 0,
          quantity: 1,
        }],
      });
    }
    return true;
  },
  remove: function (identifier) {
    let items = this.get();
    let removedName = '';
    if (typeof identifier === 'number' && identifier < items.length) {
      removedName = items[identifier]?.name || '';
      items.splice(identifier, 1);
    } else {
      const idx = items.findIndex((i) => (i.id && String(i.id) === String(identifier)) || (i.name && i.name.toLowerCase() === String(identifier).toLowerCase()));
      if (idx !== -1) {
        removedName = items[idx]?.name || '';
        items.splice(idx, 1);
      }
    }
    this.save(items);
    if (removedName) {
      showToast(`Removed "${removedName}" from wishlist`, 'info');
    }
  },
  toggle: function (item, btnElement = null) {
    const name = typeof item === 'object' ? item.name : item;
    const keyVal = (typeof item === 'object' && item.id) ? item.id : name;
    if (this.has(keyVal)) {
      this.remove(keyVal);
    } else {
      const payload = typeof item === 'object' ? item : { name: item };
      this.add(payload);
    }
    this.sync();
  },
  clear: function () {
    this.save([]);
    showToast('Wishlist cleared', 'info');
  },
  addAllToCart: function () {
    const items = this.get();
    if (items.length === 0) {
      showToast('Your wishlist is empty', 'error');
      return;
    }
    items.forEach((i) => {
      StoreCartEngine.add({
        id: i.id,
        name: i.name,
        price: i.price,
        image: i.image,
        barcode: i.sku || i.barcode || '',
        url: i.url || '#',
        qty: 1,
      }, false);
    });
    StoreCartEngine.sync();
    StoreCartEngine.openDrawer();
  },
  getCount: function () {
    return this.get().length;
  },
  sync: function () {
    const count = this.getCount();
    document.querySelectorAll('#top-wishlist-count, #desktop-wishlist-count, #mobile-wishlist-count, #mobile-wishlist-badge, #mobile-bottom-wishlist-badge, #wishlist-page-count').forEach((el) => {
      if (el) el.textContent = count;
    });

    document.querySelectorAll('.wishlist-btn[data-wishlist-id], .wishlist-btn[data-wishlist-product]').forEach((btn) => {
      const prodId = btn.getAttribute('data-wishlist-id');
      const prodName = btn.getAttribute('data-wishlist-product');
      const active = this.has(prodId || prodName);
      const svg = btn.querySelector('svg');
      if (active) {
        btn.classList.add('text-robe-discount');
        btn.classList.remove('text-gray-700');
        if (svg) svg.setAttribute('fill', 'currentColor');
      } else {
        btn.classList.remove('text-robe-discount');
        btn.classList.add('text-gray-700');
        if (svg) svg.setAttribute('fill', 'none');
      }
    });

    const detail = { items: this.get(), count };
    window.dispatchEvent(new CustomEvent('storewishlist:updated', { detail }));
    window.dispatchEvent(new CustomEvent('camerawishlist:updated', { detail }));
  },
};

window.StoreWishlist = StoreWishlistEngine;
window.CameraWishlist = StoreWishlistEngine;

function toggleCartDrawer() {
  const drawer = document.getElementById('cart-drawer');
  if (drawer && drawer.classList.contains('translate-x-full')) {
    StoreCartEngine.openDrawer();
  } else {
    StoreCartEngine.closeDrawer();
  }
}

function addToCart(title, price, image, id = null, barcode = '', url = '#') {
  StoreCartEngine.add({ id, name: title, price, image, barcode, url, qty: 1 }, true);
}

function buyNow(title, price, image, id = null, barcode = '', url = '#') {
  StoreCartEngine.add({ id, name: title, price, image, barcode, url, qty: 1 }, false);
  window.location.href = (window.__APP_CONFIG && window.__APP_CONFIG.checkoutUrl) || '/checkout';
}

function toggleWishlist(btn, itemOrName, price = 0, image = '', slug = '', id = null, brand = '') {
  let payload = {};
  if (typeof itemOrName === 'object' && itemOrName !== null) {
    payload = itemOrName;
  } else {
    payload = {
      id,
      name: itemOrName,
      price,
      image,
      slug,
      url: slug ? `/product-details/${slug}` : (id ? `/product-details/${id}` : '#'),
      brand,
    };
  }
  StoreWishlistEngine.toggle(payload, btn);
}

function escapeHtmlStr(text) {
  if (!text) return '';
  return String(text)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#039;');
}

function escapeAttrStr(text) {
  if (!text) return '';
  return String(text).replace(/"/g, '&quot;');
}

/* ============================================
 * HORIZONTAL CAROUSEL SCROLLER HELPER
 * ============================================ */
function scrollRobeTrack(trackId, direction) {
  const track = document.getElementById(trackId);
  if (!track) return;
  const step = Math.max(track.clientWidth * 0.78, 280);
  if (direction > 0) {
    if (track.scrollLeft + track.clientWidth >= track.scrollWidth - 10) {
      track.scrollTo({ left: 0, behavior: 'smooth' });
    } else {
      track.scrollBy({ left: step, behavior: 'smooth' });
    }
  } else {
    if (track.scrollLeft <= 10) {
      track.scrollTo({ left: track.scrollWidth, behavior: 'smooth' });
    } else {
      track.scrollBy({ left: -step, behavior: 'smooth' });
    }
  }
}

/* ============================================
 * LIVE INSTANT SEARCH (Desktop & Mobile)
 * ============================================ */
function initRobeLiveSearch() {
  const liveSearchUrl = (window.__APP_CONFIG && window.__APP_CONFIG.searchLiveUrl) || '/search/live';
  const desktopInput = document.getElementById('desktop-search-input');
  const desktopResults = document.getElementById('desktop-search-results');
  const mobileInput = document.getElementById('mobile-search-input');
  const mobileResults = document.getElementById('mobile-search-results');

  let debounceTimer = null;

  function renderResults(data, container) {
    if (!data || !data.results || data.results.length === 0) {
      container.innerHTML = `
        <div class="p-6 text-center text-[13px] text-gray-500">
          No matching products found for "<strong class="text-black">${escapeHtmlStr(data?.query || '')}</strong>"
        </div>
      `;
      container.classList.remove('hidden');
      return;
    }

    let html = '<div class="divide-y divide-gray-100">';
    data.results.forEach((p) => {
      const img = p.has_real_image
        ? `<img src="${p.image}" alt="${escapeAttrStr(p.name)}" class="w-12 h-12 object-contain border border-gray-100 rounded bg-gray-50 shrink-0" />`
        : `<div class="w-12 h-12 bg-gray-100 rounded flex items-center justify-center text-gray-400 shrink-0 text-[10px]">IMG</div>`;

      html += `
        <a href="${p.url}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-gray-50 transition-colors">
          ${img}
          <div class="flex-1 min-w-0">
            <p class="text-[13px] font-medium text-black truncate">${escapeHtmlStr(p.name)}</p>
            <div class="flex items-center gap-2 mt-0.5">
              <span class="text-[13px] font-bold text-[#202021]">${escapeHtmlStr(p.formatted_price)}</span>
              ${p.old_price ? `<span class="text-[12px] text-robe-old-price line-through">${escapeHtmlStr(p.old_price)}</span>` : ''}
            </div>
          </div>
        </a>
      `;
    });

    html += `
      <div class="p-2.5 bg-gray-50">
        <a href="${data.view_all_url}" class="block w-full text-center bg-black hover:bg-[#222] text-white text-[12px] font-semibold py-2 rounded transition-colors">
          View All ${data.total} Results
        </a>
      </div>
    </div>`;

    container.innerHTML = html;
    container.classList.remove('hidden');
  }

  function fetchSuggestions(query, container) {
    if (!query || query.trim().length === 0) {
      container.innerHTML = '';
      container.classList.add('hidden');
      return;
    }
    fetch(`${liveSearchUrl}?q=${encodeURIComponent(query.trim())}`)
      .then((res) => res.json())
      .then((data) => renderResults(data, container))
      .catch(() => {});
  }

  if (desktopInput && desktopResults) {
    desktopInput.addEventListener('input', function () {
      const val = this.value;
      clearTimeout(debounceTimer);
      debounceTimer = setTimeout(() => fetchSuggestions(val, desktopResults), 200);
    });
    document.addEventListener('click', function (e) {
      if (!e.target.closest('#desktop-search-container')) {
        desktopResults.classList.add('hidden');
      }
    });
  }

  if (mobileInput && mobileResults) {
    mobileInput.addEventListener('input', function () {
      const val = this.value;
      clearTimeout(debounceTimer);
      debounceTimer = setTimeout(() => fetchSuggestions(val, mobileResults), 200);
    });
    document.addEventListener('click', function (e) {
      if (!e.target.closest('#mobile-search-container')) {
        mobileResults.classList.add('hidden');
      }
    });
  }
}

document.addEventListener('DOMContentLoaded', function () {
  StoreCartEngine.sync();
  StoreWishlistEngine.sync();
  initRobeLiveSearch();
});
