@extends('layouts.app')

@section('title', 'Quote Acak')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center mb-12">
        <h2 class="text-4xl font-bold text-gray-800 mb-4 font-serif">Quote Hari Ini</h2>
        <p class="text-gray-600">Temukan inspirasi baru setiap kali Anda mengunjungi halaman ini</p>
    </div>

    @if($quote)
        <div class="bg-white rounded-2xl shadow-xl p-8 md:p-12 mb-8 transform transition-all duration-500 hover:scale-105">
            <div class="text-center">
                <!-- Quote Icon -->
                <div class="mb-8">
                    <svg class="w-12 h-12 text-primary-500 mx-auto" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M4.583 17.321C3.553 16.227 3 15 3 13.011c0-3.5 2.457-6.637 6.03-8.188l.893 1.378c-3.335 1.804-3.987 4.145-4.247 5.621.537-.278 1.24-.375 1.929-.311 1.804.167 3.226 1.648 3.226 3.489a3.5 3.5 0 01-3.5 3.5c-1.073 0-2.099-.49-2.748-1.179zm10 0C13.553 16.227 13 15 13 13.011c0-3.5 2.457-6.637 6.03-8.188l.893 1.378c-3.335 1.804-3.987 4.145-4.247 5.621.537-.278 1.24-.375 1.929-.311 1.804.167 3.226 1.648 3.226 3.489a3.5 3.5 0 01-3.5 3.5c-1.073 0-2.099-.49-2.748-1.179z"/>
                    </svg>
                </div>
                
                <!-- Quote Content -->
                <blockquote class="mb-8">
                    <p class="text-2xl md:text-3xl text-gray-800 leading-relaxed font-serif italic">
                        "{{ $quote->content }}"
                    </p>
                </blockquote>
                
                <!-- Author and Category -->
                <div class="flex flex-col sm:flex-row justify-between items-center">
                    <div class="text-primary-600 font-semibold text-lg mb-4 sm:mb-0">
                        — {{ $quote->author }}
                    </div>
                    <span class="category-badge {{ $quote->category_color }} text-sm">
                        {{ ucfirst($quote->category) }}
                    </span>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-12">
            <p class="text-gray-500 text-lg">Tidak ada quotes tersedia.</p>
        </div>
    @endif

    <!-- Action Buttons -->
    <div class="flex flex-col sm:flex-row gap-4 justify-center">
        <a href="{{ route('quotes.random') }}" 
           class="inline-flex items-center justify-center px-6 py-3 bg-primary-500 hover:bg-primary-600 text-white font-semibold rounded-lg transition-colors duration-200">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
            </svg>
            Quote Lainnya
        </a>
        
        <a href="{{ route('quotes.index') }}" 
           class="inline-flex items-center justify-center px-6 py-3 border border-primary-500 text-primary-500 hover:bg-primary-50 font-semibold rounded-lg transition-colors duration-200">
            Lihat Semua Quotes
        </a>
    </div>
</div>
@endsection