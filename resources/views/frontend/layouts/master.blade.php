<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover"/>
  <meta name="csrf-token" content="{{ csrf_token() }}"/>
  <meta name="description" content="@yield('meta_description', ($siteName ?? 'Real Dream') . ' - Online Shopping in Bangladesh')"/>
  <title>@yield('title', ($siteName ?? 'Real Dream') . ' | Online Shopping in Bangladesh')</title>

  @if(!empty($siteFavicon))
    <link rel="shortcut icon" href="{{ $siteFavicon }}"/>
    <link rel="icon" type="image/png" href="{{ $siteFavicon }}"/>
  @endif

  @include('frontend.layouts.includes.datalayer-head')
  @include('frontend.layouts.includes.meta-pixel')

  @stack('preload')

  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@500;600;700&display=swap" onload="this.onload=null;this.rel='stylesheet'"/>
  <noscript><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet"/></noscript>

  @php
    $themeCssPath = public_path('frontend/css/theme.min.css');
    $themeCssInline = is_file($themeCssPath) ? @file_get_contents($themeCssPath) : '';
    $appJsVer = @filemtime(public_path('frontend/js/app-core.min.js')) ?: '1';
  @endphp
  @if($themeCssInline)
    <style>{!! $themeCssInline !!}</style>
  @else
    <link rel="stylesheet" href="{{ asset('frontend/css/theme.min.css') }}?v={{ @filemtime($themeCssPath) ?: '1' }}"/>
  @endif
  @stack('styles')
</head>

