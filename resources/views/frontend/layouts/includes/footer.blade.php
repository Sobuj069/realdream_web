{{-- Exact Robe-Style Pure Black Footer --}}
<footer class="w-full bg-black text-white pt-12 pb-10 mt-14 relative overflow-hidden">
  <div class="max-w-robe mx-auto px-5">

    <!-- Upper Grid: Contact | Our Showrooms | Quick Links | Policy -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-10 pb-10">

      <!-- Col 1: Logo + Phone + Email (3 cols) -->
      <div class="lg:col-span-3 space-y-6">
        <a href="{{ url('/') }}" class="inline-block">
          @if(!empty($siteLogo))
            <img src="{{ $siteLogo }}" alt="{{ $siteName ?? 'Real Dream' }}" class="h-12 w-auto max-w-[150px] object-contain"/>
          @else
            <div class="flex flex-col leading-none">
              <span class="font-display font-extrabold text-[22px] tracking-[0.22em] text-white uppercase">{{ strtoupper($siteName ?? 'REAL DREAM') }}</span>
              <span class="text-[8.5px] tracking-[0.35em] text-gray-400 uppercase mt-1">{{ strtoupper($siteTagline ?? 'EXCLUSIVE COLLECTION') }}</span>
            </div>
          @endif
        </a>

        <div class="space-y-4 text-[13px]">
          <!-- Phone -->
          <div class="flex items-start gap-3">
            <svg class="w-4 h-4 text-gray-300 mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/>
            </svg>
            <div>
              <p class="font-semibold text-white mb-0.5">Phone Number</p>
              <a href="tel:{{ $whatsappDigits ?? '8801700000000' }}" class="text-gray-300 hover:text-robe-orange transition-colors block">
                {{ $sitePhoneFormatted ?? '01700000000' }}
              </a>
            </div>
          </div>

          <!-- Email -->
          <div class="flex items-start gap-3">
            <svg class="w-4 h-4 text-gray-300 mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
              <polyline points="22,6 12,13 2,6"/>
            </svg>
            <div>
              <p class="font-semibold text-white mb-0.5">Email Address</p>
              <a href="mailto:{{ $siteEmail ?? 'info@realdream.com.bd' }}" class="text-gray-300 hover:text-robe-orange transition-colors block break-all">
                {{ $siteEmail ?? 'info@realdream.com.bd' }}
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- Col 2: OUR SHOWROOMS (4 cols) -->
      <div class="lg:col-span-4 space-y-4">
        <h2 class="text-[13px] font-bold uppercase tracking-wider text-white">{{ $showroomsTitle ?? 'OUR SHOWROOMS' }}</h2>
        <div class="space-y-4 text-[12.5px]">
          @if(isset($physicalStores) && $physicalStores->isNotEmpty())
            @foreach($physicalStores as $store)
              @php
                $storePhoneDigits = !empty($store->phone) ? preg_replace('/[^0-9+]/', '', $store->phone) : '';
              @endphp
              <div class="flex items-start gap-2.5">
                <svg class="w-4 h-4 text-robe-orange mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/>
                  <circle cx="12" cy="10" r="3"/>
                </svg>
                <div>
                  @if(!empty($store->name))
                    <p class="font-semibold text-white">
                      @if(!empty($store->map_url))
                        <a href="{{ $store->map_url }}" target="_blank" rel="noopener noreferrer" class="hover:text-robe-orange transition-colors">{{ $store->name }}</a>
                      @else
                        {{ $store->name }}
                      @endif
                    </p>
                  @endif
                  @if(!empty($store->address))
                    <p class="text-gray-400 leading-relaxed mt-0.5">
                      @if(!empty($store->map_url))
                        <a href="{{ $store->map_url }}" target="_blank" rel="noopener noreferrer" class="hover:text-robe-orange transition-colors">{{ $store->address }}</a>
                      @else
                        {{ $store->address }}
                      @endif
                    </p>
                  @endif
                  @if(!empty($store->phone))
                    <a href="tel:{{ $storePhoneDigits }}" class="text-gray-300 hover:text-robe-orange transition-colors text-[11.5px] mt-0.5 inline-block">{{ $store->phone }}</a>
                  @endif
                </div>
              </div>
            @endforeach
          @else
            <div class="flex items-start gap-2.5">
              <svg class="w-4 h-4 text-robe-orange mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/>
                <circle cx="12" cy="10" r="3"/>
              </svg>
              <div>
                <p class="font-semibold text-white">{{ $siteName ?? 'Real Dream' }} Main Showroom</p>
                <p class="text-gray-400 leading-relaxed mt-0.5">{{ $siteAddress ?? 'Dhaka, Bangladesh' }}</p>
              </div>
            </div>
          @endif
        </div>
      </div>

      <!-- Col 3: QUICK LINKS (3 cols) -->
      <div class="lg:col-span-3 space-y-4">
        <h2 class="text-[13px] font-bold uppercase tracking-wider text-white">QUICK LINKS</h2>
        <ul class="space-y-2.5 text-[13px] text-gray-300">
          <li><a href="{{ url('/') }}" class="hover:text-robe-orange transition-colors">Home</a></li>
          <li><a href="{{ route('frontend.categories') }}" class="hover:text-robe-orange transition-colors">All Products</a></li>
          <li><a href="{{ route('frontend.search', ['sort' => 'latest']) }}" class="hover:text-robe-orange transition-colors">New Arrivals</a></li>
          <li><a href="{{ route('frontend.wishlist') }}" class="hover:text-robe-orange transition-colors">Wishlist</a></li>
          <li><a href="{{ route('frontend.cart') }}" class="hover:text-robe-orange transition-colors">Shopping Cart</a></li>
          <li><a href="{{ route('frontend.checkout') }}" class="hover:text-robe-orange transition-colors">Checkout</a></li>
          <li><a href="{{ auth('customer')->check() ? route('customer.account') : route('customer.login') }}" class="hover:text-robe-orange transition-colors">{{ auth('customer')->check() ? 'My Account' : 'Customer Login' }}</a></li>
        </ul>
      </div>

      <!-- Col 4: POLICY (2 cols) -->
      <div class="lg:col-span-2 space-y-4">
        <h2 class="text-[13px] font-bold uppercase tracking-wider text-white">POLICY</h2>
        <ul class="space-y-2.5 text-[13px] text-gray-300">
          <li><a href="{{ route('frontend.warranty-terms') }}" class="hover:text-robe-orange transition-colors">Return Policy</a></li>
          <li><a href="{{ route('frontend.privacy-policy') }}" class="hover:text-robe-orange transition-colors">Privacy Policy</a></li>
          <li><a href="{{ route('frontend.terms-of-service') }}" class="hover:text-robe-orange transition-colors">Terms & Conditions</a></li>
          <li><a href="{{ route('frontend.sitemap') }}" class="hover:text-robe-orange transition-colors">Site Map</a></li>
        </ul>
      </div>
    </div>

    <!-- Middle Social & Copyright Bar -->
    <div class="py-6 border-y border-white/15 flex flex-col md:flex-row items-center justify-between gap-4">
      <div class="text-[12.5px] text-gray-400">
        &copy; {{ $siteName ?? 'Real Dream' }} {{ date('Y') }} All rights reserved
      </div>

      <div class="text-[12.5px] text-gray-300">
        Powered by <span class="text-[#FF7A45] font-semibold">{{ $siteName ?? 'Real Dream' }}</span>
      </div>

      <div class="flex items-center gap-3">
        <!-- Green WhatsApp Pill Button -->
        <a href="https://wa.me/{{ $whatsappDigits ?? '8801700000000' }}?text={{ urlencode('Hello! I would like to inquire about products at ' . ($siteName ?? 'Real Dream')) }}"
           target="_blank" rel="noopener noreferrer"
           class="inline-flex items-center gap-2 bg-robe-whatsapp hover:bg-[#0d6331] text-white text-[13px] font-semibold px-5 py-2 rounded-full transition-colors">
          <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
            <path d="M17.472 14.382c-.301-.15-1.78-.878-2.056-.978-.275-.1-.476-.15-.676.15-.2.301-.776.978-.952 1.179-.175.2-.351.226-.652.075-.301-.15-1.27-.468-2.42-1.493-.894-.798-1.498-1.784-1.674-2.085-.175-.301-.019-.464.132-.614.136-.135.301-.351.452-.527.15-.175.2-.301.3-.501.1-.2.05-.376-.025-.526-.075-.15-.676-1.63-1.002-2.233-.25-.6-.5-.526-.676-.526-.175 0-.376-.025-.576-.025-.2 0-.526.075-.802.376-.276.301-1.053 1.028-1.053 2.508 0 1.48 1.078 2.909 1.229 3.11.15.2 2.122 3.24 5.141 4.544.718.31 1.279.496 1.716.635.721.23 1.377.197 1.896.12.578-.087 1.78-.727 2.03-1.43.25-.702.25-1.303.175-1.43-.075-.125-.276-.2-.576-.35zM12.04 21.78c-1.74 0-3.41-.46-4.88-1.33l-.35-.21-3.63.95.97-3.54-.23-.37a9.78 9.78 0 0 1-1.5-5.24c0-5.43 4.42-9.85 9.85-9.85 2.63 0 5.1 1.02 6.96 2.88a9.8 9.8 0 0 1 2.88 6.97c0 5.43-4.42 9.84-9.85 9.84zm0-17.84a7.99 7.99 0 0 0-8 8c0 1.58.46 3.1 1.33 4.41l.21.32-.57 2.08 2.13-.56.31.18c1.28.76 2.76 1.17 4.29 1.17 4.41 0 8-3.59 8-8s-3.59-8-8-8z"/>
          </svg>
          <span>WhatsApp</span>
        </a>

        <!-- Circular Outline Social Icons (Dynamic from Storefront Settings) -->
        @if(!empty($socialFacebook))
          <a href="{{ $socialFacebook }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="w-9 h-9 rounded-full border border-white/25 hover:border-white flex items-center justify-center text-gray-300 hover:text-white transition-colors">
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
          </a>
        @endif
        @if(!empty($socialInstagram))
          <a href="{{ $socialInstagram }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="w-9 h-9 rounded-full border border-white/25 hover:border-white flex items-center justify-center text-gray-300 hover:text-white transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1"/></svg>
          </a>
        @endif
        @if(!empty($socialYoutube))
          <a href="{{ $socialYoutube }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube" class="w-9 h-9 rounded-full border border-white/25 hover:border-white flex items-center justify-center text-gray-300 hover:text-white transition-colors">
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M23.5 6.2a3 3 0 00-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 00.5 6.2 31.4 31.4 0 000 12a31.4 31.4 0 00.5 5.8 3 3 0 002.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 002.1-2.1c.5-1.9.5-5.8.5-5.8s0-3.9-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg>
          </a>
        @endif
      </div>
    </div>

    <!-- Bottom Multi-Column Category Sitemap Directory -->
    @if(isset($navCategories) && count($navCategories) > 0)
      <div class="pt-8 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-6 text-[12px]">
        @foreach(array_slice($navCategories, 0, (int)($footerCategoryLimit ?? 10)) as $fCat)
          <div>
            <a href="{{ $fCat['view_all_url'] ?? route('frontend.category', $fCat['slug']) }}" class="block font-bold uppercase tracking-wider text-white hover:text-robe-orange mb-2.5 transition-colors">
              {{ $fCat['name'] }}
            </a>
            @if(!empty($fCat['subcategories']))
              <ul class="space-y-1.5 text-gray-400">
                @foreach(array_slice($fCat['subcategories'], 0, 6) as $fSub)
                  <li>
                    <a href="{{ $fSub['url'] ?? route('frontend.subcategory', [$fCat['slug'], $fSub['slug']]) }}" class="hover:text-white transition-colors">
                      {{ $fSub['name'] }}
                    </a>
                  </li>
                @endforeach
              </ul>
            @endif
          </div>
        @endforeach
      </div>
    @endif
  </div>
</footer>

<!-- ========================================== -->
<!-- BOTTOM-RIGHT EXPANDABLE CHAT FAB (Robe)    -->
<!-- ========================================== -->
<div id="robe-chat-fab" class="fixed bottom-[76px] lg:bottom-6 right-5 z-50 flex flex-col items-end gap-2.5">
  <!-- Expandable Quick Contact Buttons -->
  <div id="robe-chat-actions" class="hidden flex-col items-center gap-2.5">
    <a href="https://wa.me/{{ $whatsappDigits ?? '8801700000000' }}?text={{ urlencode('Hello ' . ($siteName ?? 'Real Dream') . '!') }}"
       target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"
       class="w-11 h-11 rounded-full bg-robe-whatsapp text-white shadow-robe-float flex items-center justify-center hover:scale-105 transition-transform">
      <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.301-.15-1.78-.878-2.056-.978-.275-.1-.476-.15-.676.15-.2.301-.776.978-.952 1.179-.175.2-.351.226-.652.075-.301-.15-1.27-.468-2.42-1.493-.894-.798-1.498-1.784-1.674-2.085-.175-.301-.019-.464.132-.614.136-.135.301-.351.452-.527.15-.175.2-.301.3-.501.1-.2.05-.376-.025-.526-.075-.15-.676-1.63-1.002-2.233-.25-.6-.5-.526-.676-.526-.175 0-.376-.025-.576-.025-.2 0-.526.075-.802.376-.276.301-1.053 1.028-1.053 2.508 0 1.48 1.078 2.909 1.229 3.11.15.2 2.122 3.24 5.141 4.544.718.31 1.279.496 1.716.635.721.23 1.377.197 1.896.12.578-.087 1.78-.727 2.03-1.43.25-.702.25-1.303.175-1.43-.075-.125-.276-.2-.576-.35zM12.04 21.78c-1.74 0-3.41-.46-4.88-1.33l-.35-.21-3.63.95.97-3.54-.23-.37a9.78 9.78 0 0 1-1.5-5.24c0-5.43 4.42-9.85 9.85-9.85 2.63 0 5.1 1.02 6.96 2.88a9.8 9.8 0 0 1 2.88 6.97c0 5.43-4.42 9.84-9.85 9.84zm0-17.84a7.99 7.99 0 0 0-8 8c0 1.58.46 3.1 1.33 4.41l.21.32-.57 2.08 2.13-.56.31.18c1.28.76 2.76 1.17 4.29 1.17 4.41 0 8-3.59 8-8s-3.59-8-8-8z"/></svg>
    </a>
    <a href="tel:{{ $whatsappDigits ?? '8801700000000' }}" aria-label="Call Us"
       class="w-11 h-11 rounded-full bg-emerald-600 text-white shadow-robe-float flex items-center justify-center hover:scale-105 transition-transform">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/></svg>
    </a>
  </div>

  <!-- Main Circular Black Chat Toggle -->
  <button type="button" id="robe-chat-toggle" onclick="toggleRobeChatFab()" aria-label="Contact Support"
          class="w-12 h-12 rounded-full bg-black text-white border border-[#4d4d4d] shadow-robe-float flex items-center justify-center hover:scale-105 transition-all cursor-pointer">
    <svg id="robe-chat-icon-open" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
      <path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-2 10H6v-2h12v2zm0-3H6V7h12v2z"/>
    </svg>
    <svg id="robe-chat-icon-close" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
    </svg>
  </button>
</div>
