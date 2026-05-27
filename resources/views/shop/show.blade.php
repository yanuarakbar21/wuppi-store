@extends('layouts.app')

@section('title', $product->name . ' - Wuppi')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-16">
        <nav class="text-sm text-gray-500 mb-8" data-reveal="up">
            <a href="{{ route('shop.index') }}" class="hover:text-gray-950 transition">Shop</a>
            <span class="mx-2">/</span>
            <a href="{{ route('shop.category', $product->category) }}" class="hover:text-gray-950 transition">{{ $product->category->name }}</a>
            <span class="mx-2">/</span>
            <span class="text-gray-950">{{ $product->name }}</span>
        </nav>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <div data-reveal="left">
                @if($product->colors)
                    <div id="product-3d-viewer" class="bg-gradient-to-br from-gray-100 to-gray-50 aspect-square rounded-sm overflow-hidden"></div>
                @elseif($product->image)
                    <div class="aspect-square rounded-sm overflow-hidden bg-gray-100">
                        <img src="{{ $product->image }}" alt="{{ $product->name }}"
                             class="w-full h-full object-cover hover:scale-105 transition duration-700">
                    </div>
                @else
                    <div class="aspect-square rounded-sm overflow-hidden bg-gray-100 flex items-center justify-center text-gray-400">
                        <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 7l8-4 8 4m-8 4l8-4m-8 4l-8-4m16 0v10l-8 4m0-10v10"/>
                        </svg>
                    </div>
                @endif
            </div>

            <div data-reveal="right" data-delay="200">
                <p class="text-sm text-gray-500 uppercase tracking-wider mb-2">{{ $product->category->name }}</p>
                <h1 class="text-4xl font-bold mb-4">{{ $product->name }}</h1>

                <p class="text-3xl font-semibold mb-6">
                    @if($product->sale_price)
                        <span class="text-red-600">${{ number_format($product->sale_price, 2) }}</span>
                        <span class="text-gray-400 line-through ml-3 text-lg">${{ number_format($product->price, 2) }}</span>
                    @else
                        ${{ number_format($product->price, 2) }}
                    @endif
                </p>

                <p class="text-gray-600 leading-relaxed mb-8">{{ $product->description }}</p>

                <form action="{{ route('cart.add', $product) }}" method="POST">
                    @csrf

                    @if($product->sizes)
                        <div class="mb-6">
                            <label class="block text-sm font-semibold uppercase tracking-wider mb-3">Size</label>
                            <div class="flex flex-wrap gap-3">
                                @foreach($product->sizes as $size)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="size" value="{{ $size }}" class="peer sr-only">
                                        <span class="block px-4 py-2 border border-gray-300 text-sm peer-checked:bg-gray-950 peer-checked:text-white peer-checked:border-gray-950 hover:border-gray-950 transition rounded-sm">{{ $size }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($product->colors)
                        <div class="mb-6">
                            <label class="block text-sm font-semibold uppercase tracking-wider mb-3">Color <span class="text-gray-400 font-normal normal-case" id="selected-color-label">— select a color</span></label>
                            <div class="flex flex-wrap gap-3">
                                @foreach($product->colors as $color)
                                    @php
                                        $colorMap = [
                                            'Navy' => '#0a1628', 'Charcoal' => '#2d2d2d', 'Black' => '#0a0a0a',
                                            'Light Grey' => '#8a8a8a', 'Tan' => '#c4a882', 'White' => '#e8e0d4',
                                            'Light Blue' => '#8ab4d4', 'Pink' => '#d4a0b0', 'Striped Blue' => '#4a7a9a',
                                            'Ivory' => '#f0e8dc', 'Pale Blue' => '#aac8e0', 'Blue' => '#2a4a7a',
                                            'Grey' => '#6a6a6a', 'Burgundy' => '#4a1a2a', 'Forest Green' => '#1a3a2a',
                                            'Silver' => '#b0b0b0', 'Dark Brown' => '#3a2a1a', 'Khaki' => '#b4a88a',
                                            'Olive' => '#5a6a3a', 'Stone' => '#8a8a7a', 'Camel' => '#c4a070',
                                            'Gold' => '#c4a040', 'Black Onyx' => '#0a0a0a',
                                        ];
                                        $hex = $colorMap[$color] ?? '#cccccc';
                                    @endphp
                                    <label class="cursor-pointer">
                                        <input type="radio" name="color" value="{{ $color }}" class="peer sr-only" data-color-name="{{ $color }}">
                                        <span class="color-swatch block w-8 h-8 rounded-full border-2 border-gray-200 peer-checked:border-gray-950 peer-checked:ring-2 peer-checked:ring-white peer-checked:ring-offset-1 transition-all duration-300"
                                              style="background: {{ $hex }}" title="{{ $color }}"></span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="mb-8">
                        <label class="block text-sm font-semibold uppercase tracking-wider mb-3">Quantity</label>
                        <div class="flex items-center gap-3">
                            <button type="button" onclick="this.parentNode.querySelector('input').stepDown()" class="w-10 h-10 border border-gray-300 flex items-center justify-center hover:border-gray-950 transition rounded-sm text-lg leading-none">−</button>
                            <input type="number" name="quantity" value="1" min="1" max="99" class="w-16 border border-gray-300 px-3 py-2 text-center rounded-sm [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none">
                            <button type="button" onclick="this.parentNode.querySelector('input').stepUp()" class="w-10 h-10 border border-gray-300 flex items-center justify-center hover:border-gray-950 transition rounded-sm text-lg leading-none">+</button>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-gray-950 text-white py-4 font-semibold uppercase tracking-wider text-sm hover:bg-gray-800 transition btn-shimmer rounded-sm" data-magnetic data-sparkle>
                        Add to Cart
                    </button>
                </form>
            </div>
        </div>

        @if($relatedProducts->isNotEmpty())
            <section class="mt-24" data-reveal="up">
                <h2 class="text-3xl font-bold mb-8" data-split>You May Also Like</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8" data-stagger>
                    @foreach($relatedProducts as $related)
                        <a href="{{ route('shop.show', $related) }}" class="group product-card" data-tilt>
                            <div class="relative bg-gray-100 aspect-[3/4] mb-4 overflow-hidden rounded-sm">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition duration-500 z-10"></div>
                                @if($related->image)
                                    <img src="{{ $related->image }}" alt="{{ $related->name }}"
                                         class="w-full h-full object-cover transition duration-700 group-hover:scale-105"
                                         loading="lazy">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 7l8-4 8 4m-8 4l8-4m-8 4l-8-4m16 0v10l-8 4m0-10v10"/>
                                        </svg>
                                    </div>
                                @endif
                                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition duration-500 z-20">
                                    <span class="bg-white text-gray-950 text-xs uppercase tracking-wider px-4 py-2 font-semibold rounded-sm backdrop-blur-sm">View</span>
                                </div>
                                <div data-tilt-glare></div>
                            </div>
                            <div class="tilt-content">
                                <h3 class="font-semibold text-sm uppercase tracking-wider group-hover:text-gray-600 transition">{{ $related->name }}</h3>
                                <p class="font-semibold mt-1">
                                    @if($related->sale_price)
                                        <span class="text-red-600">${{ number_format($related->sale_price, 2) }}</span>
                                    @else
                                        ${{ number_format($related->price, 2) }}
                                    @endif
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    <script>
    document.querySelectorAll('input[name="color"]').forEach((radio) => {
        radio.addEventListener('change', function() {
            const label = document.getElementById('selected-color-label');
            if (label && this.checked) {
                label.textContent = '— ' + this.value;
            }
        });
    });
    </script>
@endsection
