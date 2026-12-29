@extends('frontend.layouts.master')

@section('title', 'Create Customer Account - ' . ($siteName ?? 'Real Dream'))
@section('meta_description', 'Register a new customer account at ' . ($siteName ?? 'Real Dream') . ' for faster checkout and order tracking.')

@section('content')
<div class="max-w-robe mx-auto px-4 lg:px-5 py-10 md:py-16 w-full">
  <div class="max-w-lg mx-auto">

    <!-- Auth Card -->
    <div class="bg-white border border-gray-200 rounded-[6px] shadow-sm overflow-hidden">
      <!-- Header Tab Switch -->
      <div class="grid grid-cols-2 border-b border-gray-200 bg-gray-50 text-center">
        <a href="{{ route('customer.login') }}" class="py-3.5 text-[14px] font-medium text-gray-500 hover:text-black transition-colors">
          Customer Login
        </a>
        <a href="{{ route('customer.register') }}" class="py-3.5 text-[14px] font-bold text-black bg-white border-b-2 border-robe-orange">
          Create Account
        </a>
      </div>

      <div class="p-6 sm:p-8 space-y-5">
        <div class="text-center space-y-1">
          <h1 class="text-[22px] font-bold text-black">কাস্টমার একাউন্ট তৈরি করুন</h1>
          <p class="text-[13px] text-gray-500">আগে গেস্ট অর্ডার করে থাকলে একই নাম্বার দিয়ে রেজিস্ট্রেশন করলে আগের অর্ডার দেখতে পাবেন</p>
        </div>

        @if($errors->any())
          <div class="bg-red-50 border border-red-200 text-red-600 text-[13px] px-4 py-3 rounded-[4px] space-y-1">
            @foreach($errors->all() as $error)
              <p>{{ $error }}</p>
            @endforeach
          </div>
        @endif

        <form action="{{ route('customer.register.submit') }}" method="POST" class="space-y-4">
          @csrf

          <div>
            <label for="reg-name" class="block text-[13px] font-semibold text-[#222222] mb-1.5">
              সম্পূর্ণ নাম <span class="text-red-500">*</span>
            </label>
            <input
              type="text"
              id="reg-name"
              name="name"
              value="{{ old('name') }}"
              required
              placeholder="আপনার নাম লিখুন"
              class="w-full bg-robe-input border border-gray-200 rounded-[4px] px-3.5 py-2.5 text-[14px] text-black placeholder:text-gray-400 focus:outline-none focus:border-black"
            />
          </div>

          <div>
            <label for="reg-phone" class="block text-[13px] font-semibold text-[#222222] mb-1.5">
              মোবাইল নাম্বার <span class="text-red-500">*</span>
            </label>
            <input
              type="tel"
              id="reg-phone"
              name="phone"
              value="{{ old('phone') }}"
              required
              inputmode="numeric"
              placeholder="01XXXXXXXXX"
              class="w-full bg-robe-input border border-gray-200 rounded-[4px] px-3.5 py-2.5 text-[14px] text-black placeholder:text-gray-400 focus:outline-none focus:border-black"
            />
          </div>

          <div>
            <label for="reg-email" class="block text-[13px] font-semibold text-[#222222] mb-1.5">
              ইমেইল <span class="text-gray-400 font-normal">(ঐচ্ছিক)</span>
            </label>
            <input
              type="email"
              id="reg-email"
              name="email"
              value="{{ old('email') }}"
              placeholder="example@email.com"
              class="w-full bg-robe-input border border-gray-200 rounded-[4px] px-3.5 py-2.5 text-[14px] text-black placeholder:text-gray-400 focus:outline-none focus:border-black"
            />
          </div>

          <div>
            <label for="reg-address" class="block text-[13px] font-semibold text-[#222222] mb-1.5">
              ডেলিভারি ঠিকানা <span class="text-gray-400 font-normal">(ঐচ্ছিক)</span>
            </label>
            <textarea
              id="reg-address"
              name="address"
              rows="2"
              placeholder="বাড়ি/গ্রাম, থানা, জেলা"
              class="w-full bg-robe-input border border-gray-200 rounded-[4px] px-3.5 py-2 text-[14px] text-black placeholder:text-gray-400 focus:outline-none focus:border-black"
            >{{ old('address') }}</textarea>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label for="reg-password" class="block text-[13px] font-semibold text-[#222222] mb-1.5">
                পাসওয়ার্ড <span class="text-red-500">*</span>
              </label>
              <input
                type="password"
                id="reg-password"
                name="password"
                required
                minlength="6"
                placeholder="কমপক্ষে ৬ অক্ষর"
                class="w-full bg-robe-input border border-gray-200 rounded-[4px] px-3.5 py-2.5 text-[14px] text-black placeholder:text-gray-400 focus:outline-none focus:border-black"
              />
            </div>

            <div>
              <label for="reg-password-confirm" class="block text-[13px] font-semibold text-[#222222] mb-1.5">
                কনফার্ম পাসওয়ার্ড <span class="text-red-500">*</span>
              </label>
              <input
                type="password"
                id="reg-password-confirm"
                name="password_confirmation"
                required
                minlength="6"
                placeholder="পুনরায় লিখুন"
                class="w-full bg-robe-input border border-gray-200 rounded-[4px] px-3.5 py-2.5 text-[14px] text-black placeholder:text-gray-400 focus:outline-none focus:border-black"
              />
            </div>
          </div>

          <button
            type="submit"
            class="w-full bg-robe-orange hover:opacity-90 text-white font-bold text-[14px] py-3 rounded-[4px] transition-opacity cursor-pointer"
          >
            রেজিস্ট্রেশন সম্পন্ন করুন
          </button>
        </form>

        <div class="pt-4 border-t border-gray-100 text-center text-[13px] text-gray-600">
          আগেই একাউন্ট আছে?
          <a href="{{ route('customer.login') }}" class="font-bold text-black hover:text-robe-orange transition-colors ml-1">
            লগইন করুন
          </a>
        </div>
      </div>
    </div>

    <p class="text-center text-[12px] text-gray-500 mt-5">
      <a href="{{ url('/') }}" class="hover:text-black transition-colors">&larr; শপিং পেজে ফিরে যান</a>
    </p>
  </div>
</div>
@endsection
