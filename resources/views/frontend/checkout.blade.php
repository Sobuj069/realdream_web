@extends('frontend.layouts.master')

@section('title', 'Checkout - ' . ($siteName ?? 'Real Dream'))

@section('content')
<div class="max-w-robe mx-auto px-4 lg:px-5 pt-8 pb-16 w-full">

  <!-- Exact Robe Centered Bengali Checkout Heading -->
  <h1 class="text-center text-[22px] sm:text-[26px] font-medium text-[#111111] mb-8">
    নিচের তথ্যগুলো দিন
  </h1>

  @if(session('error'))
    <div class="max-w-4xl mx-auto mb-6 p-4 bg-amber-50 border border-amber-200 text-amber-900 text-[13px] font-medium rounded flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
      <span>{{ session('error') }}</span>
      @if(session('whatsapp_url'))
        <a href="{{ session('whatsapp_url') }}" target="_blank" class="px-4 py-2 bg-robe-whatsapp text-white font-semibold rounded text-xs shrink-0">
          Chat on WhatsApp
        </a>
      @endif
    </div>
  @endif

  @if($errors->any())
    <div class="max-w-4xl mx-auto mb-6 p-4 bg-red-50 border border-red-200 text-red-900 text-[13px] rounded">
      <p class="font-semibold mb-1">অর্ডার সাবমিট করতে নিচের তথ্যগুলো সঠিকভাবে পূরণ করুন:</p>
      <ul class="list-disc pl-5 space-y-0.5">
        @foreach($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('frontend.process-checkout') }}" method="POST" id="checkout-form" data-fbq-ignore="true">
    @csrf

    @php
      $insideCharge = (float) ($deliveryInsideDhaka ?? 100);
      $outsideCharge = (float) ($deliveryOutsideDhaka ?? 150);
      $authCustomer = auth('customer')->user();
    @endphp
    <input type="hidden" name="cart_items" id="cart-items-input" value="[]"/>
    <input type="hidden" name="shipping_cost" id="shipping-cost-input" value="{{ $insideCharge }}"/>
    <input type="hidden" name="discount" id="discount-input" value="0"/>
    <input type="hidden" name="coupon_code" id="coupon-code-input" value=""/>
    <input type="hidden" name="order_no" id="order-no-input" value="{{ $orderNo ?? ('RD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4))) }}"/>
    <input type="hidden" name="city" id="city-input" value="{{ old('city', 'Dhaka') }}"/>
    <input type="hidden" name="division" id="division-input" value="{{ old('division', 'Dhaka Division') }}"/>
    <input type="hidden" name="email" value="{{ old('email', $authCustomer->email ?? '') }}"/>
    <input type="hidden" name="order_notes" value=""/>
    <input type="hidden" name="delivery_method" id="delivery-method-input" value="Express Home Delivery (Inside Dhaka)"/>
    <input type="hidden" name="payment_method" value="Cash On Delivery"/>

    <!-- Exact Robe 2-Column Checkout Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

      <!-- LEFT COLUMN (6 Cols): Shipping Form Card -->
      <div class="lg:col-span-6 bg-white border border-gray-200 rounded-[6px] p-6 space-y-5">

        <!-- Full Name -->
        <div>
          <label for="customer_name" class="block text-[13.5px] font-medium text-[#222222] mb-1.5">
            সম্পূর্ণ নাম <span class="text-red-500">*</span>
          </label>
          <div class="relative">
            <input
              type="text"
              id="customer_name"
              name="customer_name"
              required
              value="{{ old('customer_name', $authCustomer->name ?? '') }}"
              placeholder="আপনার নাম লিখুন..."
              class="w-full bg-robe-input border border-gray-200 rounded-[4px] pl-3.5 pr-10 py-2.5 text-[13.5px] text-black placeholder:text-gray-400 focus:outline-none focus:border-black"
            />
            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 pointer-events-none">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </span>
          </div>
        </div>

        <!-- Mobile Number -->
        <div>
          <div class="flex items-center justify-between mb-1.5">
            <label for="checkout-phone-input" class="block text-[13.5px] font-medium text-[#222222]">
              মোবাইল নাম্বার <span class="text-red-500">*</span>
            </label>
            <span id="phone-digit-counter" class="text-[11px] font-semibold text-gray-400">0/11 Digits</span>
          </div>
          <div class="relative">
            <input
              type="tel"
              id="checkout-phone-input"
              name="phone"
              required
              inputmode="numeric"
              maxlength="14"
              autocomplete="tel"
              value="{{ old('phone', $authCustomer->phone ?? '') }}"
              placeholder="01xxxxxxxxx"
              class="w-full bg-robe-input border {{ $errors->has('phone') ? 'border-red-500' : 'border-gray-200' }} rounded-[4px] pl-3.5 pr-10 py-2.5 text-[13.5px] text-black placeholder:text-gray-400 focus:outline-none focus:border-black"
            />
            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 pointer-events-none">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/></svg>
            </span>
          </div>
          <p id="phone-validation-msg" class="text-[11.5px] mt-1 {{ $errors->has('phone') ? 'text-red-600 font-semibold' : 'text-gray-500' }}">
            @error('phone') {{ $message }} @else সঠিক ১১ ডিজিটের মোবাইল নাম্বার দিন (যেমন: 017XXXXXXXX) @enderror
          </p>
        </div>

        <!-- Delivery Area Radios (Exact Robe Orange Radio Accent) -->
        <div>
          <label class="block text-[13.5px] font-medium text-[#222222] mb-2">
            ডেলিভারি এলাকা <span class="text-red-500">*</span>
          </label>
          <div class="space-y-2.5">
            <label id="zone-card-inside" onclick="setDeliveryZone('inside_dhaka')" class="flex items-center justify-between px-3.5 py-2.5 border border-robe-orange bg-orange-50/40 rounded-[4px] cursor-pointer transition-colors">
              <span class="flex items-center gap-2.5 text-[13px] font-medium text-black">
                <input type="radio" name="delivery_zone" value="inside_dhaka" checked class="accent-robe-orange w-4 h-4"/>
                <span>ঢাকার ভিতরে ডেলিভারি চার্জ {{ number_format($insideCharge, 0) }} টাকা</span>
              </span>
              <span class="text-[12.5px] font-bold text-black">TK {{ number_format($insideCharge, 0) }}</span>
            </label>

            <label id="zone-card-outside" onclick="setDeliveryZone('outside_dhaka')" class="flex items-center justify-between px-3.5 py-2.5 border border-gray-200 hover:border-gray-400 rounded-[4px] cursor-pointer transition-colors">
              <span class="flex items-center gap-2.5 text-[13px] font-medium text-black">
                <input type="radio" name="delivery_zone" value="outside_dhaka" class="accent-robe-orange w-4 h-4"/>
                <span>ঢাকার বাইরে ডেলিভারি চার্জ {{ number_format($outsideCharge, 0) }} টাকা</span>
              </span>
              <span class="text-[12.5px] font-bold text-black">TK {{ number_format($outsideCharge, 0) }}</span>
            </label>
          </div>
        </div>

        <!-- Full Address -->
        <div>
          <label for="address-input" class="block text-[13.5px] font-medium text-[#222222] mb-1.5">
            ঠিকানা লিখুন <span class="text-red-500">*</span>
          </label>
          <div class="relative">
            <textarea
              name="delivery_address"
              id="address-input"
              rows="3"
              required
              placeholder="বাড়ি/গ্রাম, থানা, জেলা লিখুন"
              class="w-full bg-white border border-gray-200 rounded-[4px] pl-3.5 pr-10 py-2.5 text-[13.5px] text-black placeholder:text-gray-400 focus:outline-none focus:border-black"
            >{{ old('delivery_address', $authCustomer->address ?? '') }}</textarea>
            <span class="absolute right-3 top-3 text-gray-500 pointer-events-none">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
            </span>
          </div>
        </div>

        <!-- Full-Width #FF4D03 Orange Confirm Order Button (Exact Robe CTA) -->
        <button
          type="submit"
          id="submit-order-btn"
          data-no-pixel="true"
          data-prevent-automatic-events="true"
          data-fbq-ignore="true"
          class="w-full bg-robe-orange hover:bg-robe-orange-hover text-white font-semibold text-[15px] py-3.5 rounded-[4px] transition-colors cursor-pointer"
        >
          অর্ডার কনফার্ম করুন
        </button>
      </div>

      <!-- RIGHT COLUMN (6 Cols): Voucher & Order Table Card -->
      <div class="lg:col-span-6 bg-white border border-gray-200 rounded-[6px] p-6 space-y-5">

        <!-- Apply Voucher Here -->
        <div>
          <label for="checkout-voucher-input" class="block text-[14px] font-semibold text-black mb-2">
            Apply Voucher Here
          </label>
          <div class="flex items-center gap-2.5">
            <input
              id="checkout-voucher-input"
              type="text"
              placeholder="Voucher here..."
              class="flex-1 border border-gray-200 rounded-[4px] px-3.5 py-2.5 text-[13.5px] focus:outline-none focus:border-black"
            />
            <button type="button" onclick="applyCheckoutVoucher()" class="bg-black hover:bg-[#222] text-white text-[13.5px] font-medium px-6 py-2.5 rounded-[4px] transition-colors cursor-pointer">
              Apply
            </button>
          </div>
        </div>

        <!-- Items Table -->
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="border-b border-gray-200 text-[12.5px] font-semibold text-black">
                <th class="pb-2.5 pr-2">Product</th>
                <th class="pb-2.5 px-2 text-center">Quantity</th>
                <th class="pb-2.5 px-2 text-right">Price</th>
                <th class="pb-2.5 px-2 text-right">Total Price</th>
                <th class="pb-2.5 pl-2 text-center">Action</th>
              </tr>
            </thead>
            <tbody id="checkout-items-list" class="divide-y divide-gray-100 text-[13px]">
              <!-- Rendered dynamically -->
            </tbody>
          </table>
        </div>

        <!-- Totals Rows (Exact Robe Checkout Summary) -->
        <div class="divide-y divide-gray-100 border-t border-gray-200 text-[14px]">
          <div class="py-3 flex items-center justify-between">
            <span class="text-gray-800">Sub Total</span>
            <span id="checkout-subtotal" class="font-semibold text-black">TK 0</span>
          </div>
          <div class="py-3 flex items-center justify-between">
            <span class="text-gray-800">Shipping Charge</span>
            <span id="checkout-shipping" class="font-semibold text-black">TK {{ number_format($insideCharge, 0) }}</span>
          </div>
          <div id="checkout-discount-row" class="py-3 hidden flex items-center justify-between text-emerald-600 font-semibold">
            <span>Voucher Discount (<span id="checkout-discount-code"></span>)</span>
            <span id="checkout-discount-val">- TK 0</span>
          </div>
          <div class="py-3 flex items-center justify-between">
            <span class="font-semibold text-black">Payable Amount</span>
            <span id="checkout-total" class="text-[16px] font-bold text-black">TK {{ number_format($insideCharge, 0) }}</span>
          </div>
        </div>

      </div>
    </div>
  </form>
