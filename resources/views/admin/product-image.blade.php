@extends('layouts.app')

@section('title', 'Product Image - Wuppi Admin')

@section('content')
    <div class="max-w-lg mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-16">
        <div class="mb-8" data-reveal="up">
            <a href="{{ route('admin.dashboard') }}" class="text-sm text-gray-500 hover:text-gray-950 underline underline-offset-2 mb-4 inline-block">← Dashboard</a>
            <h1 class="text-3xl font-bold mt-2">{{ $product->name }}</h1>
            <p class="text-gray-500 text-sm mt-1">Update product image</p>
        </div>

        <div class="bg-white border border-gray-200 rounded-sm p-8" data-reveal="up">
            @if($product->image)
                <div class="mb-6">
                    <p class="text-sm font-semibold mb-2">Current Image</p>
                    <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full max-w-xs rounded-sm border border-gray-200">
                </div>
            @endif

            <form method="POST" action="{{ route('admin.product.image.upload', $product) }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-6">
                    <label class="block text-sm font-semibold uppercase tracking-wider mb-2">Upload New Image</label>
                    <input type="file" name="image" required accept="image/jpeg,image/png,image/gif,image/webp"
                           class="w-full border border-gray-300 px-4 py-3 text-sm focus:outline-none focus:border-gray-950 transition rounded-sm">
                    <p class="text-xs text-gray-400 mt-1">Max 2MB. Format: JPEG, PNG, GIF, WebP</p>
                </div>
                <button type="submit" class="w-full bg-gray-950 text-white py-3 font-semibold uppercase tracking-wider text-sm hover:bg-gray-800 transition rounded-sm">Upload</button>
            </form>
        </div>
    </div>
@endsection
