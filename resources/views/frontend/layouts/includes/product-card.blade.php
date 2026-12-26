@php
  // Normalize both Eloquent Product models and formatted arrays
  if (is_array($item)) {
      $pId = $item['id'] ?? null;
      $pSlug = $item['slug'] ?? $pId;
      $pName = $item['name'] ?? 'Product';
      $pPrice = (float)($item['price'] ?? 0);
      $pOldPrice = (float)($item['old_price'] ?? 0);
      $pDiscount = (int)($item['discount'] ?? 0);
      $pImage = $item['images'][0] ?? '';
      $pBrand = $item['brand'] ?? ($siteName ?? 'Real Dream');
      $pUrl = route('frontend.product.details', $pSlug);
  } else {
      $pId = $item->id ?? null;
      $pSlug = !empty($item->slug) ? $item->slug : $pId;
      $pName = $item->name ?? 'Product';
      $pPrice = (float)($item->selling_price ?? 0);
      $pOldPrice = (float)($item->dis_selling_price ?? 0);
      $pDiscount = 0;
      if (!empty($item->discount) && $item->discount > 0 && $pOldPrice > $pPrice) {
          $pDiscount = (int)round((($pOldPrice - $pPrice) / $pOldPrice) * 100);
      } elseif ($pOldPrice > $pPrice) {
          $pDiscount = (int)round((($pOldPrice - $pPrice) / $pOldPrice) * 100);
      } elseif (!empty($item->discount) && $item->discount > 0 && $item->discount < 100) {
          $pDiscount = (int)round($item->discount);
      }
      $pImage = $item->thumbnail_url ?? ($item->featured_image ?? '');
      $pBrand = $item->brand?->name ?? ($siteName ?? 'Real Dream');
      $pUrl = route('frontend.product.details', $pSlug);
  }

  if ($pDiscount <= 0 && $pOldPrice > $pPrice && $pOldPrice > 0) {
      $pDiscount = (int)round((($pOldPrice - $pPrice) / $pOldPrice) * 100);
  }
@endphp

<article class="robe-product-card flex flex-col justify-between group bg-white h-full">
  <!-- 1:1 Square Product Image with Top-Right Wishlist Heart -->
  <div class="relative aspect-square w-full bg-[#fafafa] overflow-hidden">
    <a href="{{ $pUrl }}" class="block w-full h-full">
      @if(!empty($pImage))
        <img
          src="{{ $pImage }}"
          alt="{{ $pName }}"
          width="400"
          height="400"
          loading="lazy"
          decoding="async"
          class="w-full h-full object-contain p-2 bg-white group-hover:scale-[1.03] transition-transform duration-300"
          onerror="this.onerror=null; this.src='data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22400%22 height=%22400%22 viewBox=%220 0 400 400%22><rect width=%22400%22 height=%22400%22 fill=%22%23f5f5f5%22/><text x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 font-family=%22Inter,sans-serif%22 font-size=%2216%22 fill=%22%236b7280%22>No Image</text></svg>';"
        />
      @else
        <div class="w-full h-full flex items-center justify-center bg-gray-50 text-gray-500">
          <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24" aria-hidden="true">
            <rect x="3" y="3" width="18" height="18" rx="2"/>
            <circle cx="8.5" cy="8.5" r="1.5"/>
            <path d="M21 15l-5-5L5 21"/>
          </svg>
        </div>
      @endif
    </a>

    <!-- Minimalist Top-Right Wishlist Heart Button (Exact Robe Style) -->
    <button
      type="button"
      aria-label="Add {{ $pName }} to Wishlist"
      onclick="toggleWishlist(this, '{{ addslashes($pName) }}', {{ $pPrice }}, '{{ addslashes($pImage) }}', '{{ $pSlug }}', '{{ $pId }}', '{{ addslashes($pBrand) }}')"
      data-wishlist-product="{{ addslashes($pName) }}"
      data-wishlist-id="{{ $pId }}"
      class="wishlist-btn absolute top-3 right-3 z-10 w-8 h-8 flex items-center justify-center text-gray-700 hover:text-robe-discount transition-colors cursor-pointer bg-white/85 backdrop-blur-xs rounded-full"
    >
      <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>
      </svg>
    </button>
  </div>

  <!-- Product Title & Price Row -->
  <div class="p-3 pt-2.5 flex flex-col flex-1 justify-between bg-white border-t border-gray-100">
    <h3 class="text-[13.5px] sm:text-[14px] font-medium text-[#111111] leading-snug line-clamp-2 mb-2 group-hover:text-robe-orange transition-colors">
      <a href="{{ $pUrl }}">{{ $pName }}</a>
    </h3>

    <div class="flex items-center flex-wrap gap-x-2 gap-y-1">
      <span class="text-[14.5px] sm:text-[15px] font-bold text-black leading-none">
        TK {{ number_format($pPrice, 0) }}
      </span>
      @if($pOldPrice > $pPrice)
        <span class="text-[13px] sm:text-[14px] font-normal text-robe-old-price line-through leading-none">
          TK {{ number_format($pOldPrice, 0) }}
        </span>
      @endif
      @if($pDiscount > 0)
        <span class="robe-discount-pill">OFF {{ $pDiscount }}%</span>
      @endif
    </div>
  </div>
</article>