</div>
@endsection

@push('scripts')
<script>
  const INSIDE_DHAKA_CHARGE = @json($insideCharge);
  const OUTSIDE_DHAKA_CHARGE = @json($outsideCharge);
  let currentShippingCost = INSIDE_DHAKA_CHARGE;
  let currentZone = 'inside_dhaka';
  let currentDiscount = 0;
  let currentCouponCode = '';

  function checkIsCartFreeDelivery() {
    const items = StoreCart.get();
    if (!items || items.length === 0) return false;
    return items.every((item) => item.is_free_delivery === 1 || item.is_free_delivery === true || item.is_free_delivery === '1');
  }

  function setDeliveryZone(zone) {
    currentZone = zone;
    const cardInside = document.getElementById('zone-card-inside');
    const cardOutside = document.getElementById('zone-card-outside');
    const radioInside = document.querySelector('input[name="delivery_zone"][value="inside_dhaka"]');
    const radioOutside = document.querySelector('input[name="delivery_zone"][value="outside_dhaka"]');
    const deliveryMethodInput = document.getElementById('delivery-method-input');
    const cityInput = document.getElementById('city-input');
    const divisionInput = document.getElementById('division-input');
    const isFree = checkIsCartFreeDelivery();

    if (zone === 'outside_dhaka') {
      currentShippingCost = isFree ? 0 : OUTSIDE_DHAKA_CHARGE;
      if (radioOutside) radioOutside.checked = true;
      if (radioInside) radioInside.checked = false;
      if (cardOutside) cardOutside.className = 'flex items-center justify-between px-3.5 py-2.5 border border-robe-orange bg-orange-50/40 rounded-[4px] cursor-pointer transition-colors';
      if (cardInside) cardInside.className = 'flex items-center justify-between px-3.5 py-2.5 border border-gray-200 hover:border-gray-400 rounded-[4px] cursor-pointer transition-colors';
      if (deliveryMethodInput) deliveryMethodInput.value = isFree ? 'Free Delivery (ফ্রি ডেলিভারি)' : 'Courier Delivery (Outside Dhaka)';
      if (cityInput) cityInput.value = 'Outside Dhaka';
      if (divisionInput) divisionInput.value = 'Outside Dhaka';
    } else {
      currentShippingCost = isFree ? 0 : INSIDE_DHAKA_CHARGE;
      if (radioInside) radioInside.checked = true;
      if (radioOutside) radioOutside.checked = false;
      if (cardInside) cardInside.className = 'flex items-center justify-between px-3.5 py-2.5 border border-robe-orange bg-orange-50/40 rounded-[4px] cursor-pointer transition-colors';
      if (cardOutside) cardOutside.className = 'flex items-center justify-between px-3.5 py-2.5 border border-gray-200 hover:border-gray-400 rounded-[4px] cursor-pointer transition-colors';
      if (deliveryMethodInput) deliveryMethodInput.value = isFree ? 'Free Delivery (ফ্রি ডেলিভারি)' : 'Express Home Delivery (Inside Dhaka)';
      if (cityInput) cityInput.value = 'Dhaka';
      if (divisionInput) divisionInput.value = 'Dhaka Division';
    }

    renderCheckoutSummary();
  }

  function autoDetectDeliveryZoneFromAddress() {
    const addressInput = document.getElementById('address-input');
    if (!addressInput) return;
    const text = addressInput.value.toLowerCase().trim();
    if (text.length < 3) return;
    const outsideKeywords = ['chittagong', 'chattogram', 'sylhet', 'rajshahi', 'khulna', 'barishal', 'rangpur', 'mymensingh', 'cumilla', 'comilla', 'bogura', 'jessore', 'cox', 'noakhali', 'feni', 'dinajpur', 'tangail', 'চট্টগ্রাম', 'সিলেট', 'রাজশাহী', 'খুলনা', 'বরিশাল', 'রংপুর', 'কুমিল্লা'];
    const isDhaka = text.includes('dhaka') || text.includes('ঢাকা') || text.includes('uttara') || text.includes('mirpur') || text.includes('gulshan') || text.includes('dhanmondi');
    if (outsideKeywords.some((k) => text.includes(k)) && !isDhaka && currentZone !== 'outside_dhaka') {
      setDeliveryZone('outside_dhaka');
    }
  }

  function renderCheckoutSummary() {
    const items = StoreCart.get();
    const subtotal = StoreCart.getSubtotal();
    const listEl = document.getElementById('checkout-items-list');
    const subtotalEl = document.getElementById('checkout-subtotal');
    const shipEl = document.getElementById('checkout-shipping');
    const totalEl = document.getElementById('checkout-total');
    const cartInput = document.getElementById('cart-items-input');
    const shippingInput = document.getElementById('shipping-cost-input');
    const submitBtn = document.getElementById('submit-order-btn');

    const isFree = checkIsCartFreeDelivery();
    if (isFree) {
      currentShippingCost = 0;
    } else if (items.length > 0 && currentShippingCost === 0) {
      currentShippingCost = currentZone === 'outside_dhaka' ? OUTSIDE_DHAKA_CHARGE : INSIDE_DHAKA_CHARGE;
    }

    const payable = Math.max(0, subtotal + currentShippingCost - currentDiscount);
    if (subtotalEl) subtotalEl.textContent = `TK ${Math.round(subtotal).toLocaleString('en-US')}`;
    if (shipEl) shipEl.innerHTML = isFree ? '<span class="text-emerald-600">TK 0 (Free)</span>' : `TK ${currentShippingCost}`;
    const discRow = document.getElementById('checkout-discount-row');
    const discVal = document.getElementById('checkout-discount-val');
    const discCodeEl = document.getElementById('checkout-discount-code');
    const discInput = document.getElementById('discount-input');
    const couponCodeInput = document.getElementById('coupon-code-input');
    if (discRow && currentDiscount > 0 && currentCouponCode) {
      discRow.classList.remove('hidden');
      if (discVal) discVal.textContent = `- TK ${Math.round(currentDiscount).toLocaleString('en-US')}`;
      if (discCodeEl) discCodeEl.textContent = currentCouponCode;
    } else if (discRow) {
      discRow.classList.add('hidden');
    }
    if (discInput) discInput.value = currentDiscount;
    if (couponCodeInput) couponCodeInput.value = currentCouponCode;
    if (totalEl) totalEl.textContent = `TK ${Math.round(payable).toLocaleString('en-US')}`;
    if (cartInput) cartInput.value = JSON.stringify(items);
    if (shippingInput) shippingInput.value = currentShippingCost;

    if (!items || items.length === 0) {
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.classList.add('opacity-50', 'pointer-events-none');
      }
      if (listEl) {
        listEl.innerHTML = `
          <tr>
            <td colspan="5" class="py-8 text-center text-gray-500">
              No items in cart. <a href="{{ url('/') }}" class="text-robe-orange font-semibold underline ml-1">Shop now</a>
            </td>
          </tr>
        `;
      }
      return;
    }

    if (submitBtn) {
      submitBtn.disabled = false;
      submitBtn.classList.remove('opacity-50', 'pointer-events-none');
    }

    if (listEl) {
      let html = '';
      items.forEach((item, idx) => {
        const unitPrice = parseFloat(item.price) || 0;
        const qty = parseInt(item.qty, 10) || 1;
        const lineTotal = Math.round(unitPrice * qty).toLocaleString('en-US');
        const imgHtml = item.image
          ? `<img src="${item.image}" alt="${escapeAttrStr(item.name)}" class="w-11 h-11 object-contain border border-gray-200 rounded-[2px] bg-[#fafafa] shrink-0"/>`
          : '';

        html += `
          <tr>
            <td class="py-3 pr-2">
              <div class="flex items-center gap-2.5">
                ${imgHtml}
                <div class="min-w-0">
                  <span class="font-medium text-black line-clamp-2 max-w-[180px] block">${escapeHtmlStr(item.name)}</span>
                  ${item.variant ? `<span class="inline-block mt-1 bg-gray-100 border border-gray-200 text-[#222222] text-[10.5px] font-semibold px-1.5 py-0.5 rounded-[3px]">${escapeHtmlStr(item.variant)}</span>` : ''}
                </div>
              </div>
            </td>
            <td class="py-3 px-2 text-center">
              <div class="inline-flex items-center border border-gray-300 rounded-[3px] h-7">
                <button type="button" onclick="StoreCart.updateQty(${idx}, -1)" class="w-6 h-full flex items-center justify-center text-gray-700 hover:bg-gray-100 cursor-pointer">−</button>
                <span class="w-7 text-center text-[12px] font-semibold">${qty}</span>
                <button type="button" onclick="StoreCart.updateQty(${idx}, 1)" class="w-6 h-full flex items-center justify-center text-gray-700 hover:bg-gray-100 cursor-pointer">+</button>
              </div>
            </td>
            <td class="py-3 px-2 text-right whitespace-nowrap text-gray-700">TK ${Math.round(unitPrice).toLocaleString('en-US')}</td>
            <td class="py-3 px-2 text-right whitespace-nowrap font-semibold text-black">TK ${lineTotal}</td>
            <td class="py-3 pl-2 text-center">
              <button type="button" onclick="StoreCart.remove(${idx})" aria-label="Remove" class="text-gray-400 hover:text-robe-discount cursor-pointer">
                <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6m3 0V4a1 1 0 011-1h6a1 1 0 011 1v2"/></svg>
              </button>
            </td>
          </tr>
        `;
      });
      listEl.innerHTML = html;
    }
  }

  function applyCheckoutVoucher(prefillCode = null) {
    const input = document.getElementById('checkout-voucher-input');
    const code = (prefillCode !== null ? prefillCode : (input?.value || '')).trim().toUpperCase();
    if (!code) {
      showToast('Please enter a voucher code', 'error');
      return;
    }
    if (input && prefillCode !== null) input.value = code;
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
      currentDiscount = parseFloat(data.discount) || 0;
      currentCouponCode = data.code;
      sessionStorage.setItem('rd_applied_coupon', data.code);
      renderCheckoutSummary();
      if (prefillCode === null) showToast(data.message, 'success');
    })
    .catch((err) => {
      currentDiscount = 0;
      currentCouponCode = '';
      sessionStorage.removeItem('rd_applied_coupon');
      renderCheckoutSummary();
      if (prefillCode === null) showToast(err.message || 'Invalid or expired voucher code', 'error');
    });
  }

  function normalizeBdPhone(raw) {
    const bnMap = { '০': '0', '১': '1', '২': '2', '৩': '3', '৪': '4', '৫': '5', '৬': '6', '৭': '7', '৮': '8', '৯': '9' };
    let ascii = String(raw || '').replace(/[০-৯]/g, (ch) => bnMap[ch] || ch);
    let digits = ascii.replace(/[^0-9]/g, '');
    if (digits.startsWith('8801') && (digits.length === 13 || digits.length > 11)) {
      digits = digits.substring(2);
    }
    if (digits.startsWith('01') && digits.length > 11) {
      digits = digits.substring(0, 11);
    }
    return digits;
  }

  function isValidBdPhone(val) {
    return /^01[3-9][0-9]{8}$/.test(String(val || ''));
  }

  function updateCheckoutPhoneUI(showError) {
    const input = document.getElementById('checkout-phone-input');
    const counter = document.getElementById('phone-digit-counter');
    const msg = document.getElementById('phone-validation-msg');
    if (!input) return true;

    const clean = normalizeBdPhone(input.value);
    if (input.value !== clean) input.value = clean;
    if (counter) counter.textContent = clean.length + '/11 Digits';

    const valid = isValidBdPhone(clean);
    if (valid) {
      input.classList.remove('border-red-500');
      input.classList.add('border-emerald-500');
      if (counter) counter.className = 'text-[11px] font-semibold text-emerald-600';
      if (msg) {
        msg.className = 'text-[11.5px] mt-1 font-semibold text-emerald-600';
        msg.textContent = '✓ সঠিক ১১ ডিজিটের মোবাইল নাম্বার';
      }
      return true;
    }

    if (showError || clean.length >= 11) {
      input.classList.remove('border-emerald-500');
      input.classList.add('border-red-500');
      if (counter) counter.className = 'text-[11px] font-semibold text-red-600';
      if (msg) {
        msg.className = 'text-[11.5px] mt-1 font-semibold text-red-600';
        msg.textContent = '১১ ডিজিটের সঠিক বাংলাদেশি মোবাইল নাম্বার দিন (যেমন: 017XXXXXXXX)';
      }
    }
    return false;
  }

  let isCheckoutSubmitting = false;

  document.addEventListener('DOMContentLoaded', function () {
    renderCheckoutSummary();
    window.addEventListener('storecart:updated', renderCheckoutSummary);

    const savedCoupon = sessionStorage.getItem('rd_applied_coupon');
    if (savedCoupon && StoreCart.getSubtotal() > 0) {
      applyCheckoutVoucher(savedCoupon);
    }

    const addressInput = document.getElementById('address-input');
    if (addressInput) addressInput.addEventListener('input', autoDetectDeliveryZoneFromAddress);

    const phoneEl = document.getElementById('checkout-phone-input');
    if (phoneEl) {
      phoneEl.addEventListener('input', () => updateCheckoutPhoneUI(false));
      phoneEl.addEventListener('blur', () => updateCheckoutPhoneUI(true));
      if (phoneEl.value) updateCheckoutPhoneUI(false);
    }

    const form = document.getElementById('checkout-form');
    const submitBtn = document.getElementById('submit-order-btn');
    if (form) {
      form.addEventListener('submit', function (e) {
        if (isCheckoutSubmitting) {
          e.preventDefault();
          return false;
        }
        const items = StoreCart.get();
        if (!items || items.length === 0) {
          e.preventDefault();
          showToast('Your cart is empty', 'error');
          return false;
        }
        if (phoneEl) {
          const clean = normalizeBdPhone(phoneEl.value);
          phoneEl.value = clean;
          if (!isValidBdPhone(clean)) {
            e.preventDefault();
            updateCheckoutPhoneUI(true);
            phoneEl.focus();
            return false;
          }
        }
        isCheckoutSubmitting = true;
        if (submitBtn) {
          submitBtn.style.pointerEvents = 'none';
          submitBtn.classList.add('opacity-75');
          submitBtn.textContent = 'অর্ডার প্রসেস হচ্ছে...';
        }
        document.getElementById('cart-items-input').value = JSON.stringify(items);
        document.getElementById('shipping-cost-input').value = currentShippingCost;
        document.getElementById('discount-input').value = currentDiscount;
        document.getElementById('coupon-code-input').value = currentCouponCode;
        sessionStorage.removeItem('rd_applied_coupon');
      });
    }
  });
</script>
@endpush
