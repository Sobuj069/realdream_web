@extends('frontend.layouts.master')

@section('title', ($siteName ?? 'Real Dream') . ' | Online Shopping in Bangladesh')
@section('meta_description', ($siteName ?? 'Real Dream') . ' - Explore new arrivals, top selling products, and exclusive collections with fast nationwide delivery across Bangladesh.')

@if(isset($heroMainBanners) && $heroMainBanners->isNotEmpty())
  @push('preload')
    @php $lcpBanner = $heroMainBanners->first(); @endphp
    <link rel="preload" as="image" href="{{ $lcpBanner->image_url }}" imagesrcset="{{ $lcpBanner->mobile_image_url }} 720w, {{ $lcpBanner->image_url }} 1400w" imagesizes="100vw" fetchpriority="high"/>
  @endpush
@endif

@section('content')
  <!-- ========================================== -->
  <!-- 1. FULL-BLEED HERO BANNER SLIDER           -->
  <!-- ========================================== -->
  <section class="w-full relative overflow-hidden bg-[#f5f5f5]" id="robe-hero-slider" aria-label="Featured Banners">
    @if(isset($heroMainBanners) && $heroMainBanners->isNotEmpty())
      <h1 class="sr-only">{{ $siteName ?? 'Real Dream' }} - Online Shopping in Bangladesh</h1>
      <div class="relative w-full overflow-hidden">
        <div id="robe-hero-track" class="flex transition-transform duration-500 ease-out">
          @foreach($heroMainBanners as $bIdx => $banner)
            <a href="{{ $banner->link ?: route('frontend.categories') }}" class="w-full shrink-0 block relative" aria-label="{{ $banner->title ?? ($siteName ?? 'Real Dream') }}">
              <picture>
                <source media="(max-width: 767px)" srcset="{{ $banner->mobile_image_url }}"/>
                <img
                  src="{{ $banner->image_url }}"
                  alt="{{ $banner->title ?? ($siteName ?? 'Real Dream') }}"
                  width="1400"
                  height="540"
                  class="w-full h-[220px] sm:h-[360px] md:h-[460px] lg:h-[540px] object-cover object-center block"
                  @if($bIdx === 0) fetchpriority="high" loading="eager" decoding="sync" @else loading="lazy" decoding="async" @endif
                />
              </picture>
            </a>
          @endforeach
        </div>

        @if($heroMainBanners->count() > 1)
          <!-- Prev / Next Arrows -->
          <button type="button" onclick="heroSlideStep(-1)" aria-label="Previous Slide" class="robe-carousel-btn absolute left-3 sm:left-5 top-1/2 -translate-y-1/2 z-10">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
          </button>
          <button type="button" onclick="heroSlideStep(1)" aria-label="Next Slide" class="robe-carousel-btn absolute right-3 sm:right-5 top-1/2 -translate-y-1/2 z-10">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
          </button>

          <!-- Pagination Dots -->
          <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-10 flex items-center gap-2" id="robe-hero-dots">
            @foreach($heroMainBanners as $bIdx => $banner)
              <button type="button" onclick="heroSlideTo({{ $bIdx }})" aria-label="Go to slide {{ $bIdx + 1 }}" @if($bIdx === 0) aria-current="true" @endif class="hero-dot w-2.5 h-2.5 rounded-full transition-all cursor-pointer {{ $bIdx === 0 ? 'bg-black w-6' : 'bg-white/80 border border-black/30' }}"></button>
            @endforeach
          </div>
        @endif
      </div>
    @else
      <!-- Clean Editorial Fallback Hero -->
      <div class="w-full bg-[#111111] text-white py-20 md:py-28 px-5 text-center">
        <div class="max-w-3xl mx-auto space-y-4">
          <p class="text-[12px] tracking-[0.35em] uppercase text-gray-300">{{ $heroFallbackEyebrow ?? 'NEW SEASON ARRIVALS' }}</p>
          <h1 class="font-display text-3xl md:text-5xl font-bold tracking-tight">{{ strtoupper($siteName ?? 'REAL DREAM') }}</h1>
          <p class="text-sm md:text-base text-gray-300 max-w-xl mx-auto">{{ $heroFallbackSubtitle ?? 'Discover curated collections with fast cash-on-delivery across Bangladesh.' }}</p>
          <div class="pt-3">
            <a href="{{ route('frontend.categories') }}" class="inline-block bg-white hover:bg-robe-orange text-black hover:text-white font-semibold text-sm px-8 py-3 rounded transition-colors">
              {{ $heroFallbackButtonText ?? 'Shop Collection' }}
            </a>
          </div>
        </div>
      </div>
    @endif
  </section>

  <!-- ========================================== -->
  <!-- 2. OUR CATEGORIES CAROUSEL                 -->
  <!-- ========================================== -->
  @php
    $carouselCats = (isset($categorySections) && $categorySections->isNotEmpty())
      ? $categorySections
      : collect($navCategories ?? [])->map(fn($c) => [
          'id' => $c['id'] ?? null,
          'name' => $c['name'] ?? '',
          'slug' => $c['slug'] ?? '',
          'image' => $c['image'] ?? null,
        ]);
  @endphp

  @if($carouselCats->isNotEmpty())
    <section class="max-w-robe mx-auto px-4 lg:px-5 pt-10 lg:pt-12">
      <div class="robe-section-heading-wrap">
        <h2 class="robe-section-heading">Our Categories</h2>
      </div>

      <div class="relative">
        <button type="button" onclick="scrollRobeTrack('home-categories-track', -1)" aria-label="Previous Categories" class="robe-carousel-btn hidden sm:flex absolute -left-3 lg:-left-4 top-1/2 -translate-y-1/2 z-10">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        </button>

        <div id="home-categories-track" class="flex gap-3.5 sm:gap-4 overflow-x-auto snap-x snap-mandatory scroll-smooth no-scrollbar py-1">
          @foreach($carouselCats as $cItem)
            <a href="{{ route('frontend.category', $cItem['slug']) }}"
               class="snap-start shrink-0 w-[46%] sm:w-[31%] md:w-[23.5%] lg:w-[18.8%] aspect-[3/2] rounded-[5px] overflow-hidden relative group bg-[#efefef] border border-gray-200/70 block">
              @if(!empty($cItem['image']))
                <img
                  src="{{ $cItem['image'] }}"
                  alt="{{ $cItem['name'] }}"
                  width="300"
                  height="200"
                  loading="lazy"
                  decoding="async"
                  class="w-full h-full object-contain p-3 bg-[#f5f6f8] group-hover:scale-105 transition-transform duration-300"
                  onerror="this.onerror=null; this.parentElement.classList.add('bg-gradient-to-br','from-gray-100','to-gray-200'); this.style.display='none';"
                />
              @else
                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200 group-hover:scale-105 transition-transform duration-300">
                  <span class="font-display font-bold text-2xl text-gray-300 uppercase">{{ substr($cItem['name'], 0, 2) }}</span>
                </div>
              @endif

              <!-- Centered Frosted White Pill Label (Exact Robe Style) -->
              <div class="absolute bottom-3.5 left-1/2 -translate-x-1/2 max-w-[88%]">
                <span class="block bg-white/90 backdrop-blur-xs text-[#111111] text-[12px] sm:text-[13px] font-semibold px-4 py-1.5 rounded-[4px] shadow-xs whitespace-nowrap truncate group-hover:bg-black group-hover:text-white transition-colors">
                  {{ $cItem['name'] }}
                </span>
              </div>
            </a>
          @endforeach
        </div>

        <button type="button" onclick="scrollRobeTrack('home-categories-track', 1)" aria-label="Next Categories" class="robe-carousel-btn hidden sm:flex absolute -right-3 lg:-right-4 top-1/2 -translate-y-1/2 z-10">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </button>
      </div>
    </section>
  @endif

  <!-- ========================================== -->
  <!-- 3. NEW ARRIVAL PRODUCTS CAROUSEL           -->
  <!-- ========================================== -->
  @if(isset($newArrivalProducts) && $newArrivalProducts->isNotEmpty())
    <section class="max-w-robe mx-auto px-4 lg:px-5 pt-11 lg:pt-14">
      <div class="robe-section-heading-wrap">
        <h2 class="robe-section-heading">{{ $flashDealTitle ?? 'New Arrival Products' }}</h2>
      </div>

      <div class="relative">
        <button type="button" onclick="scrollRobeTrack('new-arrivals-track', -1)" aria-label="Previous New Arrivals" class="robe-carousel-btn hidden sm:flex absolute -left-3 lg:-left-4 top-[42%] -translate-y-1/2 z-10">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        </button>

        <div id="new-arrivals-track" class="flex gap-3 sm:gap-4 overflow-x-auto snap-x snap-mandatory scroll-smooth no-scrollbar py-1">
          @foreach($newArrivalProducts as $prod)
            <div class="snap-start shrink-0 w-[47.5%] sm:w-[31.5%] lg:w-[23.8%]">
              @include('frontend.layouts.includes.product-card', ['item' => $prod])
            </div>
          @endforeach
        </div>

        <button type="button" onclick="scrollRobeTrack('new-arrivals-track', 1)" aria-label="Next New Arrivals" class="robe-carousel-btn hidden sm:flex absolute -right-3 lg:-right-4 top-[42%] -translate-y-1/2 z-10">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </button>
      </div>
    </section>
  @endif

  <!-- ========================================== -->
  <!-- 4. PROMOTIONAL BANNER ROW #1 (2 Columns)   -->
  <!-- ========================================== -->
  @if(!empty($heroSideTopBanner) || !empty($heroSideBottomBanner))
    <section class="max-w-robe mx-auto px-4 lg:px-5 pt-10 lg:pt-12">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 lg:gap-5">
        @if(!empty($heroSideTopBanner))
          <a href="{{ $heroSideTopBanner->link ?: route('frontend.categories') }}" class="block overflow-hidden rounded-[4px] group bg-gray-100">
            <img src="{{ $heroSideTopBanner->image_url }}" alt="{{ $heroSideTopBanner->title ?? 'Featured Banner' }}" width="760" height="340" loading="lazy" decoding="async" class="w-full h-auto max-h-[340px] object-cover group-hover:scale-[1.02] transition-transform duration-300"/>
          </a>
        @endif
        @if(!empty($heroSideBottomBanner))
          <a href="{{ $heroSideBottomBanner->link ?: route('frontend.categories') }}" class="block overflow-hidden rounded-[4px] group bg-gray-100">
            <img src="{{ $heroSideBottomBanner->image_url }}" alt="{{ $heroSideBottomBanner->title ?? 'Featured Banner' }}" width="760" height="340" loading="lazy" decoding="async" class="w-full h-auto max-h-[340px] object-cover group-hover:scale-[1.02] transition-transform duration-300"/>
          </a>
        @endif
      </div>
    </section>
  @endif

  <!-- ========================================== -->
  <!-- 5. TOP SELLING PRODUCTS CAROUSEL           -->
  <!-- ========================================== -->
  @if(isset($popularProducts) && $popularProducts->isNotEmpty())
    <section class="max-w-robe mx-auto px-4 lg:px-5 pt-11 lg:pt-14">
      <div class="robe-section-heading-wrap">
        <h2 class="robe-section-heading">{{ $popularTitle ?? 'Top Selling Products' }}</h2>
      </div>

      <div class="relative">
        <button type="button" onclick="scrollRobeTrack('top-selling-track', -1)" aria-label="Previous Top Selling" class="robe-carousel-btn hidden sm:flex absolute -left-3 lg:-left-4 top-[42%] -translate-y-1/2 z-10">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        </button>

        <div id="top-selling-track" class="flex gap-3 sm:gap-4 overflow-x-auto snap-x snap-mandatory scroll-smooth no-scrollbar py-1">
          @foreach($popularProducts as $prod)
            <div class="snap-start shrink-0 w-[47.5%] sm:w-[31.5%] lg:w-[23.8%]">
              @include('frontend.layouts.includes.product-card', ['item' => $prod])
            </div>
          @endforeach
        </div>

        <button type="button" onclick="scrollRobeTrack('top-selling-track', 1)" aria-label="Next Top Selling" class="robe-carousel-btn hidden sm:flex absolute -right-3 lg:-right-4 top-[42%] -translate-y-1/2 z-10">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </button>
      </div>
    </section>
  @endif

  <!-- ========================================== -->
  <!-- 6. PROMOTIONAL BANNER ROW #2               -->
  <!-- ========================================== -->
  @if(isset($middleBanners) && $middleBanners->isNotEmpty())
    <section class="max-w-robe mx-auto px-4 lg:px-5 pt-10 lg:pt-12">
      <div class="grid grid-cols-1 {{ $middleBanners->count() > 1 ? 'md:grid-cols-2' : '' }} gap-4 lg:gap-5">
        @foreach($middleBanners->take(2) as $mb)
          <a href="{{ $mb->link ?: route('frontend.categories') }}" class="block overflow-hidden rounded-[4px] group bg-gray-100">
            <img src="{{ $mb->image_url }}" alt="{{ $mb->title ?? 'Collection Banner' }}" width="760" height="340" loading="lazy" decoding="async" class="w-full h-auto max-h-[340px] object-cover group-hover:scale-[1.02] transition-transform duration-300"/>
          </a>
        @endforeach
      </div>
    </section>
  @endif

  <!-- ========================================== -->
  <!-- 7. CUSTOM HOMEPAGE SECTIONS (Admin Managed)-->
  <!-- ========================================== -->
  @if(isset($customHomepageSections) && $customHomepageSections->isNotEmpty())
    @foreach($customHomepageSections as $cSec)
      @if($cSec->products && $cSec->products->isNotEmpty())
        <section class="max-w-robe mx-auto px-4 lg:px-5 pt-11 lg:pt-14">
          <div class="flex items-center justify-between mb-5">
            <h2 class="text-[19px] sm:text-[22px] font-semibold text-[#111111]">{{ $cSec->name }}</h2>
            <a href="{{ route('frontend.categories') }}" class="text-[13px] font-medium text-gray-600 hover:text-robe-orange transition-colors">View All →</a>
          </div>
          <div class="relative">
            <button type="button" onclick="scrollRobeTrack('custom-sec-{{ $cSec->id }}', -1)" aria-label="Previous" class="robe-carousel-btn hidden sm:flex absolute -left-3 lg:-left-4 top-[42%] -translate-y-1/2 z-10">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <div id="custom-sec-{{ $cSec->id }}" class="flex gap-3 sm:gap-4 overflow-x-auto snap-x snap-mandatory scroll-smooth no-scrollbar py-1">
              @foreach($cSec->products as $prod)
                <div class="snap-start shrink-0 w-[47.5%] sm:w-[31.5%] lg:w-[23.8%]">
                  @include('frontend.layouts.includes.product-card', ['item' => $prod])
                </div>
              @endforeach
            </div>
            <button type="button" onclick="scrollRobeTrack('custom-sec-{{ $cSec->id }}', 1)" aria-label="Next" class="robe-carousel-btn hidden sm:flex absolute -right-3 lg:-right-4 top-[42%] -translate-y-1/2 z-10">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </button>
          </div>
        </section>
      @endif
    @endforeach
  @endif

  <!-- ========================================== -->
  <!-- 8. CATEGORY-BY-CATEGORY PRODUCT CAROUSELS  -->
  <!--    (Exact Robe.com.bd Vertical Showcase)   -->
  <!-- ========================================== -->
  @if(isset($categorySections) && $categorySections->isNotEmpty())
    @foreach($categorySections as $catSec)
      <section class="max-w-robe mx-auto px-4 lg:px-5 pt-11 lg:pt-14">
        <div class="flex items-center justify-between mb-5">
          <h2 class="text-[19px] sm:text-[22px] font-semibold text-[#111111]">
            <a href="{{ route('frontend.category', $catSec['slug']) }}" class="hover:text-robe-orange transition-colors">
              {{ $catSec['name'] }}
            </a>
          </h2>
          <a href="{{ route('frontend.category', $catSec['slug']) }}" class="text-[13px] font-medium text-gray-700 hover:text-robe-orange transition-colors">
            View All →
          </a>
        </div>

        <div class="relative">
          <button type="button" onclick="scrollRobeTrack('cat-sec-{{ $catSec['id'] }}', -1)" aria-label="Previous {{ $catSec['name'] }}" class="robe-carousel-btn hidden sm:flex absolute -left-3 lg:-left-4 top-[42%] -translate-y-1/2 z-10">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
          </button>

          <div id="cat-sec-{{ $catSec['id'] }}" class="flex gap-3 sm:gap-4 overflow-x-auto snap-x snap-mandatory scroll-smooth no-scrollbar py-1">
            @foreach($catSec['products'] as $prod)
              <div class="snap-start shrink-0 w-[47.5%] sm:w-[31.5%] lg:w-[23.8%]">
                @include('frontend.layouts.includes.product-card', ['item' => $prod])
              </div>
            @endforeach
          </div>

          <button type="button" onclick="scrollRobeTrack('cat-sec-{{ $catSec['id'] }}', 1)" aria-label="Next {{ $catSec['name'] }}" class="robe-carousel-btn hidden sm:flex absolute -right-3 lg:-right-4 top-[42%] -translate-y-1/2 z-10">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
          </button>
        </div>
      </section>
    @endforeach
  @endif
