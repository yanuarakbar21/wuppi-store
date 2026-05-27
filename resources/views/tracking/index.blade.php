@extends('layouts.app')

@section('title', 'Track Order - Wuppi')

@section('content')
    <div class="max-w-lg mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-16">
        <div class="text-center mb-12" data-reveal="up">
            <div class="w-16 h-16 bg-gray-950 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M12 6v6l4 2"/>
                </svg>
            </div>
            <h1 class="text-4xl font-bold mb-4">Track Your Order</h1>
            <p class="text-gray-600">Enter your order number to see the real-time shipping status on our interactive 3D globe.</p>
        </div>

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 rounded-sm px-4 py-3 mb-6 text-sm text-red-700" data-reveal="up">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white border border-gray-200 rounded-sm p-8" data-reveal="up" data-delay="100">
            <form action="{{ route('tracking.show') }}" method="GET">
                <div class="mb-6">
                    <label class="block text-sm font-semibold uppercase tracking-wider mb-2">Order Number</label>
                    <input type="text" name="order_number" placeholder="e.g. WUP-A1B2C3D4" required
                           class="w-full border border-gray-300 px-4 py-3 text-sm focus:outline-none focus:border-gray-950 transition rounded-sm"
                           value="{{ request('order_number') }}">
                </div>
                <button type="submit" class="w-full bg-gray-950 text-white py-4 font-semibold uppercase tracking-wider text-sm hover:bg-gray-800 transition btn-shimmer rounded-sm" data-magnetic>
                    Track Order
                </button>
            </form>
            <p class="text-xs text-gray-400 mt-4 text-center">You can find your order number in your confirmation email.</p>
        </div>
    </div>
@endsection
