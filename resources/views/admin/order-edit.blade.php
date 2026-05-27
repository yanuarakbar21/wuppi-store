@extends('layouts.app')

@section('title', 'Edit Order - Wuppi Admin')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-16">
        <div class="mb-8" data-reveal="up">
            <a href="{{ route('admin.orders') }}" class="text-sm text-gray-500 hover:text-gray-950 underline underline-offset-2">← All Orders</a>
            <h1 class="text-3xl font-bold mt-4">Order #{{ $order->order_number }}</h1>
            <p class="text-gray-500 text-sm mt-1">{{ $order->customer_name }} · {{ $order->created_at->format('F d, Y g:i A') }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6" data-reveal="up" data-delay="100">
            <div class="bg-white border border-gray-200 rounded-sm p-6">
                <h2 class="font-semibold mb-4">Customer</h2>
                <div class="space-y-2 text-sm">
                    <p><span class="text-gray-500">Name:</span> {{ $order->customer_name }}</p>
                    <p><span class="text-gray-500">Email:</span> {{ $order->customer_email }}</p>
                    @if($order->customer_phone)<p><span class="text-gray-500">Phone:</span> {{ $order->customer_phone }}</p>@endif
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded-sm p-6">
                <h2 class="font-semibold mb-4">Shipping</h2>
                <div class="space-y-2 text-sm">
                    <p>{{ $order->shipping_address }}</p>
                    <p>{{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_zip }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-sm p-6 mt-6" data-reveal="up" data-delay="200">
            <h2 class="font-semibold mb-4">Order Items</h2>
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="text-left pb-3 font-semibold text-xs uppercase tracking-wider">Product</th>
                        <th class="text-center pb-3 font-semibold text-xs uppercase tracking-wider">Qty</th>
                        <th class="text-right pb-3 font-semibold text-xs uppercase tracking-wider">Price</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($order->items as $item)
                        <tr>
                            <td class="py-3">{{ $item->product->name }} @if($item->size)/ {{ $item->size }} @endif @if($item->color)/ {{ $item->color }} @endif</td>
                            <td class="py-3 text-center">{{ $item->quantity }}</td>
                            <td class="py-3 text-right font-semibold">${{ number_format($item->price * $item->quantity, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t border-gray-200">
                        <td colspan="2" class="pt-3 text-right font-semibold">Total</td>
                        <td class="pt-3 text-right font-bold">${{ number_format($order->total, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="bg-white border border-gray-200 rounded-sm p-6 mt-6" data-reveal="up" data-delay="300">
            <h2 class="font-semibold mb-4">Update Status</h2>
            <form action="{{ route('admin.order.update', $order) }}" method="POST" class="flex items-end gap-4">
                @csrf
                @method('PATCH')
                <div class="flex-1">
                    <label class="block text-sm font-medium mb-1">Current: <strong>{{ $order->status }}</strong></label>
                    <select name="status" class="w-full border border-gray-300 px-4 py-3 text-sm focus:outline-none focus:border-gray-950 transition rounded-sm">
                        <option value="pending" @if($order->status === 'pending') selected @endif>Pending</option>
                        <option value="confirmed" @if($order->status === 'confirmed') selected @endif>Confirmed</option>
                        <option value="processing" @if($order->status === 'processing') selected @endif>Processing</option>
                        <option value="shipped" @if($order->status === 'shipped') selected @endif>Shipped</option>
                        <option value="transit" @if($order->status === 'transit') selected @endif>In Transit</option>
                        <option value="delivered" @if($order->status === 'delivered') selected @endif>Delivered</option>
                        <option value="cancelled" @if($order->status === 'cancelled') selected @endif>Cancelled</option>
                    </select>
                </div>
                <button type="submit" class="bg-gray-950 text-white px-6 py-3 font-semibold uppercase tracking-wider text-sm hover:bg-gray-800 transition rounded-sm whitespace-nowrap">
                    Update
                </button>
            </form>
        </div>

        <div class="mt-8 text-center" data-reveal="up">
            <p class="text-xs text-gray-400">Customer can track this order at <a href="{{ route('tracking.index') }}" class="underline hover:text-gray-950">wuppi.com/tracking</a> with code <strong class="font-mono">{{ $order->order_number }}</strong></p>
        </div>
    </div>
@endsection
