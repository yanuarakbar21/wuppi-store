@extends('layouts.app')

@section('title', 'Tracking #' . $order->order_number . ' - Wuppi')

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        #tracking-globe { width: 100%; aspect-ratio: 16/9; min-height: 400px; border-radius: 8px; overflow: hidden; border: 1px solid #e5e7eb; }
        .tracking-marker { background: none !important; border: none !important; }
        .tracking-marker .marker-dot { width: 16px; height: 16px; border-radius: 50%; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 2; box-shadow: 0 0 0 2px white; }
        .tracking-marker .marker-pulse { width: 32px; height: 32px; border-radius: 50%; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); opacity: 0.3; animation: markerPulse 2s ease-in-out infinite; }
        .tracking-marker .marker-label { position: absolute; top: 100%; left: 50%; transform: translateX(-50%); margin-top: 4px; font-size: 11px; font-weight: 600; color: #1f2937; white-space: nowrap; background: rgba(255,255,255,0.9); padding: 2px 8px; border-radius: 4px; box-shadow: 0 1px 4px rgba(0,0,0,0.1); }
        .tracking-moving-marker { background: none !important; border: none !important; }
        .moving-dot-inner { width: 14px; height: 14px; border-radius: 50%; background: #3b82f6; border: 2px solid white; box-shadow: 0 0 10px rgba(59,130,246,0.6); animation: movingDotPulse 1s ease-in-out infinite; }
        @keyframes markerPulse { 0%, 100% { transform: translate(-50%, -50%) scale(1); opacity: 0.3; } 50% { transform: translate(-50%, -50%) scale(1.5); opacity: 0.1; } }
        @keyframes movingDotPulse { 0%, 100% { box-shadow: 0 0 10px rgba(59,130,246,0.6); } 50% { box-shadow: 0 0 20px rgba(59,130,246,0.9); } }
    </style>
@endpush

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-16">
        <div class="text-center mb-8" data-reveal="up">
            <div class="w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M12 6v6l4 2"/>
                </svg>
            </div>
            <h1 class="text-3xl font-bold mb-2">Order <span class="tracking-wider">{{ $order->order_number }}</span></h1>
            <p class="text-gray-500 flex items-center justify-center gap-2">
                <span>{{ $order->origin_city ?? 'Jakarta' }}</span>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                <span>{{ $order->shipping_city }}</span>
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">
            <div class="lg:col-span-3" data-reveal="right">
                <div id="tracking-globe"></div>
            </div>

            <div class="lg:col-span-2 space-y-6" data-reveal="left" data-delay="200">
                <div class="bg-white border border-gray-200 rounded-sm p-6">
                    <h2 class="font-semibold mb-4">Tracking Timeline</h2>
                    <div class="space-y-6">
                        @php
                            $steps = [
                                'confirmed' => ['label' => 'Order Confirmed', 'icon' => 'M5 13l4 4L19 7', 'time' => $order->created_at],
                                'processing' => ['label' => 'Processing', 'icon' => 'M4 7v10c0 2 1 3 3 3h10c2 0 3-1 3-3V7', 'time' => $order->created_at->addHours(2)],
                                'shipped' => ['label' => 'Shipped', 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10v10', 'time' => $order->created_at->addHours(6)],
                                'transit' => ['label' => 'In Transit', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'time' => $order->created_at->addHours(12)],
                                'delivered' => ['label' => 'Delivered', 'icon' => 'M5 13l4 4L19 7', 'time' => $order->created_at->addDays(3)],
                            ];
                            $currentStep = match($order->status) {
                                'confirmed' => 0,
                                'processing' => 1,
                                'shipped' => 2,
                                'transit' => 3,
                                'delivered' => 4,
                                default => 0,
                            };
                        @endphp

                        @foreach($steps as $key => $step)
                            @php $done = $loop->index <= $currentStep; @endphp
                            <div class="flex gap-4 {{ $done ? '' : 'opacity-40' }}">
                                <div class="flex flex-col items-center">
                                    <div class="w-8 h-8 rounded-full flex items-center justify-center {{ $done ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-400' }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path d="{{ $step['icon'] }}"/>
                                        </svg>
                                    </div>
                                    @if(!$loop->last)
                                        <div class="w-px flex-1 {{ $done ? 'bg-blue-600' : 'bg-gray-200' }} min-h-[24px]"></div>
                                    @endif
                                </div>
                                <div class="pb-6">
                                    <p class="font-medium text-sm">{{ $step['label'] }}</p>
                                    <p class="text-xs text-gray-400 mt-0.5">{{ $step['time']->format('M d, Y - g:i A') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white border border-gray-200 rounded-sm p-6">
                    <h2 class="font-semibold mb-3">Order Details</h2>
                    <div class="space-y-3 text-sm">
                        @foreach($order->items as $item)
                            <div class="flex justify-between">
                                <span class="text-gray-600">{{ $item->product->name }} x{{ $item->quantity }}</span>
                                <span class="font-medium">${{ number_format($item->price * $item->quantity, 2) }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="border-t border-gray-200 mt-4 pt-4 space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total</span>
                            <span class="font-bold">${{ number_format($order->total, 2) }}</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-gray-200 rounded-sm p-6">
                    <h2 class="font-semibold mb-3">Shipping Address</h2>
                    <p class="text-sm text-gray-600">{{ $order->customer_name }}</p>
                    <p class="text-sm text-gray-600">{{ $order->shipping_address }}</p>
                    <p class="text-sm text-gray-600">{{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_zip }}</p>
                </div>

                <div class="text-center">
                    <a href="{{ route('tracking.index') }}" class="text-sm text-gray-500 hover:text-gray-950 transition underline underline-offset-2">Track another order</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        window.TRACKING_DATA = {
            orderNumber: '{{ $order->order_number }}',
            origin: { lat: -6.2088, lng: 106.8456, label: 'Jakarta - HQ' },
            destination: { lat: {{ $coords['lat'] }}, lng: {{ $coords['lng'] }}, label: '{{ $order->shipping_city }}' },
            status: '{{ $order->status }}',
            progress: {{ $currentStep }},
        };
    </script>
@endsection
