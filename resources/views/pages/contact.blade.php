@extends('layouts.app')

@section('title', 'Contact - Wuppi')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-16">
        <h1 class="text-5xl font-bold mb-4" data-anim="fade-up">Get in Touch</h1>
        <p class="text-xl text-gray-600 mb-16" data-anim="fade-up" data-delay="100">Have a question? We'd love to hear from you.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-16">
            <div data-anim="fade-right">
                <form class="space-y-6">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold uppercase tracking-wider mb-2">Name</label>
                        <input type="text" class="w-full border border-gray-300 px-4 py-3 focus:outline-none focus:border-gray-950 transition rounded-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold uppercase tracking-wider mb-2">Email</label>
                        <input type="email" class="w-full border border-gray-300 px-4 py-3 focus:outline-none focus:border-gray-950 transition rounded-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold uppercase tracking-wider mb-2">Message</label>
                        <textarea rows="5" class="w-full border border-gray-300 px-4 py-3 focus:outline-none focus:border-gray-950 transition rounded-sm"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-gray-950 text-white py-4 font-semibold uppercase tracking-wider text-sm hover:bg-gray-800 transition btn-shimmer rounded-sm" data-magnetic>Send Message</button>
                </form>
            </div>

            <div data-anim="fade-left" data-delay="200">
                <h2 class="text-lg font-semibold mb-6">Contact Information</h2>
                <div class="space-y-6">
                    <div>
                        <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500 mb-1">Email</h3>
                        <p class="text-gray-900">hello@wuppi.com</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500 mb-1">Phone</h3>
                        <p class="text-gray-900">+1 (555) 123-4567</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500 mb-1">Address</h3>
                        <p class="text-gray-900">245 Fashion Avenue<br>New York, NY 10001<br>United States</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500 mb-1">Hours</h3>
                        <p class="text-gray-900">Monday - Friday: 9AM - 6PM EST<br>Saturday: 10AM - 4PM EST<br>Sunday: Closed</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
