@extends('layouts.admin')

@section('title', 'Kelola Quotes')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-2xl font-bold text-gray-800">Kelola Quotes</h2>
    <div class="flex space-x-3">
        <!-- Tombol Export dan Import dihapus -->
        <button onclick="showBulkActions()" class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded-lg">
            <i class="fas fa-cog mr-2"></i>Aksi Massal
        </button>
        <button onclick="showAddForm()" class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded-lg">
            <i class="fas fa-plus mr-2"></i>Tambah Quote
        </button>
        <button onclick="resetAllData()" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">
            <i class="fas fa-redo mr-2"></i>Reset Data
        </button>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white p-4 rounded-lg shadow-sm border">
        <div class="flex items-center">
            <div class="bg-blue-100 p-2 rounded-lg mr-3">
                <i class="fas fa-quote-right text-blue-600"></i>
            </div>
            <div>
                <p class="text-sm text-gray-600">Total Quotes</p>
                <p class="text-xl font-bold text-gray-800" id="totalQuotes">0</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white p-4 rounded-lg shadow-sm border">
        <div class="flex items-center">
            <div class="bg-green-100 p-2 rounded-lg mr-3">
                <i class="fas fa-star text-green-600"></i>
            </div>
            <div>
                <p class="text-sm text-gray-600">Quotes Unggulan</p>
                <p class="text-xl font-bold text-gray-800" id="featuredQuotes">0</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white p-4 rounded-lg shadow-sm border">
        <div class="flex items-center">
            <div class="bg-yellow-100 p-2 rounded-lg mr-3">
                <i class="fas fa-calendar text-yellow-600"></i>
            </div>
            <div>
                <p class="text-sm text-gray-600">Hari Ini</p>
                <p class="text-xl font-bold text-gray-800" id="todayQuotes">0</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white p-4 rounded-lg shadow-sm border">
        <div class="flex items-center">
            <div class="bg-red-100 p-2 rounded-lg mr-3">
                <i class="fas fa-chart-pie text-red-600"></i>
            </div>
            <div>
                <p class="text-sm text-gray-600">Kategori Terbanyak</p>
                <p class="text-lg font-bold text-gray-800" id="topCategory">-</p>
            </div>
        </div>
    </div>
</div>

