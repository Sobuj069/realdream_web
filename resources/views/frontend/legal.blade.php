@extends('frontend.layouts.master')

@section('title', $pageTitle . ' | ' . ($siteName ?? 'Real Dream'))
@section('meta_description', $metaDescription ?? ($pageTitle . ' - ' . ($siteName ?? 'Real Dream')))

@section('content')
<div class="max-w-robe mx-auto px-4 lg:px-5 pt-6 pb-16 w-full">

  <nav class="flex items-center gap-2 text-[12.5px] text-gray-500 mb-5">
    <a href="{{ url('/') }}" class="hover:text-robe-orange text-black font-medium">Home</a>
    <span>/</span>
    <span>{{ $pageTitle }}</span>
  </nav>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

    <!-- Left Policy Menu -->
    <aside class="lg:col-span-3 bg-white border border-gray-200 rounded-[4px] p-4 space-y-1.5">
      <h3 class="text-[12px] font-bold uppercase tracking-wider text-gray-500 px-3 pb-2 border-b border-gray-100 mb-2">Policies</h3>
      <a href="{{ route('frontend.privacy-policy') }}" class="block px-3 py-2 text-[13px] rounded-[3px] {{ $pageType === 'privacy' ? 'bg-black text-white font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">Privacy Policy</a>
      <a href="{{ route('frontend.terms-of-service') }}" class="block px-3 py-2 text-[13px] rounded-[3px] {{ $pageType === 'terms' ? 'bg-black text-white font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">Terms & Conditions</a>
      <a href="{{ route('frontend.warranty-terms') }}" class="block px-3 py-2 text-[13px] rounded-[3px] {{ $pageType === 'warranty' ? 'bg-black text-white font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">Return & Warranty Policy</a>
      <a href="{{ route('frontend.sitemap') }}" class="block px-3 py-2 text-[13px] rounded-[3px] {{ $pageType === 'sitemap' ? 'bg-black text-white font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">Site Map</a>
    </aside>

    <!-- Main Document -->
    <section class="lg:col-span-9 bg-white border border-gray-200 rounded-[4px] p-6 md:p-8">
      <h1 class="text-[22px] sm:text-[26px] font-semibold text-black pb-4 border-b border-gray-200 mb-6">{{ $pageTitle }}</h1>

      @if(!empty($content))
        <div class="product-rich-description">
          {!! str_contains($content, '<') ? $content : nl2br(e($content)) !!}
        </div>
      @elseif($pageType === 'privacy')
        <div class="space-y-4 text-[14px] text-gray-700 leading-relaxed">
          <p>At <strong class="text-black">{{ $siteName ?? 'Real Dream' }}</strong>, we respect your privacy and safeguard your personal information collected during ordering and customer support.</p>
          <h2 class="text-[16px] font-semibold text-black pt-2">1. Information We Collect</h2>
          <p>We collect your name, mobile number, delivery address, and order details strictly to process and deliver your orders smoothly across Bangladesh.</p>
          <h2 class="text-[16px] font-semibold text-black pt-2">2. Data Protection</h2>
          <p>We never sell or rent your personal contact information to third parties. Your data is shared only with authorized delivery partners to complete your shipment.</p>
        </div>
      @elseif($pageType === 'terms')
        <div class="space-y-4 text-[14px] text-gray-700 leading-relaxed">
          <p>By placing an order with <strong class="text-black">{{ $siteName ?? 'Real Dream' }}</strong>, you agree to the following shopping terms and delivery guidelines.</p>
          <h2 class="text-[16px] font-semibold text-black pt-2">1. Product Quality & Pricing</h2>
          <p>All prices are listed in Bangladeshi Taka (TK). Every item is quality checked prior to dispatch.</p>
          <h2 class="text-[16px] font-semibold text-black pt-2">2. Delivery & Inspection</h2>
          <p>We provide 1-3 day nationwide cash-on-delivery across Bangladesh. Please inspect your parcel upon delivery.</p>
        </div>
      @elseif($pageType === 'warranty')
        <div class="space-y-4 text-[14px] text-gray-700 leading-relaxed">
          <p>Customer satisfaction is our highest priority at <strong class="text-black">{{ $siteName ?? 'Real Dream' }}</strong>.</p>
          <h2 class="text-[16px] font-semibold text-black pt-2">48-Hour Exchange & Return Policy</h2>
          <p>পণ্য হাতে পাওয়ার ৪৮ ঘণ্টার মধ্যে কোনো সমস্যা বা ত্রুটি থাকলে আমাদের কাস্টমার কেয়ার নাম্বারে ({{ $sitePhoneFormatted ?? '01700000000' }}) যোগাযোগ করে সহজেই এক্সচেঞ্জ বা রিটার্ন করতে পারবেন।</p>
        </div>
      @elseif($pageType === 'sitemap')
        <div class="space-y-6 text-[14px]">
          <div>
            <h2 class="text-[16px] font-semibold text-black mb-3">Categories</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
              @foreach(($categories ?? []) as $cat)
                <a href="{{ route('frontend.category', \Illuminate\Support\Str::slug($cat->name)) }}" class="p-3 border border-gray-200 rounded-[3px] hover:border-black text-black font-medium text-[13px]">
                  {{ $cat->name }}
                </a>
              @endforeach
            </div>
          </div>
          @if(!empty($branches) && count($branches) > 0)
            <div>
              <h2 class="text-[16px] font-semibold text-black mb-3">{{ $showroomsTitle ?? 'Our Showrooms' }}</h2>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($branches as $br)
                  <div class="p-4 border border-gray-200 rounded-[3px] text-[13px]">
                    @if(!empty($br->name))
                      <strong class="text-black block">
                        @if(!empty($br->map_url))
                          <a href="{{ $br->map_url }}" target="_blank" rel="noopener noreferrer" class="hover:text-robe-orange transition-colors">{{ $br->name }}</a>
                        @else
                          {{ $br->name }}
                        @endif
                      </strong>
                    @endif
                    @if(!empty($br->address))
                      <p class="text-gray-600 mt-1">{{ $br->address }}</p>
                    @endif
                    @if(!empty($br->phone))
                      <a href="tel:{{ preg_replace('/[^0-9+]/', '', $br->phone) }}" class="text-black font-medium mt-1 inline-block hover:text-robe-orange">{{ $br->phone }}</a>
                    @endif
                  </div>
                @endforeach
              </div>
            </div>
          @endif
        </div>
      @endif
    </section>

  </div>
</div>
@endsection
