@extends('frontend.layouts.master')

@section('title', ($currentCategory['name'] ?? 'Shop') . ' - ' . ($siteName ?? 'Real Dream'))
@section('meta_description', $currentCategory['description'] ?? ('Shop ' . ($currentCategory['name'] ?? 'products') . ' online at ' . ($siteName ?? 'Real Dream')))

@section('content')
<div class="max-w-robe mx-auto px-4 lg:px-5 pt-5 pb-14 w-full">

  <!-- Top Subcategory Pills Bar (Exact Robe Collection Style) -->
  @if(!empty($currentCategory['subcategories']) && count($currentCategory['subcategories']) > 0)
    <div class="bg-white border border-gray-200/80 shadow-robe-card rounded-[4px] p-3 mb-6">
      <div class="flex items-center gap-2.5 overflow-x-auto no-scrollbar">
        @foreach($currentCategory['subcategories'] as $sub)
          <a href="{{ ($currentCategory['slug'] ?? 'all') === 'all' ? route('frontend.category', $sub['slug']) : route('frontend.subcategory', ['category_slug' => $currentCategory['slug'], 'subcategory_slug' => $sub['slug']]) }}"
             class="shrink-0 bg-[#f4f4f4] hover:bg-black hover:text-white text-[#222222] text-[13px] font-medium px-5 py-2.5 rounded-[3px] transition-colors whitespace-nowrap">
            {{ $sub['name'] }}
          </a>
        @endforeach
      </div>
    </div>
  @endif

  <!-- Breadcrumb + Title + Minimal Sort/Filter Bar -->
  <div class="mb-6">
    <nav class="flex items-center gap-2 text-[13px] text-gray-600 mb-2 flex-wrap">
      <a href="{{ url('/') }}" class="hover:text-robe-orange transition-colors inline-flex items-center gap-1.5 font-medium text-black">
        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/></svg>
        <span>Home</span>
      </a>
      <span class="text-gray-400">/</span>
      <span class="text-gray-800 font-medium">{{ $currentCategory['name'] ?? 'All Products' }}</span>
    </nav>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <h1 class="text-[20px] sm:text-[22px] font-medium text-[#111111] leading-snug">
        {{ $currentCategory['name'] ?? 'All Products' }}
        <span class="text-[13px] font-normal text-gray-500 ml-1">({{ method_exists($products, 'total') ? $products->total() : count($products) }} items)</span>
      </h1>

      <div class="flex items-center gap-2.5">
        <button type="button" onclick="toggleCollectionFilter()" class="inline-flex items-center gap-1.5 border border-gray-300 hover:border-black bg-white text-black text-[12.5px] font-medium px-3.5 py-2 rounded-[3px] transition-colors cursor-pointer">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4h18M6 12h12M10 20h4"/></svg>
          <span>Filter</span>
        </button>

        <select onchange="sortCollectionProducts(this.value)" class="border border-gray-300 focus:border-black bg-white text-black text-[12.5px] font-medium px-3 py-2 rounded-[3px] focus:outline-none cursor-pointer">
          <option value="price_low" {{ ($selectedSort ?? request('sort', 'price_low')) === 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
          <option value="price_high" {{ ($selectedSort ?? request('sort')) === 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
          <option value="newest" {{ ($selectedSort ?? request('sort')) === 'newest' ? 'selected' : '' }}>Newest First</option>
          <option value="featured" {{ ($selectedSort ?? request('sort')) === 'featured' ? 'selected' : '' }}>Featured</option>
          <option value="name" {{ ($selectedSort ?? request('sort')) === 'name' ? 'selected' : '' }}>Name: A to Z</option>
        </select>
      </div>
    </div>
  </div>

  <!-- 4-Column Desktop / 3-Column Tablet / 2-Column Mobile Product Grid (Exact Robe Grid) -->
  @if(empty($products) || (method_exists($products, 'isEmpty') && $products->isEmpty()) || (is_array($products) && count($products) === 0))
    <div class="border border-gray-200 rounded-[4px] py-16 px-4 text-center">
      <p class="text-[16px] font-semibold text-black mb-1">No products found</p>
      <p class="text-[13px] text-gray-500 mb-5">Try adjusting your filters or explore all collections.</p>
      <a href="{{ url()->current() }}" class="inline-block bg-black hover:bg-[#222] text-white text-[13px] font-semibold px-6 py-2.5 rounded transition-colors">
        Reset Filters
      </a>
    </div>
  @else
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3.5 sm:gap-4">
      @foreach($products as $prod)
        @include('frontend.layouts.includes.product-card', ['item' => $prod])
      @endforeach
    </div>

    @if(method_exists($products, 'links'))
      {{ $products->links('frontend.layouts.includes.pagination') }}
    @endif
  @endif
</div>

<!-- Minimal Slide-Over Filter Drawer -->
<div id="collection-filter-drawer" class="fixed inset-0 z-[105] bg-black/50 hidden" onclick="if(event.target===this) toggleCollectionFilter()">
  <div class="fixed top-0 right-0 bottom-0 w-80 max-w-full bg-white p-5 overflow-y-auto shadow-2xl flex flex-col justify-between">
    <div>
      <div class="flex items-center justify-between pb-3.5 border-b border-gray-200 mb-5">
        <h3 class="text-[15px] font-semibold text-black">Filter Products</h3>
        <button type="button" onclick="toggleCollectionFilter()" class="text-gray-500 hover:text-black cursor-pointer">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
      </div>

      <form method="GET" action="{{ url()->current() }}" class="space-y-6">
        <input type="hidden" name="sort" value="{{ $selectedSort ?? request('sort', 'price_low') }}"/>

        @if(!empty($availableBrands) && $availableBrands->isNotEmpty())
          <div>
            <h4 class="text-[12px] font-bold uppercase tracking-wider text-black mb-3">Brands</h4>
            <div class="space-y-2 text-[13px] max-h-52 overflow-y-auto pr-1">
              @foreach($availableBrands as $brand)
                <label class="flex items-center justify-between text-gray-700 cursor-pointer">
                  <span class="flex items-center gap-2 truncate">
                    <input type="checkbox" name="brand[]" value="{{ $brand->id }}" {{ in_array((string)$brand->id, (array)($selectedBrands ?? [])) ? 'checked' : '' }} class="accent-black rounded"/>
                    <span class="truncate">{{ $brand->name }}</span>
                  </span>
                  <span class="text-[11px] text-gray-400">({{ $brand->products_count }})</span>
                </label>
              @endforeach
            </div>
          </div>
        @endif

        <div class="pt-4 border-t border-gray-200">
          <h4 class="text-[12px] font-bold uppercase tracking-wider text-black mb-3">Price Range (TK)</h4>
          <div class="flex items-center gap-2">
            <input type="number" name="min_price" value="{{ request('min_price', $priceMinBound ?? 0) }}" min="{{ $priceMinBound ?? 0 }}" placeholder="Min" class="w-1/2 px-2.5 py-2 text-[13px] border border-gray-300 rounded focus:outline-none focus:border-black"/>
            <span class="text-gray-400">-</span>
            <input type="number" name="max_price" value="{{ request('max_price', $priceMaxBound ?? 100000) }}" max="{{ $priceMaxBound ?? 100000 }}" placeholder="Max" class="w-1/2 px-2.5 py-2 text-[13px] border border-gray-300 rounded focus:outline-none focus:border-black"/>
          </div>
        </div>

        <div class="pt-4 border-t border-gray-200">
          <h4 class="text-[12px] font-bold uppercase tracking-wider text-black mb-3">Availability</h4>
          <div class="space-y-2 text-[13px]">
            <label class="flex items-center gap-2 text-gray-700 cursor-pointer">
              <input type="radio" name="stock" value="all" {{ (!request()->filled('stock') || request('stock') === 'all') ? 'checked' : '' }} class="accent-black"/>
              <span>All Products</span>
            </label>
            <label class="flex items-center gap-2 text-gray-700 cursor-pointer">
              <input type="radio" name="stock" value="in_stock" {{ request('stock') === 'in_stock' ? 'checked' : '' }} class="accent-black"/>
              <span>In Stock Only</span>
            </label>
          </div>
        </div>

        <div class="pt-4 flex gap-2.5">
          <a href="{{ url()->current() }}" class="flex-1 text-center border border-gray-300 text-black text-[13px] font-medium py-2.5 rounded hover:bg-gray-50 transition-colors">
            Reset
          </a>
          <button type="submit" class="flex-1 bg-black hover:bg-[#222] text-white text-[13px] font-semibold py-2.5 rounded transition-colors cursor-pointer">
            Apply
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function toggleCollectionFilter() {
    const el = document.getElementById('collection-filter-drawer');
    if (el) el.classList.toggle('hidden');
  }
  function sortCollectionProducts(val) {
    const url = new URL(window.location.href);
    url.searchParams.set('sort', val);
    url.searchParams.set('page', '1');
    window.location.href = url.toString();
  }
</script>
@endpush