<!-- Bulk Actions Panel -->
<div id="bulkActions" class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6 hidden">
    <div class="flex justify-between items-center">
        <div>
            <span class="font-semibold text-yellow-800" id="selectedCount">0 quotes</span> terpilih
        </div>
        <div class="flex space-x-2">
            <select id="bulkAction" class="border border-yellow-300 rounded px-3 py-1 text-sm">
                <option value="">Pilih Aksi...</option>
                <option value="feature">Tandai Unggulan</option>
                <option value="unfeature">Hapus Unggulan</option>
                <option value="change_category">Ubah Kategori</option>
                <option value="delete">Hapus Quotes</option>
            </select>
            <button onclick="applyBulkAction()" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm">
                Terapkan
            </button>
            <button onclick="hideBulkActions()" class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-1 rounded text-sm">
                Batal
            </button>
        </div>
    </div>
    <div id="bulkCategorySelect" class="mt-2 hidden">
        <select id="bulkCategory" class="border border-gray-300 rounded px-3 py-1 text-sm w-48">
            <option value="">Pilih Kategori...</option>
        </select>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
    <!-- Filters Sidebar -->
    <div class="bg-white p-6 rounded-lg shadow-sm border h-fit">
        <h3 class="text-lg font-semibold mb-4">Filter & Pencarian</h3>
        
        <!-- Search -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Cari Quotes</label>
            <input 
                type="text" 
                id="searchQuotes" 
                placeholder="Cari teks atau author..."
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                onkeyup="filterQuotes()"
            >
        </div>
        
        <!-- Category Filter -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Filter Kategori</label>
            <select 
                id="filterCategory" 
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                onchange="filterQuotes()"
            >
                <option value="">Semua Kategori</option>
            </select>
        </div>
        
        <!-- Status Filter -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
            <select 
                id="filterFeatured" 
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                onchange="filterQuotes()"
            >
                <option value="">Semua Status</option>
                <option value="featured">Unggulan</option>
                <option value="regular">Biasa</option>
            </select>
        </div>
        
        <!-- Date Filter -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal</label>
            <select 
                id="filterDate" 
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                onchange="filterQuotes()"
            >
                <option value="">Semua Waktu</option>
                <option value="today">Hari Ini</option>
                <option value="week">Minggu Ini</option>
                <option value="month">Bulan Ini</option>
            </select>
        </div>
        
        <!-- Sort -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Urutkan</label>
            <select 
                id="sortQuotes" 
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                onchange="filterQuotes()"
            >
                <option value="newest">Terbaru</option>
                <option value="oldest">Terlama</option>
                <option value="author">Author A-Z</option>
                <option value="category">Kategori</option>
                <option value="featured">Unggulan</option>
            </select>
        </div>
        
        <button onclick="resetFilters()" class="w-full bg-gray-500 hover:bg-gray-600 text-white py-2 rounded-lg text-sm">
            <i class="fas fa-refresh mr-2"></i>Reset Filter
        </button>
        
        <!-- Quick Stats -->
        <div class="mt-6 pt-4 border-t">
            <h4 class="font-semibold text-gray-700 mb-3">Statistik Cepat</h4>
            <div id="quickStats" class="space-y-2 text-sm">
                <!-- Stats will be loaded here -->
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="lg:col-span-3">
        <!-- Add/Edit Form -->
        <div id="addForm" class="bg-white p-6 rounded-lg shadow-sm border mb-6 hidden">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold" id="formTitle">Tambah Quote Baru</h3>
                <button onclick="hideAddForm()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form onsubmit="saveQuote(event)" class="space-y-4">
                <input type="hidden" id="editQuoteId">
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Teks Quote</label>
                    <textarea 
                        id="quoteText" 
                        rows="3" 
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Tulis quote inspiratif disini..."
                        required
                    ></textarea>
                    <div class="text-xs text-gray-500 mt-1" id="charCount">0 karakter</div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Author</label>
                        <input 
                            type="text" 
                            id="quoteAuthor" 
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Nama author"
                            required
                        >
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                        <select 
                            id="quoteCategory" 
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required
                        >
                            <option value="">Pilih Kategori</option>
                        </select>
                    </div>
                </div>
                
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="flex items-center">
                            <input 
                                type="checkbox" 
                                id="quoteFeatured" 
                                class="w-4 h-4 text-blue-600 rounded focus:ring-blue-500"
                            >
                            <label for="quoteFeatured" class="ml-2 text-sm text-gray-700">
                                Tandai sebagai unggulan
                            </label>
                        </div>
                    </div>
                    
                    <div class="flex space-x-3">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg">
                            <i class="fas fa-save mr-2"></i>Simpan
                        </button>
                        <button type="button" onclick="hideAddForm()" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg">
                            Batal
                        </button>
                    </div>
                </div>
            </form>
            
            <!-- Import Form dihapus dari sini juga -->
        </div>

        <!-- Quotes List -->
        <div class="bg-white rounded-lg shadow-sm border">
            <div class="p-4 border-b flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <h3 class="text-lg font-semibold text-gray-800">Daftar Quotes</h3>
                    <span class="text-sm text-gray-500" id="showingCount">Menampilkan 0 quotes</span>
                </div>
                <div class="flex items-center space-x-2">
                    <button onclick="selectAllQuotes()" class="text-blue-500 hover:text-blue-700 text-sm">
                        <i class="fas fa-check-square mr-1"></i>Pilih Semua
                    </button>
                    <button onclick="refreshQuotes()" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-refresh"></i>
                    </button>
                </div>
            </div>
            
            <div class="p-4">
                <div id="quotesList" class="space-y-4">
                    <!-- Quotes will be loaded here -->
                </div>
                
                <!-- Pagination -->
                <div id="pagination" class="mt-6 flex justify-between items-center">
                    <!-- Pagination will be loaded here -->
                </div>
            </div>
        </div>
        
        <!-- Category Distribution -->
        <div class="bg-white p-6 rounded-lg shadow-sm border mt-6">
            <h3 class="text-lg font-semibold mb-4">Distribusi Quotes per Kategori</h3>
            <div id="quotesChart" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Chart will be loaded here -->
            </div>
        </div>
    </div>
</div>

<script>
// Data management untuk static site
let quotes = [];
let categories = [];
let filteredQuotes = [];
let selectedQuotes = new Set();
let currentPage = 1;
const quotesPerPage = 10;

