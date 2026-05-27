@extends('layouts.app')

@section('title', 'Admin Login - Wuppi')

@section('content')
    <div class="max-w-sm mx-auto px-4 pt-24 pb-16">
        <div class="text-center mb-10" data-reveal="up">
            <h1 class="text-2xl font-bold tracking-widest">WUPPI</h1>
            <p class="text-gray-500 text-sm mt-2">Admin Panel</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-sm p-8" data-reveal="up" data-delay="100">
            <form method="GET" action="{{ route('admin.dashboard') }}">
                <div class="mb-6">
                    <label class="block text-sm font-semibold uppercase tracking-wider mb-2">Access Token</label>
                    <input type="password" name="token" required
                           class="w-full border border-gray-300 px-4 py-3 text-sm focus:outline-none focus:border-gray-950 transition rounded-sm"
                           placeholder="Enter admin token">
                </div>
                <button type="submit" class="w-full bg-gray-950 text-white py-3 font-semibold uppercase tracking-wider text-sm hover:bg-gray-800 transition rounded-sm">
                    Login
                </button>
            </form>
        </div>
    </div>
@endsection
