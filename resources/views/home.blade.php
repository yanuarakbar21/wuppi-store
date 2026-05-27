@extends('layouts.app')

@section('title', 'Wuppi - Premium Business Clothing')

@section('content')
    <section class="relative bg-gray-950 text-white overflow-hidden min-h-screen flex items-center">
        <div id="hero-3d-canvas" data-mouse-parallax="0.3"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-gray-950 via-gray-950/40 to-transparent z-10"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full py-32 hero-content">
            <div class="max-w-xl">
                <div class="mb-6">
                    <span class="inline-block text-xs uppercase tracking-[0.25em] text-gray-400 mb-6">New Collection 2026</span>
                    <h1 class="text-7xl md:text-8xl font-bold tracking-tight mb-6 leading-none" data-split>Dress for Success</h1>
                    <p class="text-lg md:text-xl text-gray-300 mb-10 leading-relaxed" data-reveal-text>Premium business clothing crafted for the modern professional. Sharp, comfortable, timeless.</p>
                    <div class="flex gap-4" data-stagger>
                        <a href="{{ route('shop.index') }}" class="bg-white text-gray-950 px-8 py-3 font-semibold uppercase tracking-wider text-sm hover:bg-gray-200 transition btn-shimmer relative overflow-hidden" data-magnetic data-ripple>Shop Now</a>
                        <a href="{{ route('about') }}" class="border border-white/30 text-white px-8 py-3 font-semibold uppercase tracking-wider text-sm hover:bg-white/10 transition relative overflow-hidden" data-magnetic data-ripple>Learn More</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="absolute bottom-10 left-1/2 -translate-x-1/2 z-20" data-speed="0.1">
            <div class="flex flex-col items-center gap-2 text-white/30 text-xs uppercase tracking-[0.2em]">
                <span>Scroll</span>
                <svg class="w-4 h-4 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                </svg>
            </div>
        </div>
    </section>

    <section class="py-28">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-xs uppercase tracking-[0.2em] text-gray-400 mb-4 block" data-reveal="up">Curated Collection</span>
                <h2 class="text-5xl md:text-6xl font-bold mb-4" data-split>Featured Collection</h2>
                <p class="text-gray-600 max-w-xl mx-auto text-lg" data-reveal="up">Curated pieces to elevate your professional wardrobe.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8" data-stagger>
                @forelse($featuredProducts as $product)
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
                                    <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                                <span class="bg-white text-gray-950 text-xs uppercase tracking-wider px-4 py-2 font-semibold rounded-sm backdrop-blur-sm">View Details</span>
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
                    <div class="col-span-full text-center py-12 text-gray-500">
                        <p class="text-lg">Featured collection coming soon.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="bg-gray-50 py-28">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16" data-reveal="up">
                <span class="text-xs uppercase tracking-[0.2em] text-gray-400 mb-4 block">Why Wuppi</span>
                <h2 class="text-5xl font-bold mb-4" data-split>Built for Excellence</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12" data-stagger>
                <div class="text-center group">
                    <div class="w-16 h-16 bg-gray-950 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 group-hover:rotate-12 transition duration-500">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div class="text-4xl font-bold text-gray-950 mb-2"><span data-count-to="15" data-count-suffix="+">0</span> Years</div>
                    <h3 class="font-semibold text-lg mb-2">Premium Quality</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Finest materials and craftsmanship in every piece.</p>
                </div>
                <div class="text-center group">
                    <div class="w-16 h-16 bg-gray-950 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 group-hover:rotate-12 transition duration-500">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10v10"/>
                        </svg>
                    </div>
                    <div class="text-4xl font-bold text-gray-950 mb-2"><span data-count-to="50" data-count-suffix="K+">0</span></div>
                    <h3 class="font-semibold text-lg mb-2">Perfect Fit</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Tailored cuts designed for the modern silhouette.</p>
                </div>
                <div class="text-center group">
                    <div class="w-16 h-16 bg-gray-950 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 group-hover:rotate-12 transition duration-500">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="text-4xl font-bold text-gray-950 mb-2"><span data-count-to="99" data-count-suffix="%">0</span></div>
                    <h3 class="font-semibold text-lg mb-2">Satisfaction</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Free delivery on orders over $200.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-28 bg-gray-50" data-reveal="up">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="text-xs uppercase tracking-[0.2em] text-gray-400 mb-4 block">Testimonials</span>
            <h2 class="text-4xl font-bold mb-16" data-split>What Our Clients Say</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8" data-stagger>
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 text-left">
                    <div class="flex gap-1 mb-4">
                        @for($i=0;$i<5;$i++) <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <p class="text-gray-600 text-sm leading-relaxed mb-4">"The quality of Wuppi suits is outstanding. I've never felt more confident in a boardroom. The fit is perfect right out of the box."</p>
                    <p class="font-semibold text-sm">James Mitchell</p>
                    <p class="text-gray-400 text-xs">CEO, Mitchell Enterprises</p>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 text-left">
                    <div class="flex gap-1 mb-4">
                        @for($i=0;$i<5;$i++) <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <p class="text-gray-600 text-sm leading-relaxed mb-4">"Their shirts are incredibly comfortable and maintain their shape even after repeated washing. A staple in my wardrobe."</p>
                    <p class="font-semibold text-sm">Sarah Chen</p>
                    <p class="text-gray-400 text-xs">Partner, Chen &amp; Associates</p>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 text-left">
                    <div class="flex gap-1 mb-4">
                        @for($i=0;$i<5;$i++) <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <p class="text-gray-600 text-sm leading-relaxed mb-4">"Fast shipping and beautiful packaging. The overcoat I ordered exceeded all expectations. Will definitely be a returning customer."</p>
                    <p class="font-semibold text-sm">David Park</p>
                    <p class="text-gray-400 text-xs">Managing Director, Park Capital</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-28 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mx-auto text-center">
                <span class="text-xs uppercase tracking-[0.2em] text-gray-400 mb-4 block" data-reveal-text>Stay Connected</span>
                <h2 class="text-4xl font-bold mb-4" data-split>Join the Wuppi Community</h2>
                <p class="text-gray-600 mb-10" data-reveal-text>Subscribe for exclusive access to new collections, private sales, and style inspiration.</p>
                <div data-reveal="up">
                    <form id="newsletter-form" class="flex flex-col sm:flex-row gap-3 max-w-md mx-auto" onsubmit="handleNewsletter(event)">
                        @csrf
                        <input type="email" id="newsletter-email" placeholder="Enter your email" required
                               class="flex-1 border border-gray-300 px-4 py-3 text-sm focus:outline-none focus:border-gray-950 transition rounded-sm">
                        <button type="submit" class="bg-gray-950 text-white px-6 py-3 font-semibold uppercase tracking-wider text-sm hover:bg-gray-800 transition btn-shimmer rounded-sm relative overflow-hidden" data-magnetic data-ripple>Subscribe</button>
                    </form>
                </div>
                <div id="newsletter-success" class="hidden" style="display:none;">
                    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6" id="success-icon-wrap" style="transform:scale(0);">
                        <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-2" data-split>Welcome to the Family!</h3>
                    <p class="text-gray-500">You've joined the Wuppi community. Stay tuned for exclusive offers and early access to new collections.</p>
                </div>
            </div>
        </div>
    </section>

    <style>
        @keyframes successPop { 0% { transform: scale(0) rotate(-10deg); opacity: 0; } 60% { transform: scale(1.2) rotate(3deg); } 100% { transform: scale(1) rotate(0deg); opacity: 1; } }
        @keyframes successContent { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .success-pop { animation: successPop 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .success-content { animation: successContent 0.6s cubic-bezier(0.16, 1, 0.3, 1) 0.3s both; }
        .form-fade-out { animation: formFadeOut 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards !important; }
        @keyframes formFadeOut { to { opacity: 0; transform: translateY(-20px) scale(0.95); } }
    </style>
    <script>
        function handleNewsletter(e) {
            e.preventDefault();
            const email = document.getElementById('newsletter-email').value;
            if (!email) return;

            const form = document.getElementById('newsletter-form');
            const success = document.getElementById('newsletter-success');

            form.classList.add('form-fade-out');
            form.style.pointerEvents = 'none';

            setTimeout(() => {
                form.style.display = 'none';
                success.style.display = 'block';
                const iconWrap = document.getElementById('success-icon-wrap');
                iconWrap.classList.add('success-pop');

                setTimeout(() => {
                    const headings = success.querySelectorAll('[data-split]');
                    headings.forEach((el) => {
                        if (window.animator && window.animator.splitText) {
                            window.animator.splitText(el);
                            const letters = el.querySelectorAll('.letter');
                            letters.forEach((l, i) => {
                                l.style.opacity = '0';
                                l.style.transform = 'translateY(40px)';
                                setTimeout(() => {
                                    l.style.transition = 'all 0.5s cubic-bezier(0.16,1,0.3,1)';
                                    l.style.opacity = '1';
                                    l.style.transform = 'translateY(0)';
                                }, 50 + i * 30);
                            });
                        }
                    });
                    const p = success.querySelector('p');
                    if (p) { p.classList.add('success-content'); }
                }, 200);
            }, 500);
        }
    </script>

    <section class="py-28" data-reveal="scale">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gray-950 text-white rounded-3xl p-16 md:p-24 text-center relative overflow-hidden" data-scale-in>
                <div class="absolute inset-0 opacity-[0.03]">
                    <div class="absolute top-10 left-10 w-40 h-40 border border-white rounded-full"></div>
                    <div class="absolute bottom-10 right-10 w-60 h-60 border border-white rounded-full"></div>
                    <div class="absolute top-1/2 left-1/3 w-20 h-20 border border-white rounded-full"></div>
                </div>
                <div class="relative z-10">
                    <h2 class="text-5xl md:text-7xl font-bold mb-6" data-split>Elevate Your Style</h2>
                    <p class="text-gray-300 text-lg max-w-xl mx-auto mb-10" data-reveal="up">Join thousands of professionals who trust Wuppi for their wardrobe.</p>
                    <a href="{{ route('shop.index') }}" class="inline-block bg-white text-gray-950 px-10 py-4 font-semibold uppercase tracking-wider text-sm hover:bg-gray-200 transition btn-shimmer rounded-sm" data-magnetic>Explore Collection</a>
                </div>
            </div>
        </div>
    </section>
@endsection