// Initialize data
function initializeData() {
    loadCategories();
    loadQuotes();
}

function loadCategories() {
    try {
        const stored = localStorage.getItem('categories');
        if (stored) {
            categories = JSON.parse(stored);
        } else {
            // Set default categories
            categories = [
                { id: 1, name: 'Motivation', color: 'blue', featured: true },
                { id: 2, name: 'Life', color: 'green', featured: true },
                { id: 3, name: 'Self', color: 'purple', featured: false },
                { id: 4, name: 'Love', color: 'pink', featured: true }
            ];
            localStorage.setItem('categories', JSON.stringify(categories));
        }
    } catch (error) {
        console.error('Error loading categories:', error);
        // Fallback hardcoded
        categories = [
            { id: 1, name: 'Motivation', color: 'blue', featured: true },
            { id: 2, name: 'Life', color: 'green', featured: true },
            { id: 3, name: 'Self', color: 'purple', featured: false },
            { id: 4, name: 'Love', color: 'pink', featured: true }
        ];
    }
}

function loadQuotes() {
    try {
        const stored = localStorage.getItem('quotes');
        if (stored) {
            quotes = JSON.parse(stored);
        } else {
            // Set default quotes
            quotes = [
                {
                    id: 1,
                    text: "Fokuslah pada solusi, bukan masalah.",
                    author: "Angsel",
                    category: "Motivation",
                    featured: true,
                    createdAt: new Date().toISOString()
                },
                {
                    id: 2,
                    text: "Jangan berharap jalan pintas menuju masa depan yang sukses, segala hal di dunia butuh proses",
                    author: "Elgun.", 
                    category: "Life",
                    featured: true,
                    createdAt: new Date().toISOString()
                },
                {
                    id: 3,
                    text: "Kamu jauh lebih kuat dari apa yang kamu pikirkan.",
                    author: "Valishia",
                    category: "Self",
                    featured: false,
                    createdAt: new Date().toISOString()
                },
                {
                    id: 4,
                    text: "Love is not what you say, it’s what you do.",
                    author: "Gavrilla",
                    category: "Love",
                    featured: true,
                    createdAt: new Date().toISOString()
                }
            ];
            localStorage.setItem('quotes', JSON.stringify(quotes));
        }
        
        updateQuoteStats();
        loadCategoriesToSelect();
        filterQuotes();
        updateQuickStats();
        updateQuotesChart();
        
    } catch (error) {
        console.error('Error loading quotes:', error);
        showNotification('Error memuat data quotes', 'error');
    }
}

function saveQuotesData() {
    localStorage.setItem('quotes', JSON.stringify(quotes));
    updateQuoteStats();
}

function updateQuoteStats() {
    try {
        const today = new Date().toDateString();
        const todayCount = quotes.filter(quote => 
            new Date(quote.createdAt).toDateString() === today
        ).length;
        
        const featuredCount = quotes.filter(quote => quote.featured).length;
        
        // Find top category
        const categoryCount = {};
        quotes.forEach(quote => {
            if (quote.category) {
                categoryCount[quote.category] = (categoryCount[quote.category] || 0) + 1;
            }
        });
        
        const topCategory = Object.keys(categoryCount).reduce((a, b) => 
            categoryCount[a] > categoryCount[b] ? a : b, ''
        );
        
        document.getElementById('totalQuotes').textContent = quotes.length;
        document.getElementById('featuredQuotes').textContent = featuredCount;
        document.getElementById('todayQuotes').textContent = todayCount;
        document.getElementById('topCategory').textContent = topCategory || '-';
    } catch (error) {
        console.error('Error updating stats:', error);
    }
}

function updateQuickStats() {
    const container = document.getElementById('quickStats');
    const categoryCount = {};
    
    quotes.forEach(quote => {
        if (quote.category) {
            categoryCount[quote.category] = (categoryCount[quote.category] || 0) + 1;
        }
    });
    
    if (Object.keys(categoryCount).length === 0) {
        container.innerHTML = '<div class="text-gray-500 text-center py-2">Belum ada data</div>';
        return;
    }
    
    const stats = Object.entries(categoryCount)
        .sort(([,a], [,b]) => b - a)
        .slice(0, 5)
        .map(([category, count]) => `
            <div class="flex justify-between py-1">
                <span class="text-gray-600">${category}</span>
                <span class="font-semibold">${count}</span>
            </div>
        `).join('');
    
    container.innerHTML = stats;
}

