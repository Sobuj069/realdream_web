@if ($paginator->hasPages())
  <nav role="navigation" aria-label="Pagination" class="flex items-center justify-center gap-1.5 mt-10">
    {{-- Previous Page Link --}}
    @if ($paginator->onFirstPage())
      <span class="px-3 py-2 text-xs font-medium text-gray-300 border border-gray-200 rounded cursor-not-allowed">Prev</span>
    @else
      <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="px-3 py-2 text-xs font-medium text-black border border-gray-300 rounded hover:bg-black hover:text-white transition-colors">Prev</a>
    @endif

    {{-- Pagination Elements --}}
    @foreach ($elements as $element)
      @if (is_string($element))
        <span class="px-2.5 py-2 text-xs text-gray-400">{{ $element }}</span>
      @endif

      @if (is_array($element))
        @foreach ($element as $page => $url)
          @if ($page == $paginator->currentPage())
            <span aria-current="page" class="w-9 h-9 flex items-center justify-center text-xs font-bold bg-black text-white rounded">{{ $page }}</span>
          @else
            <a href="{{ $url }}" class="w-9 h-9 flex items-center justify-center text-xs font-medium text-gray-700 border border-gray-200 rounded hover:border-black hover:text-black transition-colors">{{ $page }}</a>
          @endif
        @endforeach
      @endif
    @endforeach

    {{-- Next Page Link --}}
    @if ($paginator->hasMorePages())
      <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="px-3 py-2 text-xs font-medium text-black border border-gray-300 rounded hover:bg-black hover:text-white transition-colors">Next</a>
    @else
      <span class="px-3 py-2 text-xs font-medium text-gray-300 border border-gray-200 rounded cursor-not-allowed">Next</span>
    @endif
  </nav>
@endif
