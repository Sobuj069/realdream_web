@extends('frontend.layouts.master')

@php
  $activePageTitle = $currentChildCategory['name'] ?? $currentSubcategory['name'] ?? 'Collection';
  $activePageDesc = $currentChildCategory['description'] ?? $currentSubcategory['description'] ?? ('Shop ' . $activePageTitle . ' at ' . ($siteName ?? 'Real Dream'));
@endphp
@section('title', $activePageTitle . ' - ' . ($siteName ?? 'Real Dream'))
@section('meta_description', $activePageDesc)

@section('content')
<div class="max-w-robe mx-auto px-4 lg:px-5 pt-5 pb-14 w-full">

  <!-- Sibling Subcategory Pills Bar -->
  @if(!empty($currentCategory['subcategories']) && count($currentCategory['subcategories']) > 0)
    <div class="bg-white border border-gray-200/80 shadow-robe-card rounded-[4px] p-3 mb-4">
      <div class="flex items-center gap-2.5 overflow-x-auto no-scrollbar">
        <a href="{{ route('frontend.category', $currentCategory['slug']) }}"
           class="shrink-0 bg-[#f4f4f4] hover:bg-black hover:text-white text-[#222222] text-[13px] font-medium px-5 py-2.5 rounded-[3px] transition-colors whitespace-nowrap">
          All {{ $currentCategory['name'] }}
        </a>
        @foreach($currentCategory['subcategories'] as $sub)
          @php $isActiveSub = ($sub['slug'] === ($currentSubcategory['slug'] ?? '')); @endphp
          <a href="{{ route('frontend.subcategory', ['category_slug' => $currentCategory['slug'], 'subcategory_slug' => $sub['slug']]) }}"
             class="shrink-0 {{ $isActiveSub ? 'bg-black text-white' : 'bg-[#f4f4f4] hover:bg-black hover:text-white text-[#222222]' }} text-[13px] font-medium px-5 py-2.5 rounded-[3px] transition-colors whitespace-nowrap">
            {{ $sub['name'] }}
          </a>
        @endforeach
      </div>
    </div>
  @endif

  <!-- Child Category Pills Bar (Level 3) -->
  @if(!empty($currentSubcategory['child_categories']) && count($currentSubcategory['child_categories']) > 0)
    <div class="bg-[#fafafa] border border-gray-200/70 rounded-[4px] px-3 py-2.5 mb-6">
      <div class="flex items-center gap-2 overflow-x-auto no-scrollbar">
        <span class="shrink-0 text-[11px] font-semibold uppercase tracking-wider text-gray-500 mr-1">{{ $currentSubcategory['name'] }}:</span>
        <a href="{{ route('frontend.subcategory', ['category_slug' => $currentCategory['slug'], 'subcategory_slug' => $currentSubcategory['slug']]) }}"
           class="shrink-0 {{ empty($currentChildCategory) ? 'bg-black text-white' : 'bg-white border border-gray-200 hover:bg-black hover:text-white text-[#333333]' }} text-[12px] font-medium px-3.5 py-1.5 rounded-[3px] transition-colors whitespace-nowrap">
          All {{ $currentSubcategory['name'] }}
        </a>
        @foreach($currentSubcategory['child_categories'] as $child)
          @php $isActiveChild = !empty($currentChildCategory) && ($child['slug'] === ($currentChildCategory['slug'] ?? '')); @endphp
          <a href="{{ $child['url'] ?? route('frontend.child-category', ['category_slug' => $currentCategory['slug'], 'subcategory_slug' => $currentSubcategory['slug'], 'child_category_slug' => $child['slug']]) }}"
             class="shrink-0 {{ $isActiveChild ? 'bg-black text-white' : 'bg-white border border-gray-200 hover:bg-black hover:text-white text-[#333333]' }} text-[12px] font-medium px-3.5 py-1.5 rounded-[3px] transition-colors whitespace-nowrap">
            {{ $child['name'] }}
          </a>
        @endforeach
      </div>
    </div>
  @endif

  <!-- Breadcrumb + Title + Sort -->
  <div class="mb-6">
    <nav class="flex items-center gap-2 text-[13px] text-gray-600 mb-2 flex-wrap">
      <a href="{{ url('/') }}" class="hover:text-robe-orange transition-colors inline-flex items-center gap-1.5 font-medium text-black">
        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/></svg>
        <span>Home</span>
      </a>
      <span class="text-gray-400">/</span>
      <a href="{{ route('frontend.category', $currentCategory['slug'] ?? 'all') }}" class="hover:text-robe-orange transition-colors">{{ $currentCategory['name'] ?? 'Category' }}</a>
      <span class="text-gray-400">/</span>
      @if(!empty($currentChildCategory))
        <a href="{{ route('frontend.subcategory', ['category_slug' => $currentCategory['slug'] ?? 'all', 'subcategory_slug' => $currentSubcategory['slug'] ?? 'all']) }}" class="hover:text-robe-orange transition-colors">{{ $currentSubcategory['name'] ?? 'Subcategory' }}</a>
        <span class="text-gray-400">/</span>
        <span class="text-gray-800 font-medium">{{ $currentChildCategory['name'] }}</span>
      @else
        <span class="text-gray-800 font-medium">{{ $currentSubcategory['name'] ?? 'Subcategory' }}</span>
      @endif
    </nav>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <h1 class="text-[20px] sm:text-[22px] font-medium text-[#111111]">
        {{ $activePageTitle }}
        <span class="text-[13px] font-normal text-gray-500 ml-1">({{ method_exists($products, 'total') ? $products->total() : count($products ?? []) }} items)</span>
      </h1>

      <select onchange="sortSubProducts(this.value)" class="self-start sm:self-auto border border-gray-300 focus:border-black bg-white text-black text-[12.5px] font-medium px-3 py-2 rounded-[3px] focus:outline-none cursor-pointer">
        <option value="price_low" {{ ($selectedSort ?? request('sort', 'price_low')) === 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
        <option value="price_high" {{ ($selectedSort ?? request('sort')) === 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
        <option value="newest" {{ ($selectedSort ?? request('sort')) === 'newest' ? 'selected' : '' }}>Newest First</option>
        <option value="featured" {{ ($selectedSort ?? request('sort')) === 'featured' ? 'selected' : '' }}>Featured</option>
        <option value="name" {{ ($selectedSort ?? request('sort')) === 'name' ? 'selected' : '' }}>Name: A to Z</option>
      </select>
    </div>
  </div>

  <!-- 4-Column Product Grid -->
  @if(empty($products) || (method_exists($products, 'isEmpty') && $products->isEmpty()) || (is_array($products) && count($products) === 0))
    <div class="border border-gray-200 rounded-[4px] py-16 px-4 text-center">
      <p class="text-[16px] font-semibold text-black mb-1">No products found</p>
      <p class="text-[13px] text-gray-500 mb-5">Check back soon or browse other collections.</p>
      <a href="{{ route('frontend.category', $currentCategory['slug'] ?? 'all') }}" class="inline-block bg-black hover:bg-[#222] text-white text-[13px] font-semibold px-6 py-2.5 rounded transition-colors">
        Back to {{ $currentCategory['name'] ?? 'Shop' }}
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
@endsection

@push('scripts')
<script>
  function sortSubProducts(val) {
    const url = new URL(window.location.href);
    url.searchParams.set('sort', val);
    url.searchParams.set('page', '1');
    window.location.href = url.toString();
  }
</script>
@endpush