function loadCategoriesToSelect() {
    const categoryNames = categories.map(cat => cat.name);
    
    const categorySelect = document.getElementById('quoteCategory');
    const filterCategory = document.getElementById('filterCategory');
    const bulkCategory = document.getElementById('bulkCategory');
    
    const categoryOptions = categoryNames.map(category => 
        `<option value="${category}">${category}</option>`
    ).join('');
    
    categorySelect.innerHTML = '<option value="">Pilih Kategori</option>' + categoryOptions;
    filterCategory.innerHTML = '<option value="">Semua Kategori</option>' + categoryOptions;
    bulkCategory.innerHTML = '<option value="">Pilih Kategori</option>' + categoryOptions;
}

function filterQuotes() {
    const searchTerm = document.getElementById('searchQuotes').value.toLowerCase();
    const categoryFilter = document.getElementById('filterCategory').value;
    const featuredFilter = document.getElementById('filterFeatured').value;
    const dateFilter = document.getElementById('filterDate').value;
    const sortBy = document.getElementById('sortQuotes').value;
    
    filteredQuotes = quotes.filter(quote => {
        const matchesSearch = !searchTerm || 
            quote.text.toLowerCase().includes(searchTerm) ||
            (quote.author && quote.author.toLowerCase().includes(searchTerm));
        
        const matchesCategory = !categoryFilter || quote.category === categoryFilter;
        const matchesFeatured = !featuredFilter || 
            (featuredFilter === 'featured' && quote.featured) ||
            (featuredFilter === 'regular' && !quote.featured);
        
        const matchesDate = !dateFilter || filterByDate(quote, dateFilter);
        
        return matchesSearch && matchesCategory && matchesFeatured && matchesDate;
    });
    
    // Sort quotes
    switch(sortBy) {
        case 'oldest':
            filteredQuotes.sort((a, b) => new Date(a.createdAt) - new Date(b.createdAt));
            break;
        case 'author':
            filteredQuotes.sort((a, b) => (a.author || '').localeCompare(b.author || ''));
            break;
        case 'category':
            filteredQuotes.sort((a, b) => (a.category || '').localeCompare(b.category || ''));
            break;
        case 'featured':
            filteredQuotes.sort((a, b) => (b.featured ? 1 : 0) - (a.featured ? 1 : 0));
            break;
        default: // newest
            filteredQuotes.sort((a, b) => new Date(b.createdAt) - new Date(a.createdAt));
    }
    
    currentPage = 1;
    displayQuotes();
}

function filterByDate(quote, filter) {
    try {
        const quoteDate = new Date(quote.createdAt);
        const today = new Date();
        
        switch(filter) {
            case 'today':
                return quoteDate.toDateString() === today.toDateString();
            case 'week':
                const weekAgo = new Date(today.getTime() - 7 * 24 * 60 * 60 * 1000);
                return quoteDate >= weekAgo;
            case 'month':
                const monthAgo = new Date(today.getTime() - 30 * 24 * 60 * 60 * 1000);
                return quoteDate >= monthAgo;
            default:
                return true;
        }
    } catch (error) {
        return true;
    }
}

