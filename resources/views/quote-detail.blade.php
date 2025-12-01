@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-8 rounded-2xl shadow-md mt-10">
    <h2 class="text-2xl font-bold mb-4 italic">“{{ $quote['text'] }}”</h2>
    <p class="text-right text-gray-700 font-medium mb-6">– {{ $quote['author'] }}</p>
    <p class="text-gray-600 leading-relaxed">{{ $quote['meaning'] }}</p>
    <a href="/" class="inline-block mt-6 text-indigo-500 hover:underline">← Kembali ke Beranda</a>
</div>
@endsection
