{{-- Desktop Tier-2 Centered Category Navigation with Multi-Column Mega-Menu (Robe Style) --}}
<nav class="w-full bg-white border-b border-gray-200 relative z-40" aria-label="Primary Categories">
  <div class="max-w-robe mx-auto px-5">
    <ul class="flex items-center justify-center flex-wrap gap-x-7 gap-y-1 min-h-[50px]">
      @if(isset($navCategories) && count($navCategories) > 0)
        @foreach(array_slice($navCategories, 0, (int)($navCategoryLimit ?? 8)) as $cat)
          @php
            $hasSubs = !empty($cat['subcategories']) && count($cat['subcategories']) > 0;
          @endphp
          <li class="group static py-3">
            <a href="{{ $cat['view_all_url'] ?? route('frontend.category', $cat['slug']) }}"
               class="text-[13px] font-medium tracking-[0.03em] text-[#111111] group-hover:text-robe-orange uppercase transition-colors inline-flex items-center gap-1">
              <span>{{ $cat['name'] }}</span>
            </a>

            @if($hasSubs)
              @php
                $hasAnyChildren = collect($cat['subcategories'])->contains(fn($s) => !empty($s['child_categories']) && count($s['child_categories']) > 0);
              @endphp
              <!-- Hover Mega-Menu Overlay (3-Level Robe Style: Category -> Sub Category -> Child Category) -->
              <div class="hidden group-hover:block absolute left-0 right-0 top-full bg-white/95 backdrop-blur-md border-t border-gray-100 shadow-robe-dropdown z-50">
                <div class="max-w-robe mx-auto px-8 py-7">
                  @if($hasAnyChildren)
                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6">
                      @foreach($cat['subcategories'] as $sub)
                        <div>
                          <a href="{{ $sub['url'] ?? route('frontend.subcategory', [$cat['slug'], $sub['slug']]) }}"
                             class="block text-[12px] font-bold uppercase tracking-wider text-black hover:text-robe-orange mb-2.5 pb-1.5 border-b border-gray-100 transition-colors">
                            {{ $sub['name'] }}
                          </a>
                          @if(!empty($sub['child_categories']) && count($sub['child_categories']) > 0)
                            <ul class="space-y-2">
                              @foreach($sub['child_categories'] as $child)
                                <li>
                                  <a href="{{ $child['url'] ?? route('frontend.child-category', [$cat['slug'], $sub['slug'], $child['slug']]) }}"
                                     class="text-[13px] text-gray-600 hover:text-robe-orange transition-colors block">
                                    {{ $child['name'] }}
                                  </a>
                                </li>
                              @endforeach
                            </ul>
                          @else
                            <a href="{{ $sub['url'] ?? route('frontend.subcategory', [$cat['slug'], $sub['slug']]) }}"
                               class="text-[12.5px] text-gray-500 hover:text-robe-orange transition-colors block">
                              View all {{ $sub['name'] }}
                            </a>
                          @endif
                        </div>
                      @endforeach
                    </div>
                    <div class="mt-6 pt-3.5 border-t border-gray-100 flex items-center justify-between">
                      <a href="{{ $cat['view_all_url'] ?? route('frontend.category', $cat['slug']) }}"
                         class="text-[12px] font-bold uppercase tracking-wider text-black hover:text-robe-orange transition-colors">
                        SHOP ALL {{ strtoupper($cat['name']) }} &rarr;
                      </a>
                    </div>
                  @else
                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6">
                      @foreach(array_chunk($cat['subcategories'], max(1, ceil(count($cat['subcategories']) / min(5, count($cat['subcategories']))))) as $colIndex => $subChunk)
                        <div>
                          @if($colIndex === 0)
                            <a href="{{ $cat['view_all_url'] ?? route('frontend.category', $cat['slug']) }}" class="block text-[12px] font-bold uppercase tracking-wider text-black hover:text-robe-orange mb-3">
                              ALL {{ strtoupper($cat['name']) }}
                            </a>
                          @endif
                          <ul class="space-y-2">
                            @foreach($subChunk as $sub)
                              <li>
                                <a href="{{ $sub['url'] ?? route('frontend.subcategory', [$cat['slug'], $sub['slug']]) }}"
                                   class="text-[13px] text-gray-600 hover:text-robe-orange transition-colors block">
                                  {{ $sub['name'] }}
                                </a>
                              </li>
                            @endforeach
                          </ul>
                        </div>
                      @endforeach
                    </div>
                  @endif
                </div>
              </div>
            @endif
          </li>
        @endforeach
      @endif

      <li class="py-3">
        <a href="{{ route('frontend.categories') }}" class="text-[13px] font-medium tracking-[0.03em] text-[#111111] hover:text-robe-orange uppercase transition-colors">
          SHOP ALL
        </a>
      </li>
      <li class="py-3">
        <a href="{{ route('frontend.search', ['sort' => 'latest']) }}" class="text-[13px] font-semibold tracking-[0.03em] text-robe-orange hover:text-black uppercase transition-colors">
          OFFER
        </a>
      </li>
    </ul>
  </div>
</nav>