function displayQuotes() {
    const container = document.getElementById('quotesList');
    const startIndex = (currentPage - 1) * quotesPerPage;
    const paginatedQuotes = filteredQuotes.slice(startIndex, startIndex + quotesPerPage);
    
    document.getElementById('showingCount').textContent = 
        `Menampilkan ${filteredQuotes.length} quotes`;
    
    if (paginatedQuotes.length === 0) {
        container.innerHTML = `
            <div class="text-center py-12 text-gray-500">
                <i class="fas fa-inbox text-4xl mb-3"></i>
                <p>Tidak ada quotes yang ditemukan</p>
                <button onclick="showAddForm()" class="mt-3 text-blue-500 hover:text-blue-700 text-sm">
                    Tambah quote pertama Anda
                </button>
            </div>
        `;
    } else {
        container.innerHTML = paginatedQuotes.map(quote => `
            <div class="border rounded-lg p-4 hover:bg-gray-50 transition duration-200 ${quote.featured ? 'border-yellow-400 bg-yellow-50' : ''}">
                <div class="flex items-start justify-between">
                    <div class="flex items-start space-x-3 flex-1">
                        <input 
                            type="checkbox" 
                            value="${quote.id}" 
                            onchange="toggleQuoteSelection(${quote.id})"
                            class="mt-1 w-4 h-4 text-blue-600 rounded focus:ring-blue-500"
                            ${selectedQuotes.has(quote.id) ? 'checked' : ''}
                        >
                        <div class="flex-1">
                            <p class="text-gray-800 leading-relaxed">"${quote.text}"</p>
                            <div class="flex flex-wrap items-center mt-2 space-x-4">
                                <span class="text-sm text-gray-600">- ${quote.author || 'Unknown'}</span>
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">${quote.category || 'Uncategorized'}</span>
                                ${quote.featured ? 
                                    '<span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs"><i class="fas fa-star mr-1"></i>Unggulan</span>' : 
                                    ''
                                }
                                <span class="text-xs text-gray-500">
                                    <i class="fas fa-clock mr-1"></i>${new Date(quote.createdAt).toLocaleDateString('id-ID')}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="flex space-x-2 ml-4">
                        <button onclick="editQuote(${quote.id})" class="text-blue-500 hover:text-blue-700 p-1">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="toggleFeatured(${quote.id})" class="text-yellow-500 hover:text-yellow-700 p-1">
                            <i class="fas fa-star"></i>
                        </button>
                        <button onclick="deleteQuote(${quote.id})" class="text-red-500 hover:text-red-700 p-1">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `).join('');
    }
    
    updatePagination();
    updateBulkActions();
}

function updatePagination() {
    const totalPages = Math.ceil(filteredQuotes.length / quotesPerPage);
    const container = document.getElementById('pagination');
    
    if (totalPages <= 1) {
        container.innerHTML = '';
        return;
    }
    
    container.innerHTML = `
        <div class="text-sm text-gray-500">
            Halaman ${currentPage} dari ${totalPages}
        </div>
        <div class="flex space-x-2">
            <button onclick="changePage(${currentPage - 1})" 
                    ${currentPage === 1 ? 'disabled' : ''}
                    class="px-3 py-1 border rounded ${currentPage === 1 ? 'bg-gray-100 text-gray-400' : 'hover:bg-gray-50'}">
                <i class="fas fa-chevron-left"></i>
            </button>
            
            ${Array.from({length: totalPages}, (_, i) => i + 1)
                .map(page => `
                    <button onclick="changePage(${page})" 
                            class="px-3 py-1 border rounded ${currentPage === page ? 'bg-blue-500 text-white' : 'hover:bg-gray-50'}">
                        ${page}
                    </button>
                `).join('')}
            
            <button onclick="changePage(${currentPage + 1})" 
                    ${currentPage === totalPages ? 'disabled' : ''}
                    class="px-3 py-1 border rounded ${currentPage === totalPages ? 'bg-gray-100 text-gray-400' : 'hover:bg-gray-50'}">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    `;
}

function changePage(page) {
    const totalPages = Math.ceil(filteredQuotes.length / quotesPerPage);
    if (page >= 1 && page <= totalPages) {
        currentPage = page;
        displayQuotes();
    }
}

function updateQuotesChart() {
    const container = document.getElementById('quotesChart');
    const categoryCount = {};
    
    quotes.forEach(quote => {
        if (quote.category) {
            categoryCount[quote.category] = (categoryCount[quote.category] || 0) + 1;
        }
    });
    
    const categoryNames = Object.keys(categoryCount);
    
    if (categoryNames.length === 0) {
        container.innerHTML = '<p class="text-gray-500 col-span-2 text-center">Belum ada data quotes</p>';
        return;
    }
    
    // Bar chart
    const maxCount = Math.max(...Object.values(categoryCount));
    const barChart = categoryNames.map(category => {
        const percentage = (categoryCount[category] / maxCount) * 100;
        return `
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-gray-700 w-24 truncate">${category}</span>
                <div class="flex-1 mx-3">
                    <div class="bg-gray-200 rounded-full h-3">
                        <div class="bg-blue-500 h-3 rounded-full" style="width: ${percentage}%"></div>
                    </div>
                </div>
                <span class="text-sm text-gray-600 w-8 text-right">${categoryCount[category]}</span>
            </div>
        `;
    }).join('');
    
    // Pie chart data for legend
    const colors = ['bg-blue-500', 'bg-green-500', 'bg-yellow-500', 'bg-red-500', 'bg-purple-500', 'bg-indigo-500'];
    const pieLegend = categoryNames.slice(0, 6).map((category, index) => `
        <div class="flex items-center space-x-2 mb-2">
            <div class="w-3 h-3 rounded-full ${colors[index % colors.length]}"></div>
            <span class="text-sm text-gray-700">${category}</span>
            <span class="text-sm text-gray-500">(${categoryCount[category]})</span>
        </div>
    `).join('');
    
    container.innerHTML = `
        <div>
            <h4 class="font-medium text-gray-700 mb-3">Progress per Kategori</h4>
            ${barChart}
        </div>
        <div>
            <h4 class="font-medium text-gray-700 mb-3">Distribusi</h4>
            ${pieLegend}
            ${categoryNames.length > 6 ? `<div class="text-sm text-gray-500 mt-2">+ ${categoryNames.length - 6} kategori lainnya</div>` : ''}
        </div>
    `;
}

