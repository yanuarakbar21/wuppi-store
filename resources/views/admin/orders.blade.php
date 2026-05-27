@extends('layouts.app')

@section('title', 'Orders - Wuppi Admin')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-16">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4" data-reveal="up">
            <div>
                <h1 class="text-3xl font-bold">All Orders</h1>
                <p class="text-gray-500 text-sm mt-1">{{ $orders->total() }} total orders</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.orders.export') }}" class="border border-gray-300 text-gray-700 px-4 py-2 text-sm font-semibold uppercase tracking-wider hover:bg-gray-50 transition rounded-sm">Export CSV</a>
                <a href="{{ route('admin.dashboard') }}" class="text-sm text-gray-500 hover:text-gray-950 underline underline-offset-2 self-center">← Dashboard</a>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.orders') }}" class="mb-6 flex flex-col sm:flex-row gap-3" data-reveal="up">
            <input type="text" name="search" placeholder="Search by order #, name, or email..." value="{{ $search ?? '' }}"
                   class="flex-1 border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:border-gray-950 transition rounded-sm">
            <select name="status" class="border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:border-gray-950 transition rounded-sm">
                <option value="all" {{ ($status ?? 'all') === 'all' ? 'selected' : '' }}>All Status</option>
                <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="confirmed" {{ $status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                <option value="processing" {{ $status === 'processing' ? 'selected' : '' }}>Processing</option>
                <option value="shipped" {{ $status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                <option value="transit" {{ $status === 'transit' ? 'selected' : '' }}>In Transit</option>
                <option value="delivered" {{ $status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
            <button type="submit" class="bg-gray-950 text-white px-6 py-2.5 text-sm font-semibold uppercase tracking-wider hover:bg-gray-800 transition rounded-sm">Filter</button>
            @if(request('search') || (request('status') && request('status') !== 'all'))
                <a href="{{ route('admin.orders') }}" class="text-sm text-gray-500 hover:text-gray-950 underline underline-offset-2 self-center">Clear</a>
            @endif
        </form>

        <div class="bg-white border border-gray-200 rounded-sm overflow-hidden" data-reveal="up">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="text-left px-6 py-3 font-semibold text-xs uppercase tracking-wider">Order #</th>
                            <th class="text-left px-6 py-3 font-semibold text-xs uppercase tracking-wider">Customer</th>
                            <th class="text-left px-6 py-3 font-semibold text-xs uppercase tracking-wider">Destination</th>
                            <th class="text-left px-6 py-3 font-semibold text-xs uppercase tracking-wider">Total</th>
                            <th class="text-left px-6 py-3 font-semibold text-xs uppercase tracking-wider">Status</th>
                            <th class="text-left px-6 py-3 font-semibold text-xs uppercase tracking-wider">Date</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($orders as $order)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-mono text-xs">{{ $order->order_number }}</td>
                                <td class="px-6 py-4">
                                    <p class="font-medium">{{ $order->customer_name }}</p>
                                    <p class="text-xs text-gray-400">{{ $order->customer_email }}</p>
                                </td>
                                <td class="px-6 py-4 text-xs">{{ $order->shipping_city }}, {{ $order->shipping_state }}</td>
                                <td class="px-6 py-4 font-semibold">${{ number_format($order->total, 2) }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-block px-2 py-1 text-xs font-semibold uppercase tracking-wider rounded-sm
                                        @if($order->status === 'delivered') bg-green-100 text-green-700
                                        @elseif(in_array($order->status, ['shipped','transit'])) bg-blue-100 text-blue-700
                                        @elseif($order->status === 'confirmed') bg-indigo-100 text-indigo-700
                                        @elseif($order->status === 'processing') bg-yellow-100 text-yellow-700
                                        @elseif($order->status === 'cancelled') bg-red-100 text-red-700
                                        @else bg-gray-100 text-gray-700 @endif">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-500">{{ $order->created_at->format('M d, Y') }}</td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.order.edit', $order) }}"
                                       class="text-xs font-semibold uppercase tracking-wider bg-gray-950 text-white px-3 py-1.5 rounded-sm hover:bg-gray-800 transition">Update</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-500">No orders found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($orders->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
