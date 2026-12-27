@extends('frontend.layouts.master')

@section('title', ($product['name'] ?? 'Product Details') . ' - ' . ($siteName ?? 'Real Dream'))
@section('meta_description', $product['overview'] ?? (($product['name'] ?? 'Product') . ' available at ' . ($siteName ?? 'Real Dream')))

@section('content')
@php
  $pPrice = (float)($product['price'] ?? 0);
  $pOldPrice = (float)($product['old_price'] ?? 0);
  $pSaveAmount = ($pOldPrice > $pPrice) ? ($pOldPrice - $pPrice) : 0;
  $pImages = !empty($product['images']) && is_array($product['images']) ? $product['images'] : [];
  $mainImg = $pImages[0] ?? '';
@endphp

<div class="max-w-robe mx-auto px-4 lg:px-5 pt-6 pb-14 w-full">

  <!-- 2-Column Product Hero (Exact Robe PDP Layout) -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">

    <!-- LEFT COLUMN (6 Cols): Vertical Thumbnails + Main Zoomable Image -->
    <div class="lg:col-span-6 flex flex-col-reverse sm:flex-row gap-3">
      @if(count($pImages) > 0)
        <div class="flex sm:flex-col gap-2.5 overflow-x-auto sm:overflow-y-auto no-scrollbar sm:w-[74px] shrink-0">
          @foreach($pImages as $idx => $imgUrl)
            <button
              type="button"
              onclick="changePdpImage('{{ $imgUrl }}', this)"
              class="pdp-thumb w-[66px] h-[66px] sm:w-[72px] sm:h-[72px] border {{ $idx === 0 ? 'border-amber-500 ring-1 ring-amber-400' : 'border-gray-200 hover:border-black' }} bg-white rounded-[2px] overflow-hidden shrink-0 cursor-pointer transition-all"
            >
              <img src="{{ $imgUrl }}" alt="Thumbnail {{ $idx + 1 }}" class="w-full h-full object-contain p-1" loading="lazy"/>
            </button>
          @endforeach
        </div>
      @endif

      <!-- Main Image with Hover-to-Zoom -->
      <div
        id="pdp-zoom-box"
        onmousemove="handlePdpZoom(event)"
        onmouseleave="resetPdpZoom()"
        class="relative flex-1 aspect-square bg-[#fafafa] border border-gray-200/80 rounded-[3px] overflow-hidden flex items-center justify-center group cursor-zoom-in"
      >
        @if(!empty($mainImg))
          <img
            id="main-product-img"
            src="{{ $mainImg }}"
            alt="{{ $product['name'] }}"
            class="w-full h-full object-contain p-3 transition-transform duration-200 ease-out"
            fetchpriority="high"
          />
        @else
          <div class="text-gray-300 text-sm">No Image Available</div>
        @endif

        <!-- Hover to Zoom Pill (Exact Robe Style) -->
        <div class="pointer-events-none absolute bottom-3 left-1/2 -translate-x-1/2 bg-black/75 text-white text-[11px] font-medium px-3 py-1 rounded-full flex items-center gap-1.5 opacity-85 group-hover:opacity-0 transition-opacity">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M20 20l-3.5-3.5"/></svg>
          <span>Hover to zoom</span>
        </div>

        <!-- Wishlist Heart Top-Right -->
        <button
          type="button"
          onclick="toggleWishlist(this, '{{ addslashes($product['name']) }}', {{ $pPrice }}, '{{ addslashes($mainImg) }}', '{{ $product['slug'] ?? ($product['id'] ?? '') }}', '{{ $product['id'] ?? '' }}', '{{ addslashes($product['brand'] ?? ($siteName ?? 'Real Dream')) }}')"
          data-wishlist-product="{{ addslashes($product['name']) }}"
          data-wishlist-id="{{ $product['id'] ?? '' }}"
          aria-label="Add to Wishlist"
          class="wishlist-btn absolute top-3 right-3 z-10 w-9 h-9 rounded-full bg-white/90 border border-gray-200 flex items-center justify-center text-gray-700 hover:text-robe-discount transition-colors cursor-pointer"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>
          </svg>
        </button>
      </div>
    </div>

    <!-- RIGHT COLUMN (6 Cols): Buy Box (Exact Robe Style) -->
    <div class="lg:col-span-6 space-y-5">

      <!-- Product Title -->
      <div>
        <h1 class="text-[22px] sm:text-[26px] font-medium text-[#111111] leading-snug">
          {{ $product['name'] }}
          @if(!empty($product['sku']))
            <span class="text-gray-500 font-normal text-[18px]">- {{ $product['sku'] }}</span>
          @endif
        </h1>
      </div>

      <!-- Price Row: TK Price + Strikethrough + Black SAVE Pill -->
      <div class="flex items-center flex-wrap gap-3">
        <span class="text-[28px] sm:text-[32px] font-semibold text-black leading-none">
          TK {{ number_format($pPrice, 0) }}
        </span>
        @if($pOldPrice > $pPrice)
          <span class="text-[20px] font-normal text-gray-600 line-through leading-none">
            TK {{ number_format($pOldPrice, 0) }}
          </span>
        @endif
        @if($pSaveAmount > 0)
          <span class="bg-black text-white text-[11px] font-bold uppercase tracking-wide px-2.5 py-1 rounded-[3px]">
            SAVE TK {{ number_format($pSaveAmount, 0) }}
          </span>
        @endif
        @if(!empty($product['is_free_delivery']))
          <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-semibold px-2.5 py-1 rounded-[3px]">
            Free Delivery
          </span>
        @endif
      </div>

      <!-- Compact Rating Summary Pill (Dynamic from product_reviews) -->
      <div class="flex items-center gap-3 flex-wrap">
        <div class="inline-flex items-center gap-1.5 border border-gray-200 rounded-[3px] px-3 py-1 text-[12.5px] text-gray-700">
          <span class="font-semibold text-black">{{ ($product['reviews_count'] ?? 0) > 0 ? number_format((float)$product['rating'], 1) : 'New' }}</span>
          <span class="text-amber-400">★</span>
          <span class="text-gray-300">|</span>
          <span>{{ $product['reviews_count'] ?? 0 }} {{ ($product['reviews_count'] ?? 0) == 1 ? 'Review' : 'Reviews' }}</span>
        </div>

        @if(!empty($product['brand']))
          <span class="text-[12.5px] text-gray-500">Brand: <strong class="text-black font-medium">{{ $product['brand'] }}</strong></span>
        @endif
        @if(!empty($product['category']))
          <span class="text-[12.5px] text-gray-500">Category: <strong class="text-black font-medium">{{ $product['category'] }}</strong></span>
        @endif
        @if(!empty($product['stock_branches']) && count($product['stock_branches']) > 0)
          <span class="text-[12px] text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-[3px]">
            In Stock: {{ implode(', ', $product['stock_branches']) }}
          </span>
        @endif
      </div>

      <!-- Variation-wise Color Image Swatches & Size Buttons (Exact Robe Style) -->
      @php
        $pVariations = $product['variations'] ?? [];
        $colorSwatches = [];
        $sizeOptions = [];
        foreach ($pVariations as $pvItem) {
            if (!empty($pvItem['color'])) {
                $cKey = strtolower($pvItem['color']);
                if (!isset($colorSwatches[$cKey])) {
                    $colorSwatches[$cKey] = [
                        'color' => $pvItem['color'],
                        'image' => $pvItem['image'] ?? $mainImg,
                        'variation_id' => $pvItem['id'],
                    ];
                }
            }
            if (!empty($pvItem['size'])) {
                $sKey = strtolower($pvItem['size']);
                if (!isset($sizeOptions[$sKey])) {
                    $sizeOptions[$sKey] = [
                        'size' => $pvItem['size'],
                        'image' => $pvItem['image'] ?? $mainImg,
                        'variation_id' => $pvItem['id'],
                    ];
                }
            }
        }
      @endphp

      @if(!empty($colorSwatches))
        <div class="pt-1">
          <div class="text-[13px] text-gray-600 mb-2">
            COLOR : <strong id="selected-color-label" class="text-black font-medium">{{ array_values($colorSwatches)[0]['color'] }}</strong>
          </div>
          <div class="flex items-center flex-wrap gap-2.5">
            @foreach(array_values($colorSwatches) as $cIdx => $cSwatch)
              <button
                type="button"
                onclick="selectPdpColor('{{ addslashes($cSwatch['color']) }}', '{{ addslashes($cSwatch['image']) }}', this)"
                data-color="{{ $cSwatch['color'] }}"
                data-image="{{ $cSwatch['image'] }}"
                title="{{ $cSwatch['color'] }}"
                class="pdp-color-swatch w-14 h-14 p-1 bg-white border {{ $cIdx === 0 ? 'border-amber-500 ring-1 ring-amber-400' : 'border-gray-200 hover:border-black' }} rounded-[3px] overflow-hidden cursor-pointer transition-all"
              >
                <img src="{{ $cSwatch['image'] }}" alt="{{ $cSwatch['color'] }}" class="w-full h-full object-contain"/>
              </button>
            @endforeach
          </div>
        </div>
      @endif

      @if(!empty($sizeOptions))
        <div class="pt-1">
          <div class="flex items-center flex-wrap gap-2">
            <span class="text-[13px] text-gray-600 mr-1">SIZE :</span>
            @foreach(array_values($sizeOptions) as $sIdx => $sOpt)
              <button
                type="button"
                onclick="selectPdpSize('{{ addslashes($sOpt['size']) }}', '{{ addslashes($sOpt['image']) }}', this)"
                data-size="{{ $sOpt['size'] }}"
                data-image="{{ $sOpt['image'] }}"
                class="robe-option-btn pdp-size-btn min-w-[42px] h-9 px-3 text-[13px] rounded-[3px] cursor-pointer {{ $sIdx === 0 ? 'is-selected' : '' }}"
              >
                {{ $sOpt['size'] }}
              </button>
            @endforeach
          </div>
        </div>
      @endif

      <!-- Purchase Row: Qty Stepper + Add To Cart (Light Gray) + Order Now (Black) -->
      <div class="grid grid-cols-12 gap-3 pt-2">
        <!-- Qty Stepper -->
        <div class="col-span-4 sm:col-span-3 flex items-center justify-between border border-gray-300 rounded-[3px] h-[44px] px-2 bg-white">
          <button type="button" onclick="decrementQty()" class="w-7 h-7 flex items-center justify-center text-lg font-medium text-gray-700 hover:text-black cursor-pointer select-none">−</button>
          <input id="product-qty" type="number" value="1" min="1" max="20" class="w-10 text-center text-[14px] font-semibold text-black bg-transparent focus:outline-none"/>
          <button type="button" onclick="incrementQty()" class="w-7 h-7 flex items-center justify-center text-lg font-medium text-gray-700 hover:text-black cursor-pointer select-none">+</button>
        </div>

        <!-- Add To Cart -->
        <button type="button" onclick="handleAddToCart()" class="col-span-8 sm:col-span-4 h-[44px] bg-[#efefef] hover:bg-[#e2e2e2] text-black text-[14px] font-medium rounded-[3px] transition-colors cursor-pointer">
          Add To Cart
        </button>

        <!-- Order Now -->
        <button type="button" onclick="handleBuyNow()" class="col-span-12 sm:col-span-5 h-[44px] bg-black hover:bg-[#222222] text-white text-[14px] font-medium rounded-[3px] transition-colors cursor-pointer">
          Order Now
        </button>
      </div>

      <!-- 2-Column Direct Contact Cards: Call Now & Whatsapp Now (Exact Robe Style) -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
        <a href="tel:{{ $whatsappDigits ?? '8801700000000' }}" class="flex items-center gap-3 p-3.5 border border-gray-200 hover:border-black rounded-[4px] bg-white transition-colors">
          <span class="w-9 h-9 rounded-full bg-gray-100 flex items-center justify-center text-black shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/></svg>
          </span>
          <div>
            <span class="block text-[13px] font-semibold text-black leading-tight">Call Now</span>
            <span class="block text-[12.5px] text-gray-600 mt-0.5">{{ $sitePhoneFormatted ?? '01700000000' }}</span>
          </div>
        </a>

        <a href="https://wa.me/{{ $whatsappDigits ?? '8801700000000' }}?text={{ urlencode('Hello! I want to order: ' . ($product['name'] ?? '') . ' - ' . url()->current()) }}" target="_blank" rel="noopener noreferrer" class="relative flex items-center gap-3 p-3.5 border border-gray-200 hover:border-robe-whatsapp rounded-[4px] bg-white transition-colors">
          <span class="w-9 h-9 rounded-full bg-emerald-50 flex items-center justify-center text-robe-whatsapp shrink-0">
            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.301-.15-1.78-.878-2.056-.978-.275-.1-.476-.15-.676.15-.2.301-.776.978-.952 1.179-.175.2-.351.226-.652.075-.301-.15-1.27-.468-2.42-1.493-.894-.798-1.498-1.784-1.674-2.085-.175-.301-.019-.464.132-.614.136-.135.301-.351.452-.527.15-.175.2-.301.3-.501.1-.2.05-.376-.025-.526-.075-.15-.676-1.63-1.002-2.233-.25-.6-.5-.526-.676-.526-.175 0-.376-.025-.576-.025-.2 0-.526.075-.802.376-.276.301-1.053 1.028-1.053 2.508 0 1.48 1.078 2.909 1.229 3.11.15.2 2.122 3.24 5.141 4.544.718.31 1.279.496 1.716.635.721.23 1.377.197 1.896.12.578-.087 1.78-.727 2.03-1.43.25-.702.25-1.303.175-1.43-.075-.125-.276-.2-.576-.35zM12.04 21.78c-1.74 0-3.41-.46-4.88-1.33l-.35-.21-3.63.95.97-3.54-.23-.37a9.78 9.78 0 0 1-1.5-5.24c0-5.43 4.42-9.85 9.85-9.85 2.63 0 5.1 1.02 6.96 2.88a9.8 9.8 0 0 1 2.88 6.97c0 5.43-4.42 9.84-9.85 9.84zm0-17.84a7.99 7.99 0 0 0-8 8c0 1.58.46 3.1 1.33 4.41l.21.32-.57 2.08 2.13-.56.31.18c1.28.76 2.76 1.17 4.29 1.17 4.41 0 8-3.59 8-8s-3.59-8-8-8z"/></svg>
          </span>
          <div>
            <span class="block text-[13px] font-semibold text-black leading-tight">Whatsapp Now</span>
            <span class="block text-[12.5px] text-gray-600 mt-0.5">{{ $sitePhoneFormatted ?? '01700000000' }}</span>
          </div>
          <span class="absolute top-3 right-3 w-2 h-2 rounded-full bg-emerald-400"></span>
        </a>
      </div>

      <!-- Delivery Note (Dynamic from Storefront Settings) -->
      <p class="text-[13.5px] text-gray-800 pt-1">
        {{ $deliveryNoteText ?? 'Delivery 1-3 Day, Payment In Cash' }}
      </p>

      @if(!empty($product['features']) && count($product['features']) > 0)
        <div class="pt-4 border-t border-gray-200">
          <ul class="space-y-1.5 text-[13px] text-gray-600">
            @foreach($product['features'] as $feat)
              <li class="flex items-start gap-2">
                <span class="text-black font-bold">•</span>
                <span>{{ $feat }}</span>
              </li>
            @endforeach
          </ul>
        </div>
      @endif
    </div>
  </div>

  <!-- 4-Tab Information Section (Exact Robe Tabs) -->
  <div class="mt-12 border-t border-gray-200 pt-6">
    <div class="flex items-center gap-6 sm:gap-8 border-b border-gray-200 overflow-x-auto no-scrollbar">
      <button type="button" onclick="switchPdpTab('description', this)" class="pdp-tab pb-3 text-[14px] font-semibold text-black border-b-2 border-black whitespace-nowrap cursor-pointer">
        Description
      </button>
      <button type="button" onclick="switchPdpTab('specs', this)" class="pdp-tab pb-3 text-[14px] font-medium text-gray-500 hover:text-black border-b-2 border-transparent whitespace-nowrap cursor-pointer">
        Specifications
      </button>
      <button type="button" onclick="switchPdpTab('delivery', this)" class="pdp-tab pb-3 text-[14px] font-medium text-gray-500 hover:text-black border-b-2 border-transparent whitespace-nowrap cursor-pointer">
        Delivery & Return Policy
      </button>
      <button type="button" onclick="switchPdpTab('reviews', this)" class="pdp-tab pb-3 text-[14px] font-medium text-gray-500 hover:text-black border-b-2 border-transparent whitespace-nowrap cursor-pointer">
        Reviews ({{ $product['reviews_count'] ?? 0 }})
      </button>
    </div>

    <!-- Tab 1: Description -->
    <div id="pdp-tab-description" class="pdp-tab-panel py-6">
      @if(!empty($product['description']))
        <div class="product-rich-description">
          {!! $product['description'] !!}
        </div>
      @else
        <p class="text-[14px] text-gray-700 leading-relaxed">{{ $product['overview'] ?? 'Quality product with fast delivery across Bangladesh.' }}</p>
      @endif
    </div>

    <!-- Tab 2: Specifications -->
    <div id="pdp-tab-specs" class="pdp-tab-panel py-6 hidden">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-3 max-w-3xl">
        @foreach(($product['specs'] ?? []) as $k => $v)
          <div class="flex items-center justify-between px-4 py-3 bg-[#fafafa] border border-gray-200 rounded-[3px] text-[13px]">
            <span class="font-medium text-gray-600">{{ $k }}</span>
            <span class="font-semibold text-black text-right">{{ $v }}</span>
          </div>
        @endforeach
      </div>
    </div>

    <!-- Tab 3: Delivery & Return Policy (Dynamic from Storefront Settings) -->
    <div id="pdp-tab-delivery" class="pdp-tab-panel py-6 hidden text-[14px] text-gray-700 space-y-3 max-w-3xl leading-relaxed">
      @if(!empty($deliveryReturnPolicy))
        {!! str_contains($deliveryReturnPolicy, '<') ? $deliveryReturnPolicy : nl2br(e($deliveryReturnPolicy)) !!}
      @else
        <p><strong class="text-black">ডেলিভারি সময়:</strong> ঢাকা সিটির ভিতরে ১-২ কার্যদিবস এবং ঢাকার বাইরে ২-৩ কার্যদিবসের মধ্যে হোম ডেলিভারি।</p>
        <p><strong class="text-black">ডেলিভারি চার্জ:</strong> ঢাকার ভিতরে {{ number_format((float)($deliveryInsideDhaka ?? 100), 0) }} টাকা এবং ঢাকার বাইরে {{ number_format((float)($deliveryOutsideDhaka ?? 150), 0) }} টাকা (ক্যাশ অন ডেলিভারি সুবিধা)।</p>
        <p><strong class="text-black">রিটার্ন ও এক্সচেঞ্জ পলিসি:</strong> পণ্য হাতে পাওয়ার ৪৮ ঘণ্টার মধ্যে কোনো সমস্যা বা ত্রুটি থাকলে আমাদের কাস্টমার কেয়ারে যোগাযোগ করে সহজেই এক্সচেঞ্জ বা রিটার্ন করতে পারবেন।</p>
      @endif
    </div>

    <!-- Tab 4: Reviews (Real DB Reviews + Submit Form) -->
    <div id="pdp-tab-reviews" class="pdp-tab-panel py-6 hidden max-w-3xl space-y-6">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-gray-200">
        <div>
          <div class="text-3xl font-bold text-black">
            {{ ($product['reviews_count'] ?? 0) > 0 ? number_format((float)$product['rating'], 1) : '—' }}
            <span class="text-amber-400 text-2xl">★</span>
          </div>
          <p class="text-[13px] text-gray-500 mt-1">
            @if(($product['reviews_count'] ?? 0) > 0)
              Based on {{ $product['reviews_count'] }} approved {{ $product['reviews_count'] == 1 ? 'review' : 'reviews' }}
            @else
              No reviews yet — be the first to review this product!
            @endif
          </p>
        </div>
        <button type="button" onclick="document.getElementById('write-review-box').classList.toggle('hidden')" class="bg-black hover:bg-[#222] text-white text-[12px] font-semibold uppercase tracking-wider px-5 py-2.5 rounded-[3px] cursor-pointer">
          WRITE A REVIEW
        </button>
      </div>

      <!-- Review Submission Form -->
      <div id="write-review-box" class="hidden bg-[#fafafa] border border-gray-200 rounded-[4px] p-5">
        <h3 class="text-[15px] font-semibold text-black mb-3">Write Your Review</h3>
        <form id="pdp-review-form" onsubmit="submitProductReview(event)" class="space-y-3">
          @csrf
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <input type="text" name="customer_name" required placeholder="Your Name *" class="w-full border border-gray-300 rounded-[3px] px-3 py-2 text-[13px] bg-white focus:outline-none focus:border-black"/>
            <input type="text" name="customer_phone" placeholder="Mobile Number (Optional)" class="w-full border border-gray-300 rounded-[3px] px-3 py-2 text-[13px] bg-white focus:outline-none focus:border-black"/>
          </div>
          <div>
            <label class="block text-[12px] font-medium text-gray-600 mb-1">Rating *</label>
            <select name="rating" required class="border border-gray-300 rounded-[3px] px-3 py-2 text-[13px] bg-white focus:outline-none focus:border-black">
              <option value="5">★★★★★ (5/5)</option>
              <option value="4">★★★★☆ (4/5)</option>
              <option value="3">★★★☆☆ (3/5)</option>
              <option value="2">★★☆☆☆ (2/5)</option>
              <option value="1">★☆☆☆☆ (1/5)</option>
            </select>
          </div>
          <textarea name="comment" required rows="3" minlength="5" placeholder="Share your experience with this product *" class="w-full border border-gray-300 rounded-[3px] px-3 py-2 text-[13px] bg-white focus:outline-none focus:border-black"></textarea>
          <button type="submit" id="review-submit-btn" class="bg-black hover:bg-[#222] text-white text-[13px] font-semibold px-6 py-2.5 rounded-[3px] cursor-pointer">
            Submit Review
          </button>
          <p id="review-form-msg" class="text-[12.5px] hidden mt-1"></p>
        </form>
      </div>

      <!-- Approved Reviews List -->
      @if(!empty($product['reviews_list']) && count($product['reviews_list']) > 0)
        <div class="divide-y divide-gray-200">
          @foreach($product['reviews_list'] as $rev)
            <div class="py-4">
              <div class="flex items-center justify-between gap-2 mb-1">
                <div class="flex items-center gap-2">
                  <strong class="text-[14px] text-black">{{ $rev->customer_name }}</strong>
                  @if($rev->is_verified)
                    <span class="text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 px-1.5 py-0.5 rounded">Verified</span>
                  @endif
                </div>
                <span class="text-[11.5px] text-gray-400">{{ $rev->created_at?->format('d M Y') }}</span>
              </div>
              <div class="text-amber-400 text-[13px] mb-1.5">
                {{ str_repeat('★', $rev->rating) }}{{ str_repeat('☆', max(0, 5 - $rev->rating)) }}
              </div>
              <p class="text-[13.5px] text-gray-700 leading-relaxed">{{ $rev->comment }}</p>
            </div>
          @endforeach
        </div>
      @endif
    </div>
  </div>

  <!-- Related Products (4-Column Grid) -->
  @if(isset($related) && count($related) > 0)
    <section class="mt-12">
      <div class="robe-section-heading-wrap">
        <h2 class="robe-section-heading">Related Products</h2>
      </div>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-3.5 sm:gap-4">
        @foreach($related as $rel)
          @include('frontend.layouts.includes.product-card', ['item' => $rel])
        @endforeach
      </div>
    </section>
  @endif