// Selection Functions
function toggleQuoteSelection(id) {
    if (selectedQuotes.has(id)) {
        selectedQuotes.delete(id);
    } else {
        selectedQuotes.add(id);
    }
    updateBulkActions();
}

function selectAllQuotes() {
    const currentPageQuotes = filteredQuotes.slice(
        (currentPage - 1) * quotesPerPage, 
        currentPage * quotesPerPage
    );
    
    const allSelected = currentPageQuotes.every(quote => selectedQuotes.has(quote.id));
    
    currentPageQuotes.forEach(quote => {
        if (allSelected) {
            selectedQuotes.delete(quote.id);
        } else {
            selectedQuotes.add(quote.id);
        }
    });
    
    displayQuotes();
}

function updateBulkActions() {
    const count = selectedQuotes.size;
    document.getElementById('selectedCount').textContent = `${count} quotes terpilih`;
    
    if (count > 0) {
        document.getElementById('bulkActions').classList.remove('hidden');
    } else {
        document.getElementById('bulkActions').classList.add('hidden');
    }
}

function showBulkActions() {
    if (selectedQuotes.size === 0) {
        showNotification('Pilih quotes terlebih dahulu!', 'warning');
        return;
    }
    document.getElementById('bulkActions').classList.remove('hidden');
}

function hideBulkActions() {
    document.getElementById('bulkActions').classList.add('hidden');
    selectedQuotes.clear();
    displayQuotes();
}

function applyBulkAction() {
    const action = document.getElementById('bulkAction').value;
    
    if (!action) {
        showNotification('Pilih aksi terlebih dahulu!', 'error');
        return;
    }
    
    selectedQuotes.forEach(id => {
        const quoteIndex = quotes.findIndex(q => q.id === id);
        if (quoteIndex !== -1) {
            switch(action) {
                case 'feature':
                    quotes[quoteIndex].featured = true;
                    break;
                case 'unfeature':
                    quotes[quoteIndex].featured = false;
                    break;
                case 'change_category':
                    const newCategory = document.getElementById('bulkCategory').value;
                    if (newCategory) {
                        quotes[quoteIndex].category = newCategory;
                    }
                    break;
                case 'delete':
                    // Will be handled separately
                    break;
            }
        }
    });
    
    if (action === 'delete') {
        if (confirm(`Hapus ${selectedQuotes.size} quotes yang dipilih?`)) {
            quotes = quotes.filter(quote => !selectedQuotes.has(quote.id));
            showNotification(`${selectedQuotes.size} quotes berhasil dihapus`);
        }
    } else {
        showNotification(`Aksi berhasil diterapkan pada ${selectedQuotes.size} quotes`);
    }
    
    saveQuotesData();
    filterQuotes();
    hideBulkActions();
}

// Show/hide bulk category select
document.getElementById('bulkAction').addEventListener('change', function() {
    const categorySelect = document.getElementById('bulkCategorySelect');
    categorySelect.classList.toggle('hidden', this.value !== 'change_category');
});

// Form Functions
function showAddForm() {
    document.getElementById('addForm').classList.remove('hidden');
    document.getElementById('formTitle').textContent = 'Tambah Quote Baru';
    resetForm();
}

function hideAddForm() {
    document.getElementById('addForm').classList.add('hidden');
}

