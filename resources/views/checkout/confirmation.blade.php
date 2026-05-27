@extends('layouts.app')

@section('title', 'Order Confirmed - Wuppi')

@section('content')
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-16 text-center" data-reveal="up">
        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-8">
            <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>

        <h1 class="text-4xl font-bold mb-4">Order Confirmed!</h1>
        <p class="text-lg text-gray-600 mb-2">Thank you for your purchase, <strong>{{ $order->customer_name }}</strong>.</p>
        <p class="text-gray-500 mb-8">Your order number is:</p>

        <div class="inline-block bg-gray-50 border border-gray-200 rounded-sm px-8 py-4 mb-10">
            <span class="text-2xl font-bold tracking-wider">{{ $order->order_number }}</span>
        </div>

        <p class="text-sm text-gray-500 mb-12">A confirmation email has been sent to <strong>{{ $order->customer_email }}</strong>.</p>

        <div class="bg-white border border-gray-200 rounded-sm p-8 mb-12 text-left">
            <h2 class="text-lg font-semibold mb-6">Order Details</h2>
            <div class="space-y-4">
                @foreach($order->items as $item)
                    <div class="flex justify-between items-center pb-4 border-b border-gray-100 last:border-0 last:pb-0">
                        <div>
                            <p class="font-medium">{{ $item->product->name }}</p>
                            <p class="text-sm text-gray-500">Qty: {{ $item->quantity }}
                                @if($item->size) / Size: {{ $item->size }} @endif
                                @if($item->color) / Color: {{ $item->color }} @endif
                            </p>
                        </div>
                        <p class="font-semibold">${{ number_format($item->price * $item->quantity, 2) }}</p>
                    </div>
                @endforeach
            </div>

            <div class="border-t border-gray-200 mt-6 pt-6 space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-600">Subtotal</span>
                    <span>${{ number_format($order->subtotal, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Shipping</span>
                    <span>{{ $order->shipping > 0 ? '$'.number_format($order->shipping, 2) : 'Free' }}</span>
                </div>
                <div class="flex justify-between font-bold text-base pt-2 border-t border-gray-200">
                    <span>Total</span>
                    <span>${{ number_format($order->total, 2) }}</span>
                </div>
            </div>
        </div>

        <div class="bg-gray-50 border border-gray-200 rounded-sm p-8 mb-12 text-left">
            <h3 class="font-semibold mb-4">Shipping To</h3>
            <p class="text-sm text-gray-600">{{ $order->customer_name }}</p>
            <p class="text-sm text-gray-600">{{ $order->shipping_address }}</p>
            <p class="text-sm text-gray-600">{{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_zip }}</p>
            <p class="text-sm text-gray-600">{{ $order->customer_email }}</p>
        </div>

        <div class="flex gap-4 justify-center">
            <a href="{{ route('shop.index') }}" class="inline-block bg-gray-950 text-white px-8 py-3 font-semibold uppercase tracking-wider text-sm hover:bg-gray-800 transition btn-shimmer rounded-sm" data-magnetic>Continue Shopping</a>
            <a href="{{ route('home') }}" class="inline-block border border-gray-950 px-8 py-3 font-semibold uppercase tracking-wider text-sm hover:bg-gray-50 transition rounded-sm">Back to Home</a>
        </div>
    </div>
@endsection
