@extends('layouts.app')

@section('title', 'Admin Dashboard - Wuppi')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-16">
        <div class="flex items-center justify-between mb-10">
            <h1 class="text-3xl font-bold" data-reveal="up">Dashboard</h1>
            <a href="{{ route('shop.index') }}" class="text-sm text-gray-500 hover:text-gray-950 underline underline-offset-2">View Site →</a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-10" data-stagger>
            <div class="bg-white border border-gray-200 rounded-sm p-6">
                <p class="text-3xl font-bold" data-count="{{ $stats['total'] }}">0</p>
                <p class="text-sm text-gray-500 mt-1">Total Orders</p>
            </div>
            <div class="bg-white border border-gray-200 rounded-sm p-6">
                <p class="text-3xl font-bold text-green-700" data-count="{{ $stats['delivered'] }}">0</p>
                <p class="text-sm text-gray-500 mt-1">Delivered</p>
            </div>
            <div class="bg-white border border-gray-200 rounded-sm p-6">
                <p class="text-3xl font-bold text-yellow-700" data-count="{{ $stats['processing'] + $stats['confirmed'] }}">0</p>
                <p class="text-sm text-gray-500 mt-1">In Progress</p>
            </div>
            <div class="bg-white border border-gray-200 rounded-sm p-6">
                <p class="text-3xl font-bold">${{ number_format($stats['revenue'], 0) }}</p>
                <p class="text-sm text-gray-500 mt-1">Total Revenue</p>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-10" data-stagger>
            <div class="bg-orange-50 border border-orange-200 rounded-sm p-4 text-center">
                <p class="text-xl font-bold text-orange-700" data-count="{{ $stats['pending'] }}">0</p>
                <p class="text-xs text-orange-600">Pending</p>
            </div>
            <div class="bg-indigo-50 border border-indigo-200 rounded-sm p-4 text-center">
                <p class="text-xl font-bold text-indigo-700" data-count="{{ $stats['confirmed'] }}">0</p>
                <p class="text-xs text-indigo-600">Confirmed</p>
            </div>
            <div class="bg-yellow-50 border border-yellow-200 rounded-sm p-4 text-center">
                <p class="text-xl font-bold text-yellow-700" data-count="{{ $stats['processing'] }}">0</p>
                <p class="text-xs text-yellow-600">Processing</p>
            </div>
            <div class="bg-blue-50 border border-blue-200 rounded-sm p-4 text-center">
                <p class="text-xl font-bold text-blue-700" data-count="{{ $stats['shipped'] }}">0</p>
                <p class="text-xs text-blue-600">Shipped</p>
            </div>
            <div class="bg-cyan-50 border border-cyan-200 rounded-sm p-4 text-center">
                <p class="text-xl font-bold text-cyan-700" data-count="{{ $stats['transit'] }}">0</p>
                <p class="text-xs text-cyan-600">In Transit</p>
            </div>
            <div class="bg-red-50 border border-red-200 rounded-sm p-4 text-center">
                <p class="text-xl font-bold text-red-700" data-count="{{ $stats['cancelled'] }}">0</p>
                <p class="text-xs text-red-600">Cancelled</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10" data-stagger>
            <a href="{{ route('admin.orders') }}" class="bg-gray-950 text-white p-8 rounded-sm hover:bg-gray-800 transition group">
                <h3 class="font-bold text-lg mb-2">Manage Orders</h3>
                <p class="text-gray-400 text-sm">View, filter, search, and update order statuses.</p>
                <span class="inline-block mt-4 text-xs uppercase tracking-wider border-b border-white pb-0.5 group-hover:pb-1 transition-all">Go to Orders →</span>
            </a>
            <a href="{{ route('admin.orders.export') }}" class="bg-white border border-gray-200 p-8 rounded-sm hover:border-gray-950 transition group">
                <h3 class="font-bold text-lg mb-2">Export Orders</h3>
                <p class="text-gray-500 text-sm">Download all orders as CSV for further analysis.</p>
                <span class="inline-block mt-4 text-xs uppercase tracking-wider border-b border-gray-950 pb-0.5 group-hover:pb-1 transition-all">Download CSV →</span>
            </a>
        </div>

        <div class="bg-white border border-gray-200 rounded-sm p-6" data-reveal="up">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-lg">Recent Orders</h2>
                <a href="{{ route('admin.orders') }}" class="text-sm text-gray-500 hover:text-gray-950 underline underline-offset-2">View All</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="text-left px-4 py-3 font-semibold text-xs uppercase tracking-wider">Order #</th>
                            <th class="text-left px-4 py-3 font-semibold text-xs uppercase tracking-wider">Customer</th>
                            <th class="text-left px-4 py-3 font-semibold text-xs uppercase tracking-wider">Total</th>
                            <th class="text-left px-4 py-3 font-semibold text-xs uppercase tracking-wider">Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($orders->take(10) as $order)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3 font-mono text-xs">{{ $order->order_number }}</td>
                                <td class="px-4 py-3">{{ $order->customer_name }}</td>
                                <td class="px-4 py-3 font-semibold">${{ number_format($order->total, 2) }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-block px-2 py-0.5 text-xs font-semibold uppercase tracking-wider rounded-sm
                                        @if($order->status === 'delivered') bg-green-100 text-green-700
                                        @elseif(in_array($order->status, ['shipped','transit'])) bg-blue-100 text-blue-700
                                        @elseif($order->status === 'confirmed') bg-indigo-100 text-indigo-700
                                        @elseif($order->status === 'processing') bg-yellow-100 text-yellow-700
                                        @elseif($order->status === 'cancelled') bg-red-100 text-red-700
                                        @else bg-gray-100 text-gray-700 @endif">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('admin.order.edit', $order) }}" class="text-xs font-semibold uppercase tracking-wider text-gray-500 hover:text-gray-950 transition">Edit</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6 text-center">
            <form action="{{ route('admin.logout') }}" method="POST" class="inline-block">
                @csrf
                <button type="submit" class="text-xs text-gray-400 hover:text-red-500 underline underline-offset-2 transition">Logout</button>
            </form>
        </div>
    </div>
@endsection
