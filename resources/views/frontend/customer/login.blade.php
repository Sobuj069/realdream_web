@extends('frontend.layouts.master')

@section('title', 'Customer Login - ' . ($siteName ?? 'Real Dream'))
@section('meta_description', 'Sign in to your customer account at ' . ($siteName ?? 'Real Dream') . ' to track orders and manage your profile.')

@section('content')
<div class="max-w-robe mx-auto px-4 lg:px-5 py-10 md:py-16 w-full">
  <div class="max-w-md mx-auto">

    <!-- Auth Card -->
    <div class="bg-white border border-gray-200 rounded-[6px] shadow-sm overflow-hidden">
      <!-- Header Tab Switch -->
      <div class="grid grid-cols-2 border-b border-gray-200 bg-gray-50 text-center">
        <a href="{{ route('customer.login') }}" class="py-3.5 text-[14px] font-bold text-black bg-white border-b-2 border-robe-orange">
          Customer Login
        </a>
        <a href="{{ route('customer.register') }}" class="py-3.5 text-[14px] font-medium text-gray-500 hover:text-black transition-colors">
          Create Account
        </a>
      </div>

      <div class="p-6 sm:p-8 space-y-5">
        <div class="text-center space-y-1">
          <div class="w-12 h-12 rounded-full bg-black text-white mx-auto flex items-center justify-center mb-3">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
              <circle cx="12" cy="7" r="4"/>
            </svg>
          </div>
          <h1 class="text-[22px] font-bold text-black">কাস্টমার লগইন</h1>
          <p class="text-[13px] text-gray-500">আপনার অর্ডার ট্র্যাক ও প্রোফাইল ম্যানেজ করতে সাইন ইন করুন</p>
        </div>

        @if(session('success'))
          <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-[13px] px-4 py-3 rounded-[4px]">
            {{ session('success') }}
          </div>
        @endif

        @if($errors->any())
          <div class="bg-red-50 border border-red-200 text-red-600 text-[13px] px-4 py-3 rounded-[4px] space-y-1">
            @foreach($errors->all() as $error)
              <p>{{ $error }}</p>
            @endforeach
          </div>
        @endif

        <form action="{{ route('customer.login.submit') }}" method="POST" class="space-y-4">
          @csrf

          <div>
            <label for="customer-login-input" class="block text-[13px] font-semibold text-[#222222] mb-1.5">
              মোবাইল নাম্বার অথবা ইমেইল <span class="text-red-500">*</span>
            </label>
            <input
              type="text"
              id="customer-login-input"
              name="login"
              value="{{ old('login') }}"
              required
              autofocus
              placeholder="01XXXXXXXXX অথবা email@example.com"
              class="w-full bg-robe-input border border-gray-200 rounded-[4px] px-3.5 py-2.5 text-[14px] text-black placeholder:text-gray-400 focus:outline-none focus:border-black"
            />
          </div>

          <div>
            <label for="customer-password-input" class="block text-[13px] font-semibold text-[#222222] mb-1.5">
              পাসওয়ার্ড <span class="text-red-500">*</span>
            </label>
            <div class="relative">
              <input
                type="password"
                id="customer-password-input"
                name="password"
                required
                placeholder="আপনার পাসওয়ার্ড লিখুন"
                class="w-full bg-robe-input border border-gray-200 rounded-[4px] pl-3.5 pr-11 py-2.5 text-[14px] text-black placeholder:text-gray-400 focus:outline-none focus:border-black"
              />
              <button
                type="button"
                onclick="toggleCustomerPassword('customer-password-input', this)"
                aria-label="Toggle password visibility"
                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-black cursor-pointer"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                  <circle cx="12" cy="12" r="3"/>
                </svg>
              </button>
            </div>
          </div>

          <div class="flex items-center justify-between text-[13px]">
            <label class="inline-flex items-center gap-2 text-gray-600 cursor-pointer">
              <input type="checkbox" name="remember" value="1" class="accent-robe-orange w-4 h-4 rounded" {{ old('remember') ? 'checked' : '' }}/>
              <span>Remember me</span>
            </label>
            <a href="{{ route('customer.register') }}" class="text-robe-orange hover:underline font-medium">
              নতুন একাউন্ট?
            </a>
          </div>

          <button
            type="submit"
            class="w-full bg-robe-orange hover:opacity-90 text-white font-bold text-[14px] py-3 rounded-[4px] transition-opacity cursor-pointer"
          >
            লগইন করুন
          </button>
        </form>

        <div class="pt-4 border-t border-gray-100 text-center text-[13px] text-gray-600">
          একাউন্ট নেই?
          <a href="{{ route('customer.register') }}" class="font-bold text-black hover:text-robe-orange transition-colors ml-1">
            একাউন্ট তৈরি করুন
          </a>
        </div>
      </div>
    </div>

    <p class="text-center text-[12px] text-gray-500 mt-5">
      <a href="{{ url('/') }}" class="hover:text-black transition-colors">&larr; শপিং পেজে ফিরে যান</a>
    </p>
  </div>
</div>

<script>
  function toggleCustomerPassword(inputId, btn) {
    const input = document.getElementById(inputId);
    if (!input) return;
    const isPassword = input.type === 'password';
    input.type = isPassword ? 'text' : 'password';
    btn.classList.toggle('text-black', isPassword);
  }
</script>
@endsection