@endsection

@push('scripts')
<script>
  // Hero Banner Slider Controller
  (function () {
    const track = document.getElementById('robe-hero-track');
    if (!track) return;
    const slidesCount = track.children.length;
    if (slidesCount <= 1) return;

    let currentIndex = 0;
    let autoTimer = null;

    function updateDots() {
      document.querySelectorAll('#robe-hero-dots .hero-dot').forEach((dot, i) => {
        if (i === currentIndex) {
          dot.className = 'hero-dot h-2.5 w-6 rounded-full transition-all cursor-pointer bg-black';
        } else {
          dot.className = 'hero-dot w-2.5 h-2.5 rounded-full transition-all cursor-pointer bg-white/80 border border-black/30';
        }
      });
    }

    window.heroSlideTo = function (idx) {
      currentIndex = (idx + slidesCount) % slidesCount;
      track.style.transform = `translateX(-${currentIndex * 100}%)`;
      updateDots();
    };

    window.heroSlideStep = function (delta) {
      window.heroSlideTo(currentIndex + delta);
      resetAuto();
    };

    function resetAuto() {
      if (autoTimer) clearInterval(autoTimer);
      autoTimer = setInterval(() => window.heroSlideTo(currentIndex + 1), 5000);
    }

    resetAuto();
  })();
</script>
@endpush
