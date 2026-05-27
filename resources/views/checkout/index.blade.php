@extends('layouts.app')

@section('title', 'Checkout - Wuppi')

@section('content')
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-16">
        <h1 class="text-4xl font-bold mb-12" data-reveal="up">Checkout</h1>

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-12">
            <div class="lg:col-span-3" data-reveal="right">
                <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form">
                    @csrf

                    <div class="bg-white rounded-sm border border-gray-200 p-8">
                        <h2 class="text-lg font-semibold mb-6">Contact</h2>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium mb-1">Full Name</label>
                                <input type="text" name="customer_name" value="{{ old('customer_name') }}" required
                                       class="w-full border border-gray-300 px-4 py-3 text-sm focus:outline-none focus:border-gray-950 transition rounded-sm">
                                @error('customer_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium mb-1">Email</label>
                                    <input type="email" name="customer_email" value="{{ old('customer_email') }}" required
                                           class="w-full border border-gray-300 px-4 py-3 text-sm focus:outline-none focus:border-gray-950 transition rounded-sm">
                                    @error('customer_email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-1">Phone (optional)</label>
                                    <input type="text" name="customer_phone" value="{{ old('customer_phone') }}"
                                           class="w-full border border-gray-300 px-4 py-3 text-sm focus:outline-none focus:border-gray-950 transition rounded-sm">
                                </div>
                            </div>
                        </div>

                        <h2 class="text-lg font-semibold mb-6 mt-10">Shipping</h2>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium mb-1">Address</label>
                                <input type="text" name="shipping_address" value="{{ old('shipping_address') }}" required
                                       class="w-full border border-gray-300 px-4 py-3 text-sm focus:outline-none focus:border-gray-950 transition rounded-sm">
                                @error('shipping_address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium mb-1">City</label>
                                    <input type="text" name="shipping_city" value="{{ old('shipping_city') }}" required
                                           class="w-full border border-gray-300 px-4 py-3 text-sm focus:outline-none focus:border-gray-950 transition rounded-sm">
                                    @error('shipping_city') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-1">State (optional)</label>
                                    <input type="text" name="shipping_state" value="{{ old('shipping_state') }}"
                                           class="w-full border border-gray-300 px-4 py-3 text-sm focus:outline-none focus:border-gray-950 transition rounded-sm">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">ZIP Code</label>
                                <input type="text" name="shipping_zip" value="{{ old('shipping_zip') }}" required
                                       class="w-full border border-gray-300 px-4 py-3 text-sm focus:outline-none focus:border-gray-950 transition rounded-sm">
                                @error('shipping_zip') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-gray-950 text-white py-4 mt-8 font-semibold uppercase tracking-wider text-sm hover:bg-gray-800 transition btn-shimmer rounded-sm" data-magnetic data-sparkle>
                        Place Order — ${{ number_format($total, 2) }}
                    </button>
                </form>
            </div>

            <div class="lg:col-span-2" data-reveal="left" data-delay="200">
                <div class="bg-gray-50 rounded-sm p-8 sticky top-28">
                    <h2 class="text-lg font-semibold mb-6">Order Summary</h2>
                    <div class="space-y-4">
                        @foreach($cartItems as $item)
                            @php $price = $item->product->sale_price ?? $item->product->price; @endphp
                            <div class="flex gap-4">
                                <div class="w-16 h-20 bg-gray-200 rounded-sm overflow-hidden shrink-0">
                                    @if($item->product->image)
                                        <img src="{{ $item->product->image }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 7l8-4 8 4m-8 4l8-4m-8 4l-8-4m16 0v10l-8 4m0-10v10"/>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium truncate">{{ $item->product->name }}</p>
                                    <p class="text-xs text-gray-500 mt-0.5">Qty: {{ $item->quantity }}
                                        @if($item->size) / {{ $item->size }} @endif
                                        @if($item->color) / {{ $item->color }} @endif
                                    </p>
                                    <p class="text-sm font-semibold mt-1">${{ number_format($price * $item->quantity, 2) }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t border-gray-200 mt-6 pt-6 space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-medium">${{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Shipping</span>
                            <span class="font-medium">
                                @if($shipping == 0)
                                    <span class="text-green-600">Free</span>
                                @else
                                    ${{ number_format($shipping, 2) }}
                                @endif
                            </span>
                        </div>
                        @if($subtotal < 200)
                            <p class="text-xs text-gray-400">Free shipping on orders over $200</p>
                        @endif
                        <div class="flex justify-between text-base font-bold border-t border-gray-200 pt-3 mt-3">
                            <span>Total</span>
                            <span>${{ number_format($total, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
