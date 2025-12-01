@extends('layouts.app')

@section('title', 'Koleksi Quotes Inspirasi')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Hero Section -->
    <div class="text-center mb-16">
        <h2 class="text-5xl font-bold text-gray-800 mb-6 font-serif">
            Temukan Inspirasi Hari Ini
        </h2>
        <p class="text-xl text-gray-600 max-w-3xl mx-auto">
            Kumpulan quotes terbaik untuk memotivasi dan menginspirasi hari Anda. 
            Temukan kata-kata bijak dari para tokoh terkenal dunia.
        </p>
    </div>

    <!-- Filter Section -->
    <div class="bg-white rounded-2xl shadow-lg p-6 mb-12">
        <form action="{{ route('quotes.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-center">
            <div class="flex-1 w-full">
                <input type="text" 
                       name="search" 
                       placeholder="Cari quotes atau penulis..." 
                       value="{{ request('search') }}"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
            </div>
            
            <select name="category" 
                    class="px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                <option value="all">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->category }}" 
                            {{ request('category') == $category->category ? 'selected' : '' }}>
                        {{ ucfirst($category->category) }}
                    </option>
                @endforeach
            </select>
            
            <button type="submit" 
                    class="bg-primary-500 hover:bg-primary-600 text-white px-6 py-3 rounded-lg font-semibold transition-colors duration-200">
                Cari
            </button>
            
            @if(request()->has('search') || request()->has('category'))
                <a href="{{ route('quotes.index') }}" 
                   class="text-gray-600 hover:text-primary-600 font-medium">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Quotes Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($quotes as $quote)
            <div class="quote-card group">
                <div class="flex flex-col h-full">
                    <!-- Quote Content -->
                    <div class="flex-1">
                        <p class="text-gray-700 text-lg leading-relaxed mb-4 font-serif group-hover:text-gray-900 transition-colors">
                            "{{ $quote->content }}"
                        </p>
                    </div>
                    
                    <!-- Author and Category -->
                    <div class="mt-auto">
                        <div class="flex justify-between items-center">
                            <span class="text-primary-600 font-semibold">{{ $quote->author }}</span>
                            <span class="category-badge {{ $quote->category_color }}">
                                {{ ucfirst($quote->category) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-500 text-lg">Tidak ada quotes yang ditemukan.</p>
            </div>
        @endforelse
    </div>

    <!-- Call to Action -->
    <div class="text-center mt-16">
        <a href="{{ route('quotes.random') }}" 
           class="inline-flex items-center px-8 py-4 bg-primary-500 hover:bg-primary-600 text-white font-bold rounded-full transition-all duration-300 transform hover:scale-105">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
            </svg>
            Dapatkan Quote Acak
        </a>
    </div>
</div>
@endsection