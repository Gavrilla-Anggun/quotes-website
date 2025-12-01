@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Total Quotes -->
    <div class="bg-white p-6 rounded-lg shadow-sm border">
        <div class="flex items-center">
            <div class="bg-blue-100 p-3 rounded-lg mr-4">
                <i class="fas fa-quote-right text-blue-600 text-xl"></i>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-600">Total Quotes</h3>
                <p class="text-2xl font-bold text-gray-800" id="totalQuotes">0</p>
            </div>
        </div>
    </div>

    <!-- Total Kategori -->
    <div class="bg-white p-6 rounded-lg shadow-sm border">
        <div class="flex items-center">
            <div class="bg-green-100 p-3 rounded-lg mr-4">
                <i class="fas fa-tags text-green-600 text-xl"></i>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-600">Total Kategori</h3>
                <p class="text-2xl font-bold text-gray-800" id="totalCategories">0</p>
            </div>
        </div>
    </div>

    <!-- Aksi Cepat -->
    <div class="bg-white p-6 rounded-lg shadow-sm border">
        <div class="flex items-center">
            <div class="bg-purple-100 p-3 rounded-lg mr-4">
                <i class="fas fa-plus text-purple-600 text-xl"></i>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-600">Aksi Cepat</h3>
                <a href="{{ route('admin.quotes') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    Tambah Quote Baru →
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Quotes Terbaru -->
<div class="bg-white rounded-lg shadow-sm border">
    <div class="p-6 border-b">
        <h3 class="text-lg font-semibold text-gray-800">Quotes Terbaru</h3>
    </div>
    <div class="p-6">
        <div id="recentQuotes" class="space-y-4">
            <!-- Quotes will be loaded here -->
        </div>
    </div>
</div>

<script>
    function loadDashboard() {
        const quotes = getQuotes();
        const categories = getCategories();

        // Update statistics
        document.getElementById('totalQuotes').textContent = quotes.length;
        document.getElementById('totalCategories').textContent = categories.length;

        // Show recent quotes
        const recentQuotes = quotes.slice(-3).reverse();
        const container = document.getElementById('recentQuotes');
        
        if (recentQuotes.length === 0) {
            container.innerHTML = '<p class="text-gray-500 text-center py-4">Belum ada quotes</p>';
        } else {
            container.innerHTML = recentQuotes.map(quote => `
                <div class="border-l-4 border-blue-500 pl-4 py-2">
                    <p class="text-gray-800">"${quote.text}"</p>
                    <p class="text-sm text-gray-600 mt-1">- ${quote.author} • ${quote.category}</p>
                </div>
            `).join('');
        }
    }

    document.addEventListener('DOMContentLoaded', loadDashboard);
</script>
@endsection