</div>
@endsection

@push('scripts')
<script>
  function changePdpImage(url, btn) {
    const img = document.getElementById('main-product-img');
    if (img) img.src = url;
    document.querySelectorAll('.pdp-thumb').forEach((b) => {
      b.classList.remove('border-amber-500', 'ring-1', 'ring-amber-400');
      b.classList.add('border-gray-200');
    });
    btn.classList.add('border-amber-500', 'ring-1', 'ring-amber-400');
    btn.classList.remove('border-gray-200');
  }

  function handlePdpZoom(e) {
    const box = document.getElementById('pdp-zoom-box');
    const img = document.getElementById('main-product-img');
    if (!box || !img) return;
    const rect = box.getBoundingClientRect();
    const x = ((e.clientX - rect.left) / rect.width) * 100;
    const y = ((e.clientY - rect.top) / rect.height) * 100;
    img.style.transformOrigin = `${x}% ${y}%`;
    img.style.transform = 'scale(1.8)';
  }

  function resetPdpZoom() {
    const img = document.getElementById('main-product-img');
    if (!img) return;
    img.style.transformOrigin = 'center center';
    img.style.transform = 'scale(1)';
  }

  function incrementQty() {
    const el = document.getElementById('product-qty');
    if (el && parseInt(el.value || 1, 10) < 20) el.value = parseInt(el.value || 1, 10) + 1;
  }

  function decrementQty() {
    const el = document.getElementById('product-qty');
    if (el && parseInt(el.value || 1, 10) > 1) el.value = parseInt(el.value || 1, 10) - 1;
  }

  function switchPdpTab(tabId, btn) {
    document.querySelectorAll('.pdp-tab-panel').forEach((p) => p.classList.add('hidden'));
    document.querySelectorAll('.pdp-tab').forEach((b) => {
      b.classList.remove('text-black', 'font-semibold', 'border-black');
      b.classList.add('text-gray-500', 'font-medium', 'border-transparent');
    });
    const target = document.getElementById('pdp-tab-' + tabId);
    if (target) target.classList.remove('hidden');
    btn.classList.add('text-black', 'font-semibold', 'border-black');
    btn.classList.remove('text-gray-500', 'font-medium', 'border-transparent');
  }

  const pdpVariationsData = @json($product['variations'] ?? []);
  let selectedPdpColor = @json(!empty($colorSwatches) ? array_values($colorSwatches)[0]['color'] : '');
  let selectedPdpSize = @json(!empty($sizeOptions) ? array_values($sizeOptions)[0]['size'] : '');
  let activePdpImage = @json($mainImg);

  function getSelectedVariationObj() {
    if (!Array.isArray(pdpVariationsData) || pdpVariationsData.length === 0) return null;
    let matched = pdpVariationsData.find((v) => {
      const cOk = !selectedPdpColor || (v.color || '').toLowerCase() === selectedPdpColor.toLowerCase();
      const sOk = !selectedPdpSize || (v.size || '').toLowerCase() === selectedPdpSize.toLowerCase();
      return cOk && sOk;
    });
    if (!matched && selectedPdpColor) {
      matched = pdpVariationsData.find((v) => (v.color || '').toLowerCase() === selectedPdpColor.toLowerCase());
    }
    if (!matched && selectedPdpSize) {
      matched = pdpVariationsData.find((v) => (v.size || '').toLowerCase() === selectedPdpSize.toLowerCase());
    }
    return matched || null;
  }

  function syncVariationImage() {
    const matched = getSelectedVariationObj();
    if (matched && matched.image) {
      activePdpImage = matched.image;
      const img = document.getElementById('main-product-img');
      if (img) img.src = matched.image;
    }
  }

  function selectPdpColor(colorName, imgUrl, btn) {
    selectedPdpColor = colorName;
    const lbl = document.getElementById('selected-color-label');
    if (lbl) lbl.textContent = colorName;
    document.querySelectorAll('.pdp-color-swatch').forEach((b) => {
      b.classList.remove('border-amber-500', 'ring-1', 'ring-amber-400');
      b.classList.add('border-gray-200');
    });
    btn.classList.add('border-amber-500', 'ring-1', 'ring-amber-400');
    btn.classList.remove('border-gray-200');
    if (imgUrl) {
      activePdpImage = imgUrl;
      const img = document.getElementById('main-product-img');
      if (img) img.src = imgUrl;
    }
    syncVariationImage();
  }

  function selectPdpSize(sizeName, imgUrl, btn) {
    selectedPdpSize = sizeName;
    document.querySelectorAll('.pdp-size-btn').forEach((b) => b.classList.remove('is-selected'));
    btn.classList.add('is-selected');
    syncVariationImage();
  }

  function getSelectedVariantText() {
    const matched = getSelectedVariationObj();
    const parts = [];
    const sz = (matched && matched.size) ? matched.size : selectedPdpSize;
    const cl = (matched && matched.color) ? matched.color : selectedPdpColor;
    if (sz) parts.push('Size: ' + sz);
    if (cl) parts.push('Color: ' + cl);
    return parts.join(' | ');
  }

  function submitProductReview(e) {
    e.preventDefault();
    const form = document.getElementById('pdp-review-form');
    const btn = document.getElementById('review-submit-btn');
    const msg = document.getElementById('review-form-msg');
    if (!form) return;
    btn.disabled = true;
    btn.textContent = 'Submitting...';
    fetch(@json(route('frontend.product.review', $product['id'] ?? 0)), {
      method: 'POST',
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
      },
      body: new FormData(form)
    })
    .then(async (res) => {
      const data = await res.json();
      if (!res.ok) throw new Error(data.message || 'Could not submit review');
      form.reset();
      msg.className = 'text-[12.5px] mt-1 font-semibold text-emerald-700';
      msg.textContent = data.message;
      msg.classList.remove('hidden');
      showToast(data.message, 'success');
    })
    .catch((err) => {
      msg.className = 'text-[12.5px] mt-1 font-semibold text-red-600';
      msg.textContent = err.message || 'Error submitting review';
      msg.classList.remove('hidden');
    })
    .finally(() => {
      btn.disabled = false;
      btn.textContent = 'Submit Review';
    });
  }

  function handleAddToCart() {
    const qty = parseInt(document.getElementById('product-qty')?.value || 1, 10);
    const matchedVar = getSelectedVariationObj();
    StoreCart.add({
      id: '{{ $product['id'] ?? '' }}',
      name: '{{ addslashes($product['name'] ?? '') }}',
      price: {{ (float)($product['price'] ?? 0) }},
      image: activePdpImage || '{{ addslashes($mainImg) }}',
      barcode: '{{ addslashes($product['sku'] ?? '') }}',
      variation_id: matchedVar ? matchedVar.id : null,
      size: (matchedVar && matchedVar.size) ? matchedVar.size : (selectedPdpSize || ''),
      color: (matchedVar && matchedVar.color) ? matchedVar.color : (selectedPdpColor || ''),
      variant: getSelectedVariantText(),
      url: window.location.href,
      is_free_delivery: {{ !empty($product['is_free_delivery']) ? 1 : 0 }},
      qty: qty
    }, true);
  }

  function handleBuyNow() {
    const qty = parseInt(document.getElementById('product-qty')?.value || 1, 10);
    const matchedVar = getSelectedVariationObj();
    StoreCart.add({
      id: '{{ $product['id'] ?? '' }}',
      name: '{{ addslashes($product['name'] ?? '') }}',
      price: {{ (float)($product['price'] ?? 0) }},
      image: activePdpImage || '{{ addslashes($mainImg) }}',
      barcode: '{{ addslashes($product['sku'] ?? '') }}',
      variation_id: matchedVar ? matchedVar.id : null,
      size: (matchedVar && matchedVar.size) ? matchedVar.size : (selectedPdpSize || ''),
      color: (matchedVar && matchedVar.color) ? matchedVar.color : (selectedPdpColor || ''),
      variant: getSelectedVariantText(),
      url: window.location.href,
      is_free_delivery: {{ !empty($product['is_free_delivery']) ? 1 : 0 }},
      qty: qty
    }, false);
    window.location.href = "{{ route('frontend.checkout') }}";
  }

  @php
    $dlProductItem = [
      'item_id' => (string)($product['id'] ?? ($product['sku'] ?? '')),
      'item_name' => $product['name'] ?? '',
      'affiliation' => $siteName ?? 'Real Dream',
      'currency' => 'BDT',
      'item_brand' => $product['brand'] ?? ($siteName ?? 'Real Dream'),
      'item_category' => $product['category'] ?? 'Collection',
      'price' => (float)($product['price'] ?? 0),
      'quantity' => 1
    ];
  @endphp

  document.addEventListener('DOMContentLoaded', function () {
    if (typeof window.pushToDataLayer === 'function') {
      window.pushToDataLayer('view_item', {
        currency: 'BDT',
        value: {{ (float)($product['price'] ?? 0) }},
        items: [{!! json_encode($dlProductItem, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) !!}]
      });
    }
    try {
      if (!window._hasGtm && typeof fbq === 'function') {
        fbq('track', 'ViewContent', {
          content_name: '{{ addslashes($product["name"] ?? "") }}',
          content_category: '{{ addslashes($product["category"] ?? "Collection") }}',
          content_ids: ['{{ (string)($product["id"] ?? ($product["sku"] ?? "")) }}'],
          content_type: 'product',
          value: {{ (float)($product["price"] ?? 0) }},
          currency: 'BDT'
        });
      }
    } catch (e) {}
  });
</script>
@endpush
