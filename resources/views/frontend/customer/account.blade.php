@extends('frontend.layouts.master')

@section('title', 'My Account - ' . ($siteName ?? 'Real Dream'))
@section('meta_description', 'Manage your customer profile and view order history at ' . ($siteName ?? 'Real Dream'))

@section('content')
<div class="max-w-robe mx-auto px-4 lg:px-5 py-8 md:py-12 w-full">

  <!-- Welcome Header -->
  <div class="bg-black text-white rounded-[6px] p-6 sm:p-7 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="flex items-center gap-4">
      <div class="w-14 h-14 rounded-full bg-robe-orange text-white flex items-center justify-center text-[22px] font-bold shrink-0">
        {{ strtoupper(mb_substr($customer->name ?: 'C', 0, 1)) }}
      </div>
      <div>
        <h1 class="text-[20px] sm:text-[24px] font-bold leading-tight">
          {{ $customer->name ?: 'Customer Account' }}
        </h1>
        <p class="text-[13px] text-gray-300 mt-0.5">
          {{ $customer->phone }}
          @if(!empty($customer->email))
            <span class="mx-1.5 text-gray-500">|</span>{{ $customer->email }}
          @endif
        </p>
      </div>
    </div>

    <div class="flex items-center gap-3">
      <a href="{{ url('/') }}" class="px-4 py-2 rounded-[4px] border border-white/25 hover:border-white text-[13px] font-medium transition-colors">
        Continue Shopping
      </a>
      <form action="{{ route('customer.logout') }}" method="POST">
        @csrf
        <button type="submit" class="px-4 py-2 rounded-[4px] bg-robe-orange hover:opacity-90 text-white text-[13px] font-bold transition-opacity cursor-pointer">
          Logout
        </button>
      </form>
    </div>
  </div>

  <!-- Flash Messages -->
  @if(session('success'))
    <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-700 text-[13.5px] px-4 py-3 rounded-[4px]">
      {{ session('success') }}
    </div>
  @endif

  @if($errors->any())
    <div class="mb-5 bg-red-50 border border-red-200 text-red-600 text-[13.5px] px-4 py-3 rounded-[4px] space-y-1">
      @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
      @endforeach
    </div>
  @endif

  <!-- Quick Order Stats -->
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white border border-gray-200 rounded-[6px] p-4">
      <p class="text-[12px] font-medium text-gray-500">Total Orders</p>
      <p class="text-[24px] font-bold text-black mt-1">{{ $totalOrders }}</p>
    </div>
    <div class="bg-white border border-gray-200 rounded-[6px] p-4">
      <p class="text-[12px] font-medium text-gray-500">Active / Processing</p>
      <p class="text-[24px] font-bold text-robe-orange mt-1">{{ $pendingOrders }}</p>
    </div>
    <div class="bg-white border border-gray-200 rounded-[6px] p-4">
      <p class="text-[12px] font-medium text-gray-500">Delivered</p>
      <p class="text-[24px] font-bold text-emerald-600 mt-1">{{ $deliveredOrders }}</p>
    </div>
    <div class="bg-white border border-gray-200 rounded-[6px] p-4">
      <p class="text-[12px] font-medium text-gray-500">Total Spent</p>
      <p class="text-[24px] font-bold text-black mt-1">TK {{ number_format($totalSpent, 0) }}</p>
    </div>
  </div>

  <!-- Main Grid: Orders + Profile/Password -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

    <!-- LEFT: Order History (8 Cols) -->
    <div class="lg:col-span-8 bg-white border border-gray-200 rounded-[6px] overflow-hidden">
      <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
        <h2 class="text-[16px] font-bold text-black">My Orders</h2>
        <span class="text-[12px] text-gray-500">{{ $orders->count() }} {{ $orders->count() === 1 ? 'order' : 'orders' }}</span>
      </div>

      @if($orders->isEmpty())
        <div class="p-10 text-center space-y-3">
          <p class="text-[15px] font-medium text-gray-600">আপনার এখনো কোনো অর্ডার নেই।</p>
          <a href="{{ route('frontend.categories') }}" class="inline-block px-5 py-2.5 bg-robe-orange text-white text-[13px] font-bold rounded-[4px] hover:opacity-90">
            Browse Products
          </a>
        </div>
      @else
        <div class="divide-y divide-gray-100">
          @foreach($orders as $order)
            @php
              $st = strtolower((string) ($order->status ?: $order->order_status ?: 'pending'));
              $stClass = match ($st) {
                  'delivered' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                  'cancelled', 'cancel' => 'bg-red-50 text-red-600 border-red-200',
                  'confirmed', 'approved' => 'bg-gray-100 text-gray-800 border-gray-300',
                  'in_courier', 'shipped' => 'bg-gray-100 text-black border-gray-300',
                  default => 'bg-amber-50 text-robe-orange border-amber-200',
              };
            @endphp
            <div class="p-5 space-y-3 hover:bg-gray-50/50 transition-colors">
              <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-3 flex-wrap">
                  <span class="text-[14px] font-bold text-black">#{{ $order->order_no }}</span>
                  <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full border {{ $stClass }}">
                    {{ ucfirst(str_replace('_', ' ', $st)) }}
                  </span>
                </div>
                <span class="text-[12px] text-gray-500">
                  {{ $order->created_at ? $order->created_at->format('d M Y, h:i A') : '' }}
                </span>
              </div>

              @if($order->items && $order->items->count() > 0)
                <ul class="space-y-1 text-[13px] text-gray-700">
                  @foreach($order->items as $item)
                    <li class="flex items-center justify-between gap-2">
                      <span class="truncate">
                        {{ $item->product_name ?? 'Product' }}
                        @if(!empty($item->variation_label))
                          <span class="text-gray-500 text-[12px]">({{ $item->variation_label }})</span>
                        @endif
                        <span class="text-gray-500">× {{ $item->quantity ?? 1 }}</span>
                      </span>
                      <span class="font-medium text-black shrink-0">TK {{ number_format((float)($item->total_price ?? (($item->unit_price ?? 0) * ($item->quantity ?? 1))), 0) }}</span>
                    </li>
                  @endforeach
                </ul>
              @endif

              <div class="pt-2 border-t border-gray-100 flex flex-wrap items-center justify-between gap-3">
                <div class="text-[13.5px]">
                  <span class="text-gray-500">Total:</span>
                  <span class="font-bold text-black ml-1">TK {{ number_format((float)($order->total_amount ?? 0), 0) }}</span>
                  @if(!empty($order->payment_method))
                    <span class="text-[12px] text-gray-500 ml-2">({{ $order->payment_method }})</span>
                  @endif
                </div>
                <a href="{{ route('frontend.order-confirmation', $order->order_no) }}" class="text-[12.5px] font-semibold text-robe-orange hover:underline">
                  View Order &rarr;
                </a>
              </div>
            </div>
          @endforeach
        </div>
      @endif
    </div>

    <!-- RIGHT: Profile & Password (4 Cols) -->
    <div class="lg:col-span-4 space-y-6">

      <!-- Update Profile -->
      <div class="bg-white border border-gray-200 rounded-[6px] p-5 space-y-4">
        <h2 class="text-[15px] font-bold text-black border-b border-gray-100 pb-3">Profile Details</h2>
        <form action="{{ route('customer.profile.update') }}" method="POST" class="space-y-3.5">
          @csrf
          <div>
            <label for="prof-name" class="block text-[12.5px] font-semibold text-[#222222] mb-1">Full Name</label>
            <input
              type="text"
              id="prof-name"
              name="name"
              value="{{ old('name', $customer->name) }}"
              required
              class="w-full bg-robe-input border border-gray-200 rounded-[4px] px-3 py-2 text-[13.5px] text-black focus:outline-none focus:border-black"
            />
          </div>

          <div>
            <label class="block text-[12.5px] font-semibold text-[#222222] mb-1">Mobile Number</label>
            <input
              type="text"
              value="{{ $customer->phone }}"
              disabled
              class="w-full bg-gray-100 border border-gray-200 rounded-[4px] px-3 py-2 text-[13.5px] text-gray-500 cursor-not-allowed"
            />
          </div>

          <div>
            <label for="prof-email" class="block text-[12.5px] font-semibold text-[#222222] mb-1">Email</label>
            <input
              type="email"
              id="prof-email"
              name="email"
              value="{{ old('email', $customer->email) }}"
              placeholder="Optional"
              class="w-full bg-robe-input border border-gray-200 rounded-[4px] px-3 py-2 text-[13.5px] text-black focus:outline-none focus:border-black"
            />
          </div>

          <div>
            <label for="prof-address" class="block text-[12.5px] font-semibold text-[#222222] mb-1">Delivery Address</label>
            <textarea
              id="prof-address"
              name="address"
              rows="2"
              placeholder="Your default delivery address"
              class="w-full bg-robe-input border border-gray-200 rounded-[4px] px-3 py-2 text-[13.5px] text-black focus:outline-none focus:border-black"
            >{{ old('address', $customer->address) }}</textarea>
          </div>

          <button type="submit" class="w-full bg-black hover:bg-gray-800 text-white text-[13px] font-bold py-2.5 rounded-[4px] transition-colors cursor-pointer">
            Save Profile
          </button>
        </form>
      </div>

      <!-- Change Password -->
      <div class="bg-white border border-gray-200 rounded-[6px] p-5 space-y-4">
        <h2 class="text-[15px] font-bold text-black border-b border-gray-100 pb-3">Change Password</h2>
        <form action="{{ route('customer.password.update') }}" method="POST" class="space-y-3.5">
          @csrf
          <div>
            <label for="cp-current" class="block text-[12.5px] font-semibold text-[#222222] mb-1">Current Password</label>
            <input
              type="password"
              id="cp-current"
              name="current_password"
              required
              class="w-full bg-robe-input border border-gray-200 rounded-[4px] px-3 py-2 text-[13.5px] text-black focus:outline-none focus:border-black"
            />
          </div>

          <div>
            <label for="cp-new" class="block text-[12.5px] font-semibold text-[#222222] mb-1">New Password</label>
            <input
              type="password"
              id="cp-new"
              name="password"
              required
              minlength="6"
              class="w-full bg-robe-input border border-gray-200 rounded-[4px] px-3 py-2 text-[13.5px] text-black focus:outline-none focus:border-black"
            />
          </div>

          <div>
            <label for="cp-confirm" class="block text-[12.5px] font-semibold text-[#222222] mb-1">Confirm New Password</label>
            <input
              type="password"
              id="cp-confirm"
              name="password_confirmation"
              required
              minlength="6"
              class="w-full bg-robe-input border border-gray-200 rounded-[4px] px-3 py-2 text-[13.5px] text-black focus:outline-none focus:border-black"
            />
          </div>

          <button type="submit" class="w-full bg-robe-orange hover:opacity-90 text-white text-[13px] font-bold py-2.5 rounded-[4px] transition-opacity cursor-pointer">
            Update Password
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
