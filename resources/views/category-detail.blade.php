@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <!-- Breadcrumb -->
    <nav class="flex mb-8" aria-label="Breadcrumb">
        <ol class="flex items-center space-x-2 text-sm">
            <li>
                <a href="{{ url('/') }}" class="text-gray-500 hover:text-blue-600">Home</a>
            </li>
            <li class="flex items-center">
                <i class="fas fa-chevron-right text-gray-400 mx-2 text-xs"></i>
                <a href="{{ url('/categories') }}" class="text-gray-500 hover:text-blue-600">Kategori</a>
            </li>
            <li class="flex items-center">
                <i class="fas fa-chevron-right text-gray-400 mx-2 text-xs"></i>
                <span class="text-gray-800 font-medium">{{ $category['name'] }}</span>
            </li>
        </ol>
    </nav>

    <!-- Category Header -->
    <div class="bg-gradient-to-r {{ $category['gradient'] }} rounded-2xl p-8 text-white mb-12">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <div class="bg-white bg-opacity-20 p-4 rounded-2xl mr-6">
                    <i class="{{ $category['icon'] }} text-3xl"></i>
                </div>
                <div>
                    <h1 class="text-4xl font-bold mb-2">{{ $category['name'] }}</h1>
                    <p class="text-xl opacity-90">{{ $category['description'] }}</p>
                </div>
            </div>
            <div class="text-right">
                <div class="text-5xl font-bold mb-2">{{ $category['count'] }}</div>
                <div class="text-white text-opacity-80">Quotes</div>
            </div>
        </div>
    </div>

    <!-- Quotes Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
        @foreach($category['quotes'] as $quote)
        <div class="{{ $category['cardBg'] }} rounded-2xl p-6 shadow-lg transform transition-all duration-300 hover:scale-105 quote-card">
            <div class="flex justify-between items-start mb-4">
                <div class="{{ $category['iconColor'] }} p-2 rounded-lg">
                    <i class="{{ $category['icon'] }} text-white"></i>
                </div>
                <div class="flex space-x-2">
                    <button onclick="copyToClipboard('{{ $quote['text'] }} - {{ $quote['author'] }}')" 
                            class="text-gray-600 hover:text-gray-800 transition duration-300">
                        <i class="far fa-copy"></i>
                    </button>
                    <button onclick="toggleFavorite(this)" 
                            data-quote-id="{{ $quote['id'] }}"
                            class="text-gray-600 hover:text-red-500 transition duration-300">
                        <i class="far fa-heart"></i>
                    </button>
                </div>
            </div>
            
            <p class="text-gray-800 text-lg italic mb-4 leading-relaxed">"{{ $quote['text'] }}"</p>
            
            <div class="flex justify-between items-center">
                <span class="font-semibold text-gray-700">- {{ $quote['author'] }}</span>
                @if(isset($quote['source']))
                <span class="text-xs {{ $category['tagColor'] }} px-2 py-1 rounded-full">
                    {{ $quote['source'] }}
                </span>
                @endif
            </div>
        </div>
        @endforeach
    </div>

</div>
@endsection