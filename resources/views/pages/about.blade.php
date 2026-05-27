@extends('layouts.app')

@section('title', 'About - Wuppi')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-16">
        <h1 class="text-5xl font-bold mb-8" data-anim="fade-up">About Wuppi</h1>

        <div class="prose prose-gray max-w-none">
            <p class="text-xl text-gray-600 leading-relaxed mb-8" data-anim="fade-up" data-delay="100">Founded with a simple mission: to create business clothing that doesn't compromise on style, comfort, or quality.</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 my-16">
                <div data-anim="fade-right">
                    <h2 class="text-3xl font-bold mb-4">Our Story</h2>
                    <p class="text-gray-600 leading-relaxed">Wuppi was born from the belief that what you wear matters. In a world of fast fashion, we chose a different path — one of craftsmanship, quality materials, and timeless design. Every piece in our collection is thoughtfully designed to help you look your best, feel confident, and make a lasting impression.</p>
                </div>
                <div data-anim="fade-left" data-delay="200">
                    <h2 class="text-3xl font-bold mb-4">Our Craft</h2>
                    <p class="text-gray-600 leading-relaxed">We source the finest fabrics from around the world and work with master tailors who share our commitment to excellence. From the perfect shoulder fit to the ideal trouser break, every detail is considered. The result is clothing that moves with you, lasts for years, and never goes out of style.</p>
                </div>
            </div>

            <div class="bg-gray-50 rounded-2xl p-12 my-16 text-center" data-anim="scale-up">
                <h2 class="text-3xl font-bold mb-4">Our Values</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-10">
                    <div data-anim="fade-up">
                        <h3 class="font-bold text-lg mb-2">Quality First</h3>
                        <p class="text-gray-600 text-sm">We never compromise on materials or craftsmanship.</p>
                    </div>
                    <div data-anim="fade-up" data-delay="150">
                        <h3 class="font-bold text-lg mb-2">Timeless Design</h3>
                        <p class="text-gray-600 text-sm">Classic styles that transcend seasonal trends.</p>
                    </div>
                    <div data-anim="fade-up" data-delay="300">
                        <h3 class="font-bold text-lg mb-2">Sustainable Practice</h3>
                        <p class="text-gray-600 text-sm">Responsible sourcing and production for a better future.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
