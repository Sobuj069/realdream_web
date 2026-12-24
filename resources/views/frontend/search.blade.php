@extends('frontend.layouts.master')

@section('title', (!empty($q) ? 'Search: ' . $q : 'Search Products') . ' - ' . ($siteName ?? 'Real Dream'))

@section('content')
<div class="max-w-robe mx-auto px-4 lg:px-5 pt-6 pb-16 w-full">

  <!-- Top Bar -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-gray-200 mb-6">
    <div>
      <nav class="flex items-center gap-2 text-[12.5px] text-gray-500 mb-1.5">
        <a href="{{ url('/') }}" class="hover:text-robe-orange text-black font-medium">Home</a>
        <span>/</span>
        <span>Search</span>
      </nav>
      <h1 class="text-[20px] sm:text-[22px] font-medium text-[#111111]">
        @if(!empty($q))
          Search results for "<span class="font-semibold text-black">{{ $q }}</span>"
        @else
          All Products
        @endif
        <span class="text-[13px] font-normal text-gray-500 ml-1">({{ $totalCount ?? 0 }} items)</span>
      </h1>
    </div>

    <div class="flex items-center gap-2.5">
      <select onchange="window.location.href = this.value" class="border border-gray-300 focus:border-black bg-white text-black text-[12.5px] font-medium px-3 py-2 rounded-[3px] focus:outline-none cursor-pointer">
        <option value="{{ route('frontend.search', array_merge(request()->except(['sort', 'page']), ['sort' => 'price_low'])) }}" {{ ($sort ?? 'price_low') === 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
        <option value="{{ route('frontend.search', array_merge(request()->except(['sort', 'page']), ['sort' => 'price_high'])) }}" {{ ($sort ?? '') === 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
        <option value="{{ route('frontend.search', array_merge(request()->except(['sort', 'page']), ['sort' => 'latest'])) }}" {{ ($sort ?? '') === 'latest' ? 'selected' : '' }}>Newest First</option>
        <option value="{{ route('frontend.search', array_merge(request()->except(['sort', 'page']), ['sort' => 'name'])) }}" {{ ($sort ?? '') === 'name' ? 'selected' : '' }}>Name: A to Z</option>
      </select>
    </div>
  </div>

  <!-- Category Filter Pills -->
  @if(isset($navCategories) && count($navCategories) > 0)
    <div class="flex items-center gap-2 overflow-x-auto no-scrollbar mb-6 pb-1">
      <a href="{{ route('frontend.search', array_merge(request()->except(['category', 'page']), ['category' => 'all'])) }}"
         class="shrink-0 px-4 py-2 text-[12.5px] font-medium rounded-[3px] transition-colors {{ ($categorySlug ?? 'all') === 'all' ? 'bg-black text-white' : 'bg-[#f4f4f4] text-black hover:bg-black hover:text-white' }}">
        All
      </a>
      @foreach($navCategories as $cat)
        <a href="{{ route('frontend.search', array_merge(request()->except(['category', 'page']), ['category' => $cat['slug']])) }}"
           class="shrink-0 px-4 py-2 text-[12.5px] font-medium rounded-[3px] transition-colors {{ ($categorySlug ?? '') === $cat['slug'] ? 'bg-black text-white' : 'bg-[#f4f4f4] text-black hover:bg-black hover:text-white' }}">
          {{ $cat['name'] }}
        </a>
      @endforeach
    </div>
  @endif

  <!-- 4-Column Product Grid -->
  @if(isset($products) && $products->count() > 0)
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3.5 sm:gap-4">
      @foreach($products as $p)
        @include('frontend.layouts.includes.product-card', ['item' => $p])
      @endforeach
    </div>

    <div class="mt-8">
      {{ $products->links('frontend.layouts.includes.pagination') }}
    </div>
  @else
    <div class="border border-gray-200 rounded-[4px] py-16 px-4 text-center">
      <p class="text-[16px] font-semibold text-black mb-1">No matching products found</p>
      <p class="text-[13px] text-gray-500 mb-5">Try searching with a different keyword or browse our categories.</p>
      <a href="{{ route('frontend.categories') }}" class="inline-block bg-black hover:bg-[#222] text-white text-[13px] font-semibold px-6 py-2.5 rounded-[3px] transition-colors">
        Browse All Products
      </a>
    </div>
  @endif

</div>
@endsection
