@extends('layouts.app')

@section('title', 'Shop - Wuppi')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-16">
        <div class="flex flex-col md:flex-row gap-12">
            <aside class="md:w-56 shrink-0" data-anim="fade-right">
                <h2 class="font-bold uppercase tracking-wider text-sm mb-6">Categories</h2>
                <ul class="space-y-3">
                    <li>
                        <a href="{{ route('shop.index') }}"
                           class="text-sm transition {{ request()->routeIs('shop.index') && !request()->route('category') ? 'text-gray-950 font-semibold' : 'text-gray-500 hover:text-gray-950' }}">
                            All
                        </a>
                    </li>
                    @foreach($categories as $cat)
                        <li>
                            <a href="{{ route('shop.category', $cat) }}"
                               class="text-sm transition {{ isset($category) && $category->id === $cat->id ? 'text-gray-950 font-semibold' : 'text-gray-500 hover:text-gray-950' }}">
                                {{ $cat->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </aside>

            <div class="flex-1">
                <div class="mb-8" data-reveal="up">
                    <h1 class="text-4xl font-bold">
                        @isset($category)
                            {{ $category->name }}
                        @else
                            All Products
                        @endisset
                    </h1>
                    @isset($category)
                        <p class="text-gray-600 mt-2">{{ $category->description }}</p>
                    @endisset
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8" data-stagger>
                    @forelse($products as $product)
                        <a href="{{ route('shop.show', $product) }}" class="group product-card" data-tilt data-parallax-tilt>
                            <div class="relative bg-gray-100 aspect-[3/4] mb-4 overflow-hidden rounded-sm" data-reveal-img>
                                <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent opacity-0 group-hover:opacity-100 transition duration-500 z-10"></div>
                                <div class="shimmer-overlay"></div>
                                @if($product->image)
                                    <img src="{{ $product->image }}" alt="{{ $product->name }}"
                                         class="product-card-img w-full h-full object-cover"
                                         loading="lazy">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                                        <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 7l8-4 8 4m-8 4l8-4m-8 4l-8-4m16 0v10l-8 4m0-10v10"/>
                                        </svg>
                                    </div>
                                @endif
                                <div class="absolute top-4 left-4 z-20">
                                    @if($product->sale_price)
                                        <span class="bg-red-600 text-white text-xs px-2 py-1 font-semibold uppercase tracking-wider rounded-sm">Sale</span>
                                    @endif
                                </div>
                                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition duration-500 z-20">
                                    <span class="bg-white text-gray-950 text-xs uppercase tracking-wider px-4 py-2 font-semibold rounded-sm backdrop-blur-sm">Quick View</span>
                                </div>
                                <div data-tilt-glare></div>
                            </div>
                            <div class="tilt-content">
                                <h3 class="font-semibold text-sm uppercase tracking-wider group-hover:text-gray-600 transition">{{ $product->name }}</h3>
                                <p class="text-gray-500 text-sm mt-1">{{ $product->category->name }}</p>
                                <p class="font-semibold mt-1">
                                    @if($product->sale_price)
                                        <span class="text-red-600">${{ number_format($product->sale_price, 2) }}</span>
                                        <span class="text-gray-400 line-through ml-2">${{ number_format($product->price, 2) }}</span>
                                    @else
                                        ${{ number_format($product->price, 2) }}
                                    @endif
                                </p>
                            </div>
                        </a>
                    @empty
                        <div class="col-span-full text-center py-16 text-gray-500">
                            <p class="text-lg">No products found.</p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-12" data-reveal="up">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
