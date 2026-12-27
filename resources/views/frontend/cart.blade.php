@extends('frontend.layouts.master')

@section('title', 'Shopping Cart - ' . ($siteName ?? 'Real Dream'))

@section('content')
<div class="max-w-robe mx-auto px-4 lg:px-5 pt-6 pb-16 w-full">

  <div class="flex items-center justify-between mb-6 pb-3 border-b border-gray-200">
    <h1 class="text-[22px] font-semibold text-black">Shopping Cart</h1>
    <a href="{{ url('/') }}" class="text-[13px] font-medium text-gray-600 hover:text-robe-orange transition-colors">
      ← Continue Shopping
    </a>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

    <!-- Left: Items Table (8 Cols) -->
    <div class="lg:col-span-8 bg-white border border-gray-200 rounded-[4px] p-5">
      <div class="hidden md:grid grid-cols-12 gap-4 pb-3 border-b border-gray-200 text-[12px] font-semibold text-gray-500 uppercase">
        <div class="col-span-6">Product</div>
        <div class="col-span-2 text-center">Price</div>
        <div class="col-span-2 text-center">Quantity</div>
        <div class="col-span-2 text-right">Total</div>
      </div>

      <div id="cart-table-body" class="divide-y divide-gray-100"></div>

      <div class="pt-5 mt-3 border-t border-gray-200 flex flex-col sm:flex-row items-center justify-between gap-3">
        <div class="flex items-center gap-2 w-full sm:w-auto">
          <input id="coupon-input" type="text" placeholder="Voucher code..." class="border border-gray-300 rounded-[3px] px-3.5 py-2 text-[13px] focus:outline-none focus:border-black w-full sm:w-52"/>
          <button type="button" onclick="applyCoupon()" class="bg-black hover:bg-[#222] text-white text-[13px] font-medium px-5 py-2 rounded-[3px] transition-colors cursor-pointer shrink-0">
            Apply
          </button>
        </div>

        <button type="button" onclick="StoreCart.clear()" class="text-[12.5px] font-medium text-gray-500 hover:text-robe-discount transition-colors cursor-pointer">
          Clear Cart
        </button>
      </div>
    </div>

    <!-- Right: Order Summary (4 Cols) -->
    <div class="lg:col-span-4 bg-white border border-gray-200 rounded-[4px] p-5 space-y-4">
      <h2 class="text-[16px] font-semibold text-black pb-3 border-b border-gray-200">Order Summary</h2>

      <div class="space-y-3 text-[13.5px]">
        <div class="flex items-center justify-between text-gray-600">
          <span>Sub Total (<span id="cart-summary-item-count">0 Items</span>)</span>
          <span id="cart-summary-subtotal" class="font-semibold text-black">TK 0</span>
        </div>

        <div class="flex items-center justify-between text-gray-600">
          <span>Shipping Charge</span>
          <span id="cart-summary-delivery" class="text-gray-800 font-medium">Calculated at Checkout</span>
        </div>

        <div id="discount-row" class="hidden flex items-center justify-between text-emerald-600 font-semibold">
          <span>Voucher Discount</span>
          <span id="discount-val">- TK 0</span>
        </div>

        <div class="pt-3 border-t border-gray-200 flex items-center justify-between">
          <span class="text-[15px] font-semibold text-black">Payable Amount</span>
          <span id="cart-grand-total" class="text-[20px] font-bold text-black">TK 0</span>
        </div>
      </div>

      <a id="checkout-btn" href="{{ route('frontend.checkout') }}" class="block w-full bg-black hover:bg-[#222] text-white text-[14px] font-semibold py-3 rounded-[3px] text-center transition-colors">
        Proceed to Checkout
      </a>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  let appliedDiscount = 0;

  function renderCartPage() {
    const tableBody = document.getElementById('cart-table-body');
    const items = StoreCart.get();
    const count = StoreCart.getCount();
    const subtotal = StoreCart.getSubtotal();

    const countEl = document.getElementById('cart-summary-item-count');
    if (countEl) countEl.textContent = `${count} Item${count !== 1 ? 's' : ''}`;

    const subtotalEl = document.getElementById('cart-summary-subtotal');
    if (subtotalEl) subtotalEl.textContent = `TK ${Math.round(subtotal).toLocaleString('en-US')}`;

    const grandTotal = Math.max(0, subtotal - appliedDiscount);
    const grandTotalEl = document.getElementById('cart-grand-total');
    if (grandTotalEl) grandTotalEl.textContent = `TK ${Math.round(grandTotal).toLocaleString('en-US')}`;

    const deliveryEl = document.getElementById('cart-summary-delivery');
    if (deliveryEl) {
      const isAllFree = items.length > 0 && items.every(i => i.is_free_delivery === 1 || i.is_free_delivery === true || i.is_free_delivery === '1');
      deliveryEl.innerHTML = isAllFree ? '<span class="text-emerald-600 font-semibold">TK 0 (Free Delivery)</span>' : 'Calculated at Checkout';
    }

    const checkoutBtn = document.getElementById('checkout-btn');
    if (!items || items.length === 0) {
      if (checkoutBtn) checkoutBtn.classList.add('opacity-50', 'pointer-events-none');
      tableBody.innerHTML = `
        <div class="py-16 text-center">
          <p class="text-[15px] font-semibold text-black mb-1">Your cart is empty</p>
          <p class="text-[13px] text-gray-500 mb-5">Browse our collection and add your favorite items.</p>
          <a href="{{ url('/') }}" class="inline-block bg-black hover:bg-[#222] text-white text-[13px] font-semibold px-6 py-2.5 rounded-[3px] transition-colors">
            Go To Home
          </a>
        </div>
      `;
      return;
    }

    if (checkoutBtn) checkoutBtn.classList.remove('opacity-50', 'pointer-events-none');

    let html = '';
    items.forEach((item, idx) => {
      const unitPrice = parseFloat(item.price) || 0;
      const qty = parseInt(item.qty, 10) || 1;
      const lineTotal = Math.round(unitPrice * qty).toLocaleString('en-US');

      const imgHtml = item.image
        ? `<img src="${item.image}" alt="${escapeAttrStr(item.name)}" class="w-full h-full object-contain p-1" />`
        : `<span class="text-[10px] text-gray-400">IMG</span>`;

      html += `
        <div class="py-4 flex flex-col md:grid md:grid-cols-12 gap-4 items-center">
          <div class="col-span-6 flex items-center gap-3.5 w-full">
            <a href="${item.url || '#'}" class="w-16 h-20 bg-[#fafafa] border border-gray-200 rounded-[3px] flex items-center justify-center shrink-0 overflow-hidden">
              ${imgHtml}
            </a>
            <div class="min-w-0 flex-1">
              <a href="${item.url || '#'}" class="text-[14px] font-medium text-black hover:text-robe-orange line-clamp-2">${escapeHtmlStr(item.name)}</a>
              ${item.variant ? `<div class="mt-1"><span class="inline-block bg-gray-100 border border-gray-200 text-[#222222] text-[11px] font-semibold px-2 py-0.5 rounded-[3px]">${escapeHtmlStr(item.variant)}</span></div>` : ''}
              ${item.barcode ? `<span class="text-[11.5px] text-gray-500 block mt-0.5">ID: ${escapeHtmlStr(item.barcode)}</span>` : ''}
              <button type="button" onclick="StoreCart.remove(${idx})" class="text-[12px] text-robe-discount hover:underline mt-1 cursor-pointer">Remove</button>
            </div>
          </div>

          <div class="col-span-2 text-center text-[13.5px] font-semibold text-black">
            TK ${Math.round(unitPrice).toLocaleString('en-US')}
          </div>

          <div class="col-span-2 flex justify-center">
            <div class="inline-flex items-center border border-gray-300 rounded-[3px] h-8">
              <button type="button" onclick="StoreCart.updateQty(${idx}, -1)" class="w-7 h-full flex items-center justify-center text-gray-700 hover:bg-gray-100 cursor-pointer">−</button>
              <span class="w-8 text-center text-[13px] font-semibold text-black">${qty}</span>
              <button type="button" onclick="StoreCart.updateQty(${idx}, 1)" class="w-7 h-full flex items-center justify-center text-gray-700 hover:bg-gray-100 cursor-pointer">+</button>
            </div>
          </div>

          <div class="col-span-2 text-right text-[14px] font-bold text-black">
            TK ${lineTotal}
          </div>
        </div>
      `;
    });

    tableBody.innerHTML = html;
  }

  function applyCoupon() {
    const code = (document.getElementById('coupon-input')?.value || '').trim().toUpperCase();
    if (!code) {
      showToast('Please enter a voucher code', 'error');
      return;
    }
    const subtotal = StoreCart.getSubtotal();
    fetch(@json(route('frontend.coupon.apply')), {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
      },
      body: JSON.stringify({ code: code, subtotal: subtotal })
    })
    .then(async (res) => {
      const data = await res.json();
      if (!res.ok || !data.success) throw new Error(data.message || 'Invalid voucher code');
      appliedDiscount = parseFloat(data.discount) || 0;
      sessionStorage.setItem('rd_applied_coupon', data.code);
      const row = document.getElementById('discount-row');
      const val = document.getElementById('discount-val');
      if (row) row.classList.remove('hidden');
      if (val) val.textContent = `- TK ${Math.round(appliedDiscount).toLocaleString('en-US')}`;
      renderCartPage();
      showToast(data.message, 'success');
    })
    .catch((err) => {
      appliedDiscount = 0;
      sessionStorage.removeItem('rd_applied_coupon');
      const row = document.getElementById('discount-row');
      if (row) row.classList.add('hidden');
      renderCartPage();
      showToast(err.message || 'Invalid or expired voucher code', 'error');
    });
  }

  window.addEventListener('storecart:updated', renderCartPage);
  document.addEventListener('DOMContentLoaded', renderCartPage);
</script>
@endpush