function resetForm() {
    document.getElementById('editQuoteId').value = '';
    document.getElementById('quoteText').value = '';
    document.getElementById('quoteAuthor').value = '';
    document.getElementById('quoteCategory').value = '';
    document.getElementById('quoteFeatured').checked = false;
    updateCharCount();
}

function updateCharCount() {
    const text = document.getElementById('quoteText').value;
    document.getElementById('charCount').textContent = `${text.length} karakter`;
}

document.getElementById('quoteText').addEventListener('input', updateCharCount);

function saveQuote(event) {
    event.preventDefault();
    
    const text = document.getElementById('quoteText').value.trim();
    const author = document.getElementById('quoteAuthor').value.trim();
    const category = document.getElementById('quoteCategory').value;
    const featured = document.getElementById('quoteFeatured').checked;
    const editId = document.getElementById('editQuoteId').value;
    
    if (!text || !author || !category) {
        showNotification('Harap lengkapi semua field!', 'error');
        return;
    }
    
    if (editId) {
        // Edit existing quote
        const index = quotes.findIndex(q => q.id == editId);
        if (index !== -1) {
            quotes[index] = {
                ...quotes[index],
                text,
                author,
                category,
                featured,
                updatedAt: new Date().toISOString()
            };
            showNotification('Quote berhasil diperbarui!');
        }
    } else {
        // Add new quote
        const newQuote = {
            id: Date.now(),
            text,
            author,
            category,
            featured,
            createdAt: new Date().toISOString(),
            updatedAt: new Date().toISOString()
        };
        quotes.push(newQuote);
        showNotification('Quote berhasil ditambahkan!');
    }
    
    saveQuotesData();
    filterQuotes();
    hideAddForm();
}

function editQuote(id) {
    const quote = quotes.find(q => q.id === id);
    if (quote) {
        document.getElementById('formTitle').textContent = 'Edit Quote';
        document.getElementById('editQuoteId').value = quote.id;
        document.getElementById('quoteText').value = quote.text;
        document.getElementById('quoteAuthor').value = quote.author;
        document.getElementById('quoteCategory').value = quote.category;
        document.getElementById('quoteFeatured').checked = quote.featured;
        
        showAddForm();
        updateCharCount();
    }
}

function toggleFeatured(id) {
    const quoteIndex = quotes.findIndex(q => q.id === id);
    if (quoteIndex !== -1) {
        quotes[quoteIndex].featured = !quotes[quoteIndex].featured;
        quotes[quoteIndex].updatedAt = new Date().toISOString();
        saveQuotesData();
        filterQuotes();
        showNotification(`Quote ${quotes[quoteIndex].featured ? 'ditandai' : 'dihapus dari'} unggulan`);
    }
}

function deleteQuote(id) {
    if (confirm('Apakah Anda yakin ingin menghapus quote ini?')) {
        quotes = quotes.filter(q => q.id !== id);
        saveQuotesData();
        filterQuotes();
        showNotification('Quote berhasil dihapus');
    }
}

function resetFilters() {
    document.getElementById('searchQuotes').value = '';
    document.getElementById('filterCategory').value = '';
    document.getElementById('filterFeatured').value = '';
    document.getElementById('filterDate').value = '';
    document.getElementById('sortQuotes').value = 'newest';
    filterQuotes();
}

function refreshQuotes() {
    loadQuotes();
    showNotification('Data quotes diperbarui');
}

// Fungsi exportQuotes dan importQuotes dihapus

// Initialize dengan cara yang lebih robust
document.addEventListener('DOMContentLoaded', function() {
    initializeData();
});

// Fallback: Jika masih ada masalah, force reload categories
setTimeout(() => {
    const filterCategory = document.getElementById('filterCategory');
    if (filterCategory && filterCategory.options.length <= 1) {
        console.log('Force reloading categories...');
        loadCategoriesToSelect();
    }
}, 1000);

//Reset DATA
function resetAllData() {
    if (confirm('Hapus SEMUA data quotes dan kategori? Tindakan ini tidak dapat dibatalkan! Data akan dikembalikan ke default.')) {
        localStorage.removeItem('quotes');
        localStorage.removeItem('categories');
        showNotification('Data berhasil direset!', 'success');
        
        // Tunggu sebentar lalu reload halaman
        setTimeout(() => {
            location.reload();
        }, 1000);
    }
}

</script>
@endsection