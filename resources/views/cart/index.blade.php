@extends('layouts.app')

@section('title', 'Cart - Wuppi')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-16">
        <h1 class="text-4xl font-bold mb-12" data-reveal="up">Shopping Cart</h1>

        @if($cartItems->isEmpty())
            <div class="text-center py-20" data-reveal="up">
                <svg class="w-24 h-24 text-gray-200 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
                <p class="text-xl text-gray-500 mb-8">Your cart is empty.</p>
                <a href="{{ route('shop.index') }}" class="inline-block bg-gray-950 text-white px-8 py-3 font-semibold uppercase tracking-wider text-sm hover:bg-gray-800 transition btn-shimmer rounded-sm relative overflow-hidden" data-magnetic data-ripple>Continue Shopping</a>
            </div>
        @else
            <div class="space-y-6">
                @foreach($cartItems as $item)
                    <div class="flex gap-6 border-b border-gray-200 pb-6" data-reveal="up">
                        <div class="w-24 h-32 shrink-0 rounded-sm overflow-hidden bg-gray-100">
                            @if($item->product->image)
                                <img src="{{ $item->product->image }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 7l8-4 8 4m-8 4l8-4m-8 4l-8-4m16 0v10l-8 4m0-10v10"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <div class="flex-1">
                            <h3 class="font-semibold">{{ $item->product->name }}</h3>
                            <p class="text-sm text-gray-500 mt-1">
                                @if($item->size) Size: {{ $item->size }} @endif
                                @if($item->color) | Color: {{ $item->color }} @endif
                            </p>
                            <p class="font-semibold mt-2">
                                ${{ number_format(($item->product->sale_price ?? $item->product->price) * $item->quantity, 2) }}
                            </p>
                            <div class="flex items-center gap-4 mt-3">
                                <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="99" class="w-16 border border-gray-300 px-2 py-1 text-sm text-center rounded-sm">
                                    <button type="submit" class="text-xs uppercase tracking-wider text-gray-500 hover:text-gray-950 transition font-semibold">Update</button>
                                </form>
                                <form action="{{ route('cart.remove', $item) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs uppercase tracking-wider text-red-500 hover:text-red-700 transition font-semibold">Remove</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-12 border-t border-gray-200 pt-8" data-reveal="up">
                <div class="flex justify-between items-center text-2xl font-bold mb-8">
                    <span>Total</span>
                    <span>${{ number_format($total, 2) }}</span>
                </div>
                <div class="flex gap-4">
                    <a href="{{ route('shop.index') }}" class="flex-1 border border-gray-950 text-center py-4 font-semibold uppercase tracking-wider text-sm hover:bg-gray-50 transition rounded-sm">Continue Shopping</a>
                    <a href="{{ route('checkout.index') }}" class="flex-1 bg-gray-950 text-white py-4 font-semibold uppercase tracking-wider text-sm hover:bg-gray-800 transition btn-shimmer rounded-sm text-center" data-magnetic>Checkout</a>
                </div>
            </div>
        @endif
    </div>
@endsection
