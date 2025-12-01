@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <!-- Header Section -->
    <section class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-800 mb-4">Kategori Quote</h1>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto">
            Temukan quote inspirasi berdasarkan kategori yang paling sesuai dengan kebutuhan Anda
        </p>
    </section>

    <!-- Category Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-12">
        <!-- Total Quotes -->
        <div class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl p-6 text-white text-center">
            <div class="text-3xl font-bold mb-2">{{ $totalQuotes }}</div>
            <div class="text-blue-100">Total Quotes</div>
        </div>

        <!-- Active Categories -->
        <div class="bg-gradient-to-r from-green-500 to-teal-600 rounded-2xl p-6 text-white text-center">
            <div class="text-3xl font-bold mb-2">{{ count($categories) }}</div>
            <div class="text-green-100">Kategori</div>
        </div>

        <!-- Favorite Quotes -->
        <div class="bg-gradient-to-r from-pink-500 to-rose-600 rounded-2xl p-6 text-white text-center">
            <div class="text-3xl font-bold mb-2">{{ $favoriteQuotes }}</div>
            <div class="text-pink-100">Quote Favorit</div>
        </div>

        <!-- Popular Category -->
        <div class="bg-gradient-to-r from-orange-500 to-red-600 rounded-2xl p-6 text-white text-center">
            <div class="text-3xl font-bold mb-2">{{ $popularCategory }}</div>
            <div class="text-orange-100">Kategori Populer</div>
        </div>
    </div>

    <!-- Categories Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($categories as $category)
        <a href="{{ url('/categories/' . $category['slug']) }}" class="block transform transition-all duration-300 hover:scale-105">
            <div class="bg-white rounded-2xl p-6 shadow-lg border-l-4 {{ $category['borderColor'] }}">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center">
                        <div class="{{ $category['iconColor'] }} p-3 rounded-lg mr-4">
                            <i class="{{ $category['icon'] }} text-white text-xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800">{{ $category['name'] }}</h3>
                    </div>
                    <span class="{{ $category['countColor'] }} px-3 py-1 rounded-full text-sm font-semibold">
                        {{ $category['count'] }} quotes
                    </span>
                </div>
                
                <p class="text-gray-600 mb-4">{{ $category['description'] }}</p>
                
                <!-- Preview Quotes -->
                <div class="space-y-3">
                    @foreach($category['previewQuotes'] as $quote)
                    <div class="bg-gray-50 rounded-lg p-3 transition-all duration-300 hover:bg-gray-100">
                        <p class="text-gray-700 text-sm italic">"{{ $quote['text'] }}"</p>
                        <p class="text-gray-500 text-xs mt-1">- {{ $quote['author'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </a>
        @endforeach
    </div>

</div>
@endsection