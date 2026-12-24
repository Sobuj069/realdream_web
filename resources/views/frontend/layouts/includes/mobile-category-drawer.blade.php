{{-- Mobile Left Slide-Over Category Drawer (Exact Robe Style) --}}
<div id="mobile-category-overlay" class="fixed inset-0 z-[110] bg-black/55 hidden transition-opacity" onclick="closeMobileCategoryDrawer()"></div>

<aside id="mobile-category-drawer" class="fixed top-0 left-0 bottom-0 z-[111] w-[82%] max-w-[320px] bg-white shadow-2xl -translate-x-full transition-transform duration-300 ease-in-out flex flex-col">
  <!-- Top Brand Square & Close Button -->
  <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between bg-white">
    <a href="{{ url('/') }}" class="inline-flex items-center justify-center bg-black text-white px-3.5 py-2.5 rounded-[2px]">
      @if(!empty($siteLogo))
        <img src="{{ $siteLogo }}" alt="{{ $siteName ?? 'Real Dream' }}" class="h-7 w-auto object-contain"/>
      @else
        <span class="font-display font-extrabold text-[14px] tracking-[0.18em] uppercase">{{ strtoupper($siteName ?? 'REAL DREAM') }}</span>
      @endif
    </a>
    <button type="button" onclick="closeMobileCategoryDrawer()" aria-label="Close Menu" class="w-9 h-9 bg-white border border-gray-200 shadow-sm rounded flex items-center justify-center text-black hover:bg-gray-100 transition-colors cursor-pointer">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
      </svg>
    </button>
  </div>

  <!-- Category Accordion List -->
  <div class="flex-1 overflow-y-auto divide-y divide-gray-100">
    @if(isset($navCategories) && count($navCategories) > 0)
      @foreach($navCategories as $idx => $cat)
        @php
          $hasSubs = !empty($cat['subcategories']) && count($cat['subcategories']) > 0;
        @endphp
        <div>
          <div class="flex items-center justify-between px-5 py-3.5">
            <a href="{{ $cat['view_all_url'] ?? route('frontend.category', $cat['slug']) }}"
               class="text-[13px] font-medium uppercase tracking-wide text-[#111111] hover:text-robe-orange flex-1">
              {{ $cat['name'] }}
            </a>
            @if($hasSubs)
              <button type="button" onclick="toggleMobileSubcat('mob-sub-{{ $idx }}', this)" aria-label="Expand {{ $cat['name'] }}" class="w-8 h-8 flex items-center justify-center text-gray-500 hover:text-black cursor-pointer">
                <svg class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                </svg>
              </button>
            @endif
          </div>

          @if($hasSubs)
            <div id="mob-sub-{{ $idx }}" class="hidden bg-gray-50 px-5 py-2.5 space-y-2 border-t border-gray-100">
              @foreach($cat['subcategories'] as $sub)
                <div>
                  <a href="{{ $sub['url'] ?? route('frontend.subcategory', [$cat['slug'], $sub['slug']]) }}"
                     class="block py-1 text-[12.5px] {{ !empty($sub['child_categories']) ? 'font-semibold text-[#111111]' : 'text-gray-600' }} hover:text-robe-orange">
                    {{ $sub['name'] }}
                  </a>
                  @if(!empty($sub['child_categories']) && count($sub['child_categories']) > 0)
                    <div class="pl-3.5 border-l border-gray-200 space-y-1 mt-1 mb-1.5">
                      @foreach($sub['child_categories'] as $child)
                        <a href="{{ $child['url'] ?? route('frontend.child-category', [$cat['slug'], $sub['slug'], $child['slug']]) }}"
                           class="block py-0.5 text-[12px] text-gray-500 hover:text-robe-orange">
                          {{ $child['name'] }}
                        </a>
                      @endforeach
                    </div>
                  @endif
                </div>
              @endforeach
            </div>
          @endif
        </div>
      @endforeach
    @endif

    <div>
      <a href="{{ route('frontend.categories') }}" class="block px-5 py-3.5 text-[13px] font-medium uppercase tracking-wide text-[#111111] hover:text-robe-orange">
        SHOP ALL
      </a>
    </div>
    <div>
      <a href="{{ route('frontend.search', ['sort' => 'latest']) }}" class="block px-5 py-3.5 text-[13px] font-semibold uppercase tracking-wide text-robe-orange">
        OFFER
      </a>
    </div>
  </div>
</aside>

<script>
  function openMobileCategoryDrawer() {
    const drawer = document.getElementById('mobile-category-drawer');
    const overlay = document.getElementById('mobile-category-overlay');
    if (drawer && overlay) {
      drawer.classList.remove('-translate-x-full');
      overlay.classList.remove('hidden');
      document.body.style.overflow = 'hidden';
    }
  }
  function closeMobileCategoryDrawer() {
    const drawer = document.getElementById('mobile-category-drawer');
    const overlay = document.getElementById('mobile-category-overlay');
    if (drawer && overlay) {
      drawer.classList.add('-translate-x-full');
      overlay.classList.add('hidden');
      document.body.style.overflow = '';
    }
  }
  function toggleMobileSubcat(id, btn) {
    const el = document.getElementById(id);
    if (!el) return;
    el.classList.toggle('hidden');
    const svg = btn.querySelector('svg');
    if (svg) svg.classList.toggle('rotate-180');
  }
</script>
