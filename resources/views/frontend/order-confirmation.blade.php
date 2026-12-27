@extends('frontend.layouts.master')

@section('title', 'Order Confirmation - ' . ($orderNumber ?? ($siteName ?? 'Real Dream')))

@section('content')
<div class="max-w-3xl mx-auto px-4 lg:px-5 pt-8 pb-16 w-full" data-fbq-ignore="true">

  <!-- Success Banner -->
  <div class="bg-white border border-gray-200 rounded-[6px] p-6 md:p-8 text-center mb-6">
    <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-3 border border-emerald-200">
      <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
    </div>

    <h1 class="text-[22px] sm:text-[26px] font-semibold text-black mb-1.5">
      ধন্যবাদ! আপনার অর্ডারটি সফলভাবে সম্পন্ন হয়েছে।
    </h1>
    <p class="text-[13.5px] text-gray-600 max-w-md mx-auto">
      আমরা আপনার অর্ডারটি গ্রহণ করেছি। শীঘ্রই আমাদের প্রতিনিধি আপনার সাথে যোগাযোগ করে ডেলিভারি নিশ্চিত করবেন।
    </p>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-6 pt-6 border-t border-gray-200 text-left text-[12.5px]">
      <div class="p-3 bg-[#fafafa] border border-gray-200 rounded-[4px]">
        <span class="text-gray-500 block text-[11px] uppercase">Order No</span>
        <strong class="text-black font-bold">{{ $orderNumber ?? '' }}</strong>
      </div>
      <div class="p-3 bg-[#fafafa] border border-gray-200 rounded-[4px]">
        <span class="text-gray-500 block text-[11px] uppercase">Date</span>
        <strong class="text-black font-semibold">
          {{ isset($order) && $order->created_at ? $order->created_at->format('d M, Y') : date('d M, Y') }}
        </strong>
      </div>
      <div class="p-3 bg-[#fafafa] border border-gray-200 rounded-[4px]">
        <span class="text-gray-500 block text-[11px] uppercase">Payment</span>
        <strong class="text-black font-semibold">{{ $orderData['payment_method'] ?? 'Cash On Delivery' }}</strong>
      </div>
      <div class="p-3 bg-[#fafafa] border border-gray-200 rounded-[4px]">
        <span class="text-gray-500 block text-[11px] uppercase">Status</span>
        <strong class="text-robe-orange font-bold uppercase">{{ $order->order_status ?? 'Processing' }}</strong>
      </div>
    </div>
  </div>

  <!-- Receipt Card -->
  <div class="bg-white border border-gray-200 rounded-[6px] p-6 md:p-8 space-y-6 print-area">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pb-5 border-b border-gray-200 text-[13px]">
      <div>
        <h3 class="text-[12px] font-bold uppercase text-gray-500 mb-2">Customer Info</h3>
        <p class="font-semibold text-black text-[14px]">{{ $orderData['customer_name'] ?? 'Customer' }}</p>
        <p class="text-gray-600 mt-1">Phone: <strong class="text-black">{{ $orderData['phone'] ?? 'N/A' }}</strong></p>
      </div>
      <div>
        <h3 class="text-[12px] font-bold uppercase text-gray-500 mb-2">Delivery Address</h3>
        <p class="text-black font-medium leading-relaxed">{{ $orderData['delivery_address'] ?? 'N/A' }}</p>
        <p class="text-gray-500 text-[12px] mt-1">{{ $orderData['city'] ?? 'Dhaka' }}</p>
      </div>
    </div>

    <!-- Items -->
    <div>
      <h3 class="text-[12px] font-bold uppercase text-gray-500 mb-3">Ordered Items</h3>
      <div class="divide-y divide-gray-100">
        @foreach(($orderItems ?? []) as $item)
          <div class="py-3 flex items-center justify-between gap-4 text-[13px]">
            <div class="flex items-center gap-3">
              @if(!empty($item->product_image))
                <img src="{{ $item->product_image }}" alt="{{ $item->product_name }}" class="w-12 h-12 object-contain border border-gray-200 rounded bg-[#fafafa] p-1"/>
              @endif
              <div>
                <p class="font-medium text-black">{{ $item->product_name }}</p>
                @if(!empty($item->variation_label))
                  <span class="inline-block mt-0.5 mb-0.5 bg-gray-100 border border-gray-200 text-[#222222] text-[11px] font-semibold px-2 py-0.5 rounded-[3px]">{{ $item->variation_label }}</span>
                @endif
                <span class="block text-[12px] text-gray-500">Qty: {{ $item->quantity }} × TK {{ number_format($item->unit_price, 0) }}</span>
              </div>
            </div>
            <span class="font-bold text-black whitespace-nowrap">TK {{ number_format($item->total_price, 0) }}</span>
          </div>
        @endforeach
      </div>
    </div>

    <!-- Summary -->
    <div class="pt-4 border-t border-gray-200 space-y-2 text-[13.5px]">
      <div class="flex items-center justify-between text-gray-600">
        <span>Sub Total</span>
        <span class="font-semibold text-black">TK {{ number_format($orderData['subtotal'] ?? 0, 0) }}</span>
      </div>
      <div class="flex items-center justify-between text-gray-600">
        <span>Shipping Charge</span>
        <span class="font-semibold text-black">{{ ($orderData['shipping_cost'] ?? 0) > 0 ? ('TK ' . number_format($orderData['shipping_cost'], 0)) : 'FREE' }}</span>
      </div>
      @if(!empty($orderData['discount']) && $orderData['discount'] > 0)
        <div class="flex items-center justify-between text-emerald-600 font-semibold">
          <span>Discount</span>
          <span>- TK {{ number_format($orderData['discount'], 0) }}</span>
        </div>
      @endif
      <div class="pt-3 border-t border-gray-200 flex items-center justify-between">
        <span class="text-[15px] font-semibold text-black">Payable Amount</span>
        <span class="text-[20px] font-bold text-black">TK {{ number_format($orderData['total_amount'] ?? 0, 0) }}</span>
      </div>
    </div>

    <!-- Actions -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-4 no-print">
      <button type="button" onclick="window.print()" class="w-full sm:w-auto border border-gray-300 hover:border-black text-black text-[13px] font-medium px-5 py-2.5 rounded-[3px] cursor-pointer">
        Print Invoice
      </button>
      <a href="{{ url('/') }}" class="w-full sm:w-auto bg-black hover:bg-[#222] text-white text-[13px] font-semibold px-6 py-2.5 rounded-[3px] text-center">
        Continue Shopping
      </a>
    </div>
  </div>

</div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    @if(!empty($isFreshOrder) && !empty($orderDataLayer))
      try {
        var orderKey = String({!! json_encode($orderNumber ?? '') !!});
        var storageKey = 'rd_dispatched_order_' + orderKey;
        if (!localStorage.getItem(storageKey)) {
          localStorage.setItem(storageKey, Date.now());
          window.dataLayer = window.dataLayer || [];
          window.dataLayer.push({ ecommerce: null });
          window.dataLayer.push(Object.assign({}, {!! json_encode($orderDataLayer, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) !!}, { event: 'purchase' }));
        }
      } catch (e) {}
    @endif

    try {
      localStorage.removeItem('cb_cart');
      if (window.StoreCart) StoreCart.clearState();
    } catch (e) {}
  });
</script>
<style>
@media print {
  body * { visibility: hidden; }
  .print-area, .print-area * { visibility: visible; }
  .print-area { position: absolute; left: 0; top: 0; width: 100%; border: none !important; }
  .no-print { display: none !important; }
}
</style>
@endpush
