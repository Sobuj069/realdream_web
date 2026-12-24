@extends('frontend.layouts.master')

@section('title', 'Wishlist - ' . ($siteName ?? 'Real Dream'))

@section('content')
<div class="max-w-robe mx-auto px-4 lg:px-5 pt-6 pb-16 w-full">

  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-gray-200 mb-7">
    <div>
      <h1 class="text-[22px] font-semibold text-black">My Wishlist (<span id="wishlist-page-count">0</span>)</h1>
      <p class="text-[13px] text-gray-500 mt-0.5">Products saved for later</p>
    </div>

    <div class="flex items-center gap-2.5">
      <button type="button" onclick="StoreWishlist.addAllToCart()" class="bg-black hover:bg-[#222] text-white text-[13px] font-medium px-5 py-2.5 rounded-[3px] transition-colors cursor-pointer">
        Add All To Cart
      </button>
      <button type="button" onclick="StoreWishlist.clear()" class="border border-gray-300 hover:border-black text-black text-[13px] font-medium px-4 py-2.5 rounded-[3px] transition-colors cursor-pointer">
        Clear All
      </button>
    </div>
  </div>

  <div id="wishlist-grid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4"></div>

</div>
@endsection

@push('scripts')
<script>
  function renderWishlistPage() {
    const grid = document.getElementById('wishlist-grid');
    if (!grid) return;

    const items = StoreWishlist.get();
    const countEl = document.getElementById('wishlist-page-count');
    if (countEl) countEl.textContent = items.length;

    if (items.length === 0) {
      grid.className = 'w-full block';
      grid.innerHTML = `
        <div class="border border-gray-200 rounded-[4px] py-16 px-4 text-center max-w-lg mx-auto">
          <p class="text-[16px] font-semibold text-black mb-1">Your wishlist is empty</p>
          <p class="text-[13px] text-gray-500 mb-5">Save items you love to view or purchase them anytime.</p>
          <a href="{{ url('/') }}" class="inline-block bg-black hover:bg-[#222] text-white text-[13px] font-semibold px-6 py-2.5 rounded-[3px] transition-colors">
            Explore Products
          </a>
        </div>
      `;
      return;
    }

    grid.className = 'grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3.5 sm:gap-4';
    let html = '';

    items.forEach((item, idx) => {
      const priceNum = Math.round(parseFloat(item.price) || 0).toLocaleString('en-US');
      const oldPriceNum = parseFloat(item.old_price) || 0;
      const productUrl = item.url || (item.slug ? `/product-details/${item.slug}` : '#');
      const imgHtml = item.image
        ? `<img src="${escapeAttrStr(item.image)}" alt="${escapeAttrStr(item.name)}" class="w-full h-full object-contain p-2 bg-white"/>`
        : `<div class="w-full h-full flex items-center justify-center text-gray-300 text-xs">No Image</div>`;

      html += `
        <article class="robe-product-card flex flex-col justify-between bg-white">
          <div class="relative aspect-square bg-[#fafafa] overflow-hidden">
            <a href="${productUrl}" class="block w-full h-full">${imgHtml}</a>
            <button type="button" onclick="StoreWishlist.remove(${idx})" aria-label="Remove from wishlist" class="absolute top-2.5 right-2.5 w-8 h-8 rounded-full bg-white/90 border border-gray-200 flex items-center justify-center text-gray-500 hover:text-robe-discount cursor-pointer">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
          </div>
          <div class="p-3 border-t border-gray-100 space-y-2.5">
            <h3 class="text-[13.5px] font-medium text-black line-clamp-2 leading-snug">
              <a href="${productUrl}" class="hover:text-robe-orange">${escapeHtmlStr(item.name)}</a>
            </h3>
            <div class="flex items-center gap-2">
              <span class="text-[14.5px] font-bold text-black">TK ${priceNum}</span>
              ${oldPriceNum > parseFloat(item.price || 0) ? `<span class="text-[13px] text-robe-old-price line-through">TK ${Math.round(oldPriceNum).toLocaleString('en-US')}</span>` : ''}
            </div>
            <button type="button" onclick="addWishlistItemToCart(${idx})" class="w-full bg-black hover:bg-[#222] text-white text-[12.5px] font-medium py-2 rounded-[3px] transition-colors cursor-pointer">
              Add To Cart
            </button>
          </div>
        </article>
      `;
    });

    grid.innerHTML = html;
  }

  function addWishlistItemToCart(idx) {
    const items = StoreWishlist.get();
    if (items[idx]) {
      StoreCart.add({
        id: items[idx].id,
        name: items[idx].name,
        price: items[idx].price,
        image: items[idx].image,
        url: items[idx].url || '#',
        qty: 1
      }, true);
    }
  }

  window.addEventListener('storewishlist:updated', renderWishlistPage);
  document.addEventListener('DOMContentLoaded', renderWishlistPage);
</script>
@endpush