<body class="bg-white text-black font-sans antialiased min-h-screen flex flex-col selection:bg-black selection:text-white">
  @include('frontend.layouts.includes.datalayer-body')

  <!-- Toast Notification Container -->
  <div id="toast-container" class="fixed top-4 right-4 z-[9999] flex flex-col gap-2 pointer-events-none"></div>

  <!-- ========================================== -->
  <!-- 1. MOBILE HEADER (< lg) - Exact Robe Style -->
  <!-- ========================================== -->
  <header class="lg:hidden sticky top-0 z-50 bg-black text-white w-full">
    <div class="h-[60px] px-3 flex items-center justify-between gap-2.5">
      <!-- Hamburger Menu Trigger -->
      <button type="button" aria-label="Open Menu" onclick="openMobileCategoryDrawer()" class="w-9 h-9 flex items-center justify-center text-white shrink-0">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
      </button>

      <!-- Rounded Pill Search Bar with Orange Circle Submit -->
      <div class="flex-1 relative" id="mobile-search-container">
        <form action="{{ route('frontend.search') }}" method="GET" class="relative flex items-center bg-[#3a3a3a] rounded-full h-10 pl-4 pr-1">
          <input
            id="mobile-search-input"
            name="q"
            type="search"
            aria-label="Search Product"
            value="{{ request('q') ?? '' }}"
            autocomplete="off"
            placeholder="Search Product"
            class="w-full bg-transparent text-[13px] text-white placeholder:text-gray-300 focus:outline-none pr-9"
          />
          <button type="submit" aria-label="Search" class="w-8 h-8 rounded-full bg-robe-orange hover:bg-robe-orange-hover text-white flex items-center justify-center shrink-0 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
              <circle cx="11" cy="11" r="7"/>
              <path stroke-linecap="round" d="M20 20l-3.5-3.5"/>
            </svg>
          </button>
        </form>
        <!-- Mobile Instant Search Results -->
        <div id="mobile-search-results" class="hidden fixed left-3 right-3 top-[64px] bg-white text-black rounded-md shadow-robe-dropdown border border-gray-200 z-[80] max-h-[70vh] overflow-y-auto"></div>
      </div>

      <!-- Circular Cart Button with Orange Count Badge -->
      <button type="button" aria-label="Cart" onclick="toggleCartDrawer()" class="relative w-10 h-10 rounded-full bg-[#1f1f1f] border border-white/15 flex items-center justify-center text-white shrink-0">
        <svg class="w-[19px] h-[19px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
          <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
          <path stroke-linecap="round" stroke-linejoin="round" d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/>
        </svg>
        <span id="mobile-cart-badge" class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 bg-robe-orange text-white text-[10px] font-bold rounded-full flex items-center justify-center leading-none">0</span>
      </button>
    </div>
  </header>

  <!-- ========================================== -->
  <!-- 2. DESKTOP HEADER (>= lg) - Exact Robe Style -->
  <!-- ========================================== -->
  <header class="hidden lg:block w-full z-50 bg-white">
    <!-- Tier 1: Pure Black Utility Bar -->
    <div class="bg-black text-white w-full">
      <div class="max-w-robe mx-auto px-5 h-[80px] flex items-center justify-between gap-8">
        <!-- Brand Logo -->
        <a href="{{ url('/') }}" class="flex items-center shrink-0 group">
          @if(!empty($siteLogo))
            <img src="{{ $siteLogo }}" alt="{{ $siteName ?? 'Real Dream' }}" class="h-11 w-auto max-w-[160px] object-contain"/>
          @else
            <div class="flex flex-col items-center leading-none select-none">
              <span class="font-display font-extrabold text-[22px] tracking-[0.22em] text-white uppercase">{{ strtoupper($siteName ?? 'REAL DREAM') }}</span>
              <span class="text-[8px] tracking-[0.38em] text-gray-400 uppercase mt-1">{{ strtoupper($siteTagline ?? 'EXCLUSIVE COLLECTION') }}</span>
            </div>
          @endif
        </a>

        <!-- Center Pill Search Bar -->
        <div class="flex-1 max-w-[640px] relative" id="desktop-search-container">
          <form action="{{ route('frontend.search') }}" method="GET" class="relative flex items-center bg-[#3a3a3a] rounded-full h-[44px] px-5 border border-transparent focus-within:border-white/30 transition-colors">
            <input
              id="desktop-search-input"
              name="q"
              type="search"
              aria-label="Search Product"
              value="{{ request('q') ?? '' }}"
              autocomplete="off"
              placeholder="Search Product"
              class="w-full bg-transparent text-[14px] text-white placeholder:text-gray-300 focus:outline-none pr-8"
            />
            <button type="submit" aria-label="Search Products" class="text-gray-200 hover:text-white transition-colors shrink-0">
              <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="7"/>
                <path stroke-linecap="round" d="M20 20l-3.5-3.5"/>
              </svg>
            </button>
          </form>

          <!-- Desktop Instant Search Dropdown -->
          <div id="desktop-search-results" class="hidden absolute left-0 right-0 top-full mt-2 bg-white text-black rounded-md shadow-robe-dropdown border border-gray-200 z-[90] max-h-[460px] overflow-y-auto"></div>
        </div>

        <!-- Right Utility Controls: Cart Pill + Account + Wishlist -->
        <div class="flex items-center gap-3.5 shrink-0">
          <!-- Cart Pill Box -->
          <button type="button" onclick="toggleCartDrawer()" class="flex items-center gap-3 px-4 h-[42px] rounded-md border border-white/25 hover:border-white/60 bg-black text-white transition-colors cursor-pointer">
            <span id="desktop-cart-total" class="text-[13px] font-bold tracking-wide whitespace-nowrap">TK 0</span>
            <span class="relative inline-flex items-center justify-center">
              <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                <path d="M18 6h-2c0-2.21-1.79-4-4-4S8 3.79 8 6H6c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm-6-2c1.1 0 2 .9 2 2h-4c0-1.1.9-2 2-2z"/>
              </svg>
              <span id="desktop-cart-badge" class="absolute inset-0 flex items-center justify-center pt-1.5 text-[10px] font-extrabold text-black leading-none">0</span>
            </span>
          </button>

          <!-- Circular Account Icon (Customer Auth ONLY - never Admin Login) -->
          @php $customerLoggedIn = auth('customer')->check(); @endphp
          <a href="{{ $customerLoggedIn ? route('customer.account') : route('customer.login') }}" title="{{ $customerLoggedIn ? ('My Account (' . (auth('customer')->user()->name ?: 'Customer') . ')') : 'Customer Login' }}" aria-label="{{ $customerLoggedIn ? 'My Account' : 'Customer Login' }}" class="relative w-[42px] h-[42px] rounded-full bg-[#1e1e1e] hover:bg-[#2c2c2c] border border-white/10 flex items-center justify-center text-white transition-colors">
            <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
              <circle cx="12" cy="7" r="4"/>
            </svg>
            @if($customerLoggedIn)
              <span class="absolute top-0 right-0 w-2.5 h-2.5 bg-emerald-600 border border-black rounded-full" aria-hidden="true"></span>
            @endif
          </a>

          <!-- Circular Wishlist Icon with Orange Badge -->
          <a href="{{ route('frontend.wishlist') }}" title="Wishlist" class="relative w-[42px] h-[42px] rounded-full bg-[#1e1e1e] hover:bg-[#2c2c2c] border border-white/10 flex items-center justify-center text-white transition-colors">
            <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>
            </svg>
            <span id="desktop-wishlist-count" class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 bg-robe-orange text-white text-[10px] font-bold rounded-full flex items-center justify-center leading-none">0</span>
          </a>
        </div>
      </div>
    </div>

    <!-- Tier 2: Crisp White Centered Category Nav & Mega-Menu -->
    @include('frontend.layouts.includes.mega-menu')
  </header>

  <!-- Mobile Left Slide-Over Category Drawer -->
  @include('frontend.layouts.includes.mobile-category-drawer')

  <!-- ========================================== -->
  <!-- RIGHT-EDGE STICKY MINI-CART TAB (Desktop)  -->
  <!-- ========================================== -->
  <button
    type="button"
    onclick="toggleCartDrawer()"
    aria-label="Open Cart"
    class="hidden md:flex flex-col fixed right-0 top-1/2 -translate-y-1/2 z-40 w-[68px] bg-white shadow-robe-float border border-gray-200 border-r-0 overflow-hidden cursor-pointer hover:scale-[1.02] transition-transform"
  >
    <div class="w-full py-2.5 px-1 flex flex-col items-center justify-center bg-white text-black">
      <svg class="w-5 h-5 mb-1 text-black" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
        <line x1="3" y1="6" x2="21" y2="6"/>
        <path stroke-linecap="round" stroke-linejoin="round" d="M16 10a4 4 0 01-8 0"/>
      </svg>
      <span class="text-[11px] font-medium text-gray-800 whitespace-nowrap"><span id="sticky-cart-count">0</span> items</span>
    </div>
    <div class="w-full py-1.5 px-1 bg-black text-white text-[11px] font-bold text-center truncate" id="sticky-cart-total">
      TK 0
    </div>
  </button>

  <!-- ========================================== -->
  <!-- CART SLIDE-OVER DRAWER (Exact Robe Style)  -->
  <!-- ========================================== -->
  <div id="cart-drawer-overlay" class="fixed inset-0 z-[100] bg-black/50 hidden transition-opacity" onclick="toggleCartDrawer()"></div>
  <aside id="cart-drawer" class="fixed top-0 right-0 bottom-0 z-[101] w-full max-w-[400px] bg-white shadow-2xl flex flex-col translate-x-full transition-transform duration-300 ease-in-out">
    <!-- Drawer Header -->
    <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between bg-white">
      <div class="flex items-center gap-2.5 text-black">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
          <line x1="3" y1="6" x2="21" y2="6"/>
          <path stroke-linecap="round" stroke-linejoin="round" d="M16 10a4 4 0 01-8 0"/>
        </svg>
        <h3 class="text-[17px] font-semibold text-black"><span id="cart-drawer-count">0</span> Items</h3>
      </div>
      <button type="button" onclick="toggleCartDrawer()" aria-label="Close Cart" class="w-8 h-8 rounded hover:bg-gray-100 flex items-center justify-center text-gray-600 hover:text-black transition-colors cursor-pointer">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>
    </div>

    <!-- Drawer Items -->
    <div id="cart-drawer-items" class="flex-1 overflow-y-auto px-5 py-4 divide-y divide-gray-100">
      <!-- Populated dynamically -->
    </div>

    <!-- Drawer Footer -->
    <div id="cart-drawer-footer" class="px-5 py-4 border-t border-gray-200 bg-white space-y-3">
      <div class="flex items-center justify-between">
        <span class="text-[16px] font-semibold text-black">Sub Total</span>
        <span id="cart-drawer-subtotal" class="text-[18px] font-bold text-black">TK 0</span>
      </div>
      <p class="text-[12px] text-robe-muted font-medium">Shipping And Discount Calculated At Checkout</p>
      <a href="{{ route('frontend.checkout') }}" class="block w-full bg-black hover:bg-[#222222] text-white text-[14px] font-semibold py-3 rounded text-center transition-colors">
        Checkout
      </a>
      <div class="flex items-center justify-between pt-1">
        <a href="{{ route('frontend.cart') }}" class="text-[12px] font-medium text-gray-600 hover:text-black underline">View Cart Page</a>
        <button type="button" onclick="toggleCartDrawer()" class="text-[12px] font-medium text-gray-600 hover:text-black cursor-pointer">
          Or Continue Shopping →
        </button>
      </div>
    </div>
  </aside>

  <!-- ========================================== -->
  <!-- MAIN CONTENT                               -->
  <!-- ========================================== -->
  <main class="flex-1 w-full bg-white pb-20 lg:pb-0">
    @yield('content')
  </main>

  <!-- ========================================== -->
  <!-- MOBILE FIXED BOTTOM TAB BAR (Exact Robe)   -->
  <!-- ========================================== -->
  <nav aria-label="Mobile Bottom Navigation" class="lg:hidden fixed bottom-0 left-0 right-0 z-40 robe-mobile-nav border-t border-gray-200 pb-safe">
    <div class="grid grid-cols-5 items-center h-[60px] px-1">
      <!-- Home -->
      <a href="{{ url('/') }}" class="flex flex-col items-center justify-center gap-0.5 {{ request()->is('/') ? 'text-black font-semibold' : 'text-[#595959]' }}">
        <svg class="w-[21px] h-[21px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z"/>
        </svg>
        <span class="text-[10px]">Home</span>
      </a>

      <!-- Category -->
      <button type="button" onclick="openMobileCategoryDrawer()" aria-label="Open Categories" class="flex flex-col items-center justify-center gap-0.5 text-[#595959]">
        <svg class="w-[21px] h-[21px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
          <rect x="3" y="3" width="7" height="7" rx="1"/>
          <rect x="14" y="3" width="7" height="7" rx="1"/>
          <rect x="3" y="14" width="7" height="7" rx="1"/>
          <rect x="14" y="14" width="7" height="7" rx="1"/>
        </svg>
        <span class="text-[10px]">Category</span>
      </button>

      <!-- Center Black Brand Square Emblem -->
      <div class="flex items-center justify-center">
        <a href="{{ url('/') }}" class="w-[50px] h-[50px] bg-black text-white flex flex-col items-center justify-center rounded-[2px] shadow-sm overflow-hidden">
          @if(!empty($siteLogo))
            <img src="{{ $siteLogo }}" alt="{{ $siteName ?? 'Real Dream' }}" class="w-9 h-9 object-contain"/>
          @else
            <span class="font-display font-extrabold text-[15px] leading-none tracking-wider">RD</span>
            <span class="text-[6.5px] tracking-[0.12em] uppercase text-gray-300 mt-0.5 leading-none">REAL DREAM</span>
          @endif
        </a>
      </div>

      <!-- Wishlist -->
      <a href="{{ route('frontend.wishlist') }}" class="relative flex flex-col items-center justify-center gap-0.5 {{ request()->routeIs('frontend.wishlist') ? 'text-black font-semibold' : 'text-[#595959]' }}">
        <span class="relative">
          <svg class="w-[21px] h-[21px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>
          </svg>
          <span id="mobile-bottom-wishlist-badge" class="absolute -top-1.5 -right-2.5 min-w-[16px] h-[16px] px-1 bg-robe-orange text-white text-[9px] font-bold rounded-full flex items-center justify-center leading-none">0</span>
        </span>
        <span class="text-[10px]">Wishlist</span>
      </a>

      <!-- Sign In / Account (Customer Auth ONLY - never Admin Login) -->
      <a href="{{ auth('customer')->check() ? route('customer.account') : route('customer.login') }}" class="flex flex-col items-center justify-center gap-0.5 {{ request()->routeIs('customer.*') ? 'text-black font-semibold' : 'text-[#595959]' }}">
        <svg class="w-[21px] h-[21px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
          <circle cx="12" cy="12" r="9"/>
          <circle cx="12" cy="9" r="3"/>
          <path stroke-linecap="round" d="M6.5 19a6.5 6.5 0 0111 0"/>
        </svg>
        <span class="text-[10px]">{{ auth('customer')->check() ? 'Account' : 'Sign In' }}</span>
      </a>
    </div>
  </nav>

  <!-- ========================================== -->
  <!-- BLACK FOOTER (Exact Robe Style)            -->
  <!-- ========================================== -->
  @include('frontend.layouts.includes.footer')

  <!-- Global App Config -->
  <script>
    window.__APP_CONFIG = {
      siteName: @json($siteName ?? 'Real Dream'),
      searchLiveUrl: @json(route('frontend.search.live')),
      checkoutUrl: @json(route('frontend.checkout')),
      homeUrl: @json(url('/')),
      cartUrl: @json(route('frontend.cart'))
    };
  </script>
  <script src="{{ asset('frontend/js/app-core.min.js') }}?v={{ $appJsVer }}" defer></script>
  @stack('scripts')
</body>
</html>
