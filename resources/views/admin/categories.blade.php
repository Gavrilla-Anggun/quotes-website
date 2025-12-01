@extends('layouts.admin')

@section('title', 'Kelola Kategori')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-2xl font-bold text-gray-800">Kelola Kategori</h2>
    <div class="flex space-x-3">
        <!-- Tombol Export dan Import dihapus -->
        <button onclick="showAddForm()" class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded-lg">
            <i class="fas fa-plus mr-2"></i>Tambah Kategori
        </button>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white p-4 rounded-lg shadow-sm border">
        <div class="flex items-center">
            <div class="bg-blue-100 p-2 rounded-lg mr-3">
                <i class="fas fa-tags text-blue-600"></i>
            </div>
            <div>
                <p class="text-sm text-gray-600">Total Kategori</p>
                <p class="text-xl font-bold text-gray-800" id="totalCategories">0</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white p-4 rounded-lg shadow-sm border">
        <div class="flex items-center">
            <div class="bg-green-100 p-2 rounded-lg mr-3">
                <i class="fas fa-quote-right text-green-600"></i>
            </div>
            <div>
                <p class="text-sm text-gray-600">Quotes Terisi</p>
                <p class="text-xl font-bold text-gray-800" id="filledCategories">0</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white p-4 rounded-lg shadow-sm border">
        <div class="flex items-center">
            <div class="bg-yellow-100 p-2 rounded-lg mr-3">
                <i class="fas fa-chart-bar text-yellow-600"></i>
            </div>
            <div>
                <p class="text-sm text-gray-600">Kategori Populer</p>
                <p class="text-lg font-bold text-gray-800" id="popularCategory">-</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white p-4 rounded-lg shadow-sm border">
        <div class="flex items-center">
            <div class="bg-red-100 p-2 rounded-lg mr-3">
                <i class="fas fa-clock text-red-600"></i>
            </div>
            <div>
                <p class="text-sm text-gray-600">Terakhir Diupdate</p>
                <p class="text-sm font-bold text-gray-800" id="lastUpdate">-</p>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Add/Edit Category Form -->
    <div class="bg-white p-6 rounded-lg shadow-sm border">
        <h3 class="text-lg font-semibold mb-4" id="formTitle">Tambah Kategori Baru</h3>
        <form onsubmit="saveCategory(event)" class="space-y-4">
            <input type="hidden" id="editCategoryId">
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Kategori</label>
                <input 
                    type="text" 
                    id="categoryName" 
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Masukkan nama kategori"
                    required
                >
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi (Opsional)</label>
                <textarea 
                    id="categoryDescription" 
                    rows="2"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Deskripsi kategori..."
                ></textarea>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Warna</label>
                <div class="flex space-x-2">
                    <div class="color-option bg-blue-500" data-color="blue" onclick="selectColor('blue')"></div>
                    <div class="color-option bg-green-500" data-color="green" onclick="selectColor('green')"></div>
                    <div class="color-option bg-purple-500" data-color="purple" onclick="selectColor('purple')"></div>
                    <div class="color-option bg-yellow-500" data-color="yellow" onclick="selectColor('yellow')"></div>
                    <div class="color-option bg-red-500" data-color="red" onclick="selectColor('red')"></div>
                    <div class="color-option bg-indigo-500" data-color="indigo" onclick="selectColor('indigo')"></div>
                </div>
                <input type="hidden" id="categoryColor" value="blue">
            </div>
            
            <div class="flex items-center">
                <input 
                    type="checkbox" 
                    id="categoryFeatured" 
                    class="w-4 h-4 text-blue-600 rounded focus:ring-blue-500"
                >
                <label for="categoryFeatured" class="ml-2 text-sm text-gray-700">
                    Tandai sebagai kategori unggulan
                </label>
            </div>
            
            <div class="flex space-x-3 pt-2">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg flex-1">
                    <i class="fas fa-save mr-2"></i>Simpan
                </button>
                <button type="button" onclick="resetForm()" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </form>
        
        <!-- Import Form dihapus -->
    </div>

    <!-- Categories List -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow-sm border">
            <div class="p-4 border-b flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">Daftar Kategori</h3>
                <div class="flex space-x-2">
                    <input 
                        type="text" 
                        id="searchCategory" 
                        placeholder="Cari kategori..." 
                        class="border border-gray-300 rounded-lg px-3 py-1 text-sm focus:outline-none focus:ring-1 focus:ring-blue-500"
                        onkeyup="filterCategories()"
                    >
                    <select id="sortCategories" onchange="sortCategories()" class="border border-gray-300 rounded-lg px-2 py-1 text-sm">
                        <option value="name">Urutkan A-Z</option>
                        <option value="name_desc">Urutkan Z-A</option>
                        <option value="quotes">Quotes Terbanyak</option>
                        <option value="featured">Unggulan</option>
                        <option value="newest">Terbaru</option>
                    </select>
                </div>
            </div>
            <div class="p-4">
                <div id="categoriesList" class="space-y-3">
                    <!-- Categories will be loaded here -->
                </div>
            </div>
        </div>
        
        <!-- Category Usage Chart -->
        <div class="bg-white p-6 rounded-lg shadow-sm border mt-6">
            <h3 class="text-lg font-semibold mb-4">Distribusi Quotes per Kategori</h3>
            <div id="categoryChart" class="space-y-2">
                <!-- Chart will be loaded here -->
            </div>
        </div>
    </div>
</div>

<style>
.color-option {
    width: 30px;
    height: 30px;
    border-radius: 6px;
    cursor: pointer;
    border: 2px solid transparent;
    transition: all 0.2s;
}
.color-option.selected {
    border-color: #1f2937;
    transform: scale(1.1);
}
.color-option:hover {
    transform: scale(1.05);
}
</style>

<script>
let categories = [];
let currentEditId = null;

function loadCategories() {
    categories = JSON.parse(localStorage.getItem('categories') || '[]');
    
    // Initialize with default categories if empty
    if (categories.length === 0) {
        categories = [
            { 
                id: 1, 
                name: 'Motivasi', 
                description: 'Kutipan motivasi dan inspirasi',
                color: 'blue',
                featured: true,
                quoteCount: 0,
                createdAt: new Date().toISOString(),
                updatedAt: new Date().toISOString()
            },
            { 
                id: 2, 
                name: 'Cinta', 
                description: 'Kutipan tentang cinta dan hubungan',
                color: 'red',
                featured: false,
                quoteCount: 0,
                createdAt: new Date().toISOString(),
                updatedAt: new Date().toISOString()
            },
            { 
                id: 3, 
                name: 'Kehidupan', 
                description: 'Kutipan tentang kehidupan sehari-hari',
                color: 'green',
                featured: true,
                quoteCount: 0,
                createdAt: new Date().toISOString(),
                updatedAt: new Date().toISOString()
            },
            { 
                id: 4, 
                name: 'Sukses', 
                description: 'Kutipan tentang kesuksesan dan pencapaian',
                color: 'yellow',
                featured: false,
                quoteCount: 0,
                createdAt: new Date().toISOString(),
                updatedAt: new Date().toISOString()
            }
        ];
        saveCategoriesData();
    }
    
    updateCategoryStats();
    displayCategories();
    updateCategoryChart();
}

function saveCategoriesData() {
    localStorage.setItem('categories', JSON.stringify(categories));
    updateCategoryStats();
}

function updateCategoryStats() {
    const quotes = getQuotes();
    
    // Update quote counts
    categories.forEach(category => {
        category.quoteCount = quotes.filter(quote => quote.category === category.name).length;
    });
    
    // Update stats
    document.getElementById('totalCategories').textContent = categories.length;
    document.getElementById('filledCategories').textContent = categories.filter(cat => cat.quoteCount > 0).length;
    
    // Find popular category
    const popular = categories.reduce((prev, current) => 
        (prev.quoteCount > current.quoteCount) ? prev : current
    );
    document.getElementById('popularCategory').textContent = popular.quoteCount > 0 ? popular.name : '-';
    
    // Last update
    const lastUpdate = categories.reduce((latest, cat) => 
        new Date(cat.updatedAt) > new Date(latest) ? cat.updatedAt : latest, ''
    );
    if (lastUpdate) {
        document.getElementById('lastUpdate').textContent = new Date(lastUpdate).toLocaleDateString('id-ID');
    }
}

function displayCategories() {
    const container = document.getElementById('categoriesList');
    const searchTerm = document.getElementById('searchCategory').value.toLowerCase();
    const sortBy = document.getElementById('sortCategories').value;
    
    let filteredCategories = categories.filter(cat => 
        cat.name.toLowerCase().includes(searchTerm)
    );
    
    // Sort categories
    switch(sortBy) {
        case 'name_desc':
            filteredCategories.sort((a, b) => b.name.localeCompare(a.name));
            break;
        case 'quotes':
            filteredCategories.sort((a, b) => b.quoteCount - a.quoteCount);
            break;
        case 'featured':
            filteredCategories.sort((a, b) => b.featured - a.featured);
            break;
        case 'newest':
            filteredCategories.sort((a, b) => new Date(b.updatedAt) - new Date(a.updatedAt));
            break;
        default:
            filteredCategories.sort((a, b) => a.name.localeCompare(b.name));
    }
    
    if (filteredCategories.length === 0) {
        container.innerHTML = `
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-inbox text-4xl mb-2"></i>
                <p>Tidak ada kategori yang ditemukan</p>
            </div>
        `;
    } else {
        container.innerHTML = filteredCategories.map(category => `
            <div class="flex items-center justify-between p-4 border rounded-lg hover:bg-gray-50">
                <div class="flex items-center space-x-4">
                    <div class="w-3 h-10 rounded bg-${category.color}-500"></div>
                    <div>
                        <div class="flex items-center space-x-2">
                            <h4 class="font-semibold text-gray-800">${category.name}</h4>
                            ${category.featured ? '<span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs"><i class="fas fa-star mr-1"></i>Unggulan</span>' : ''}
                        </div>
                        <p class="text-sm text-gray-600">${category.description || 'Tidak ada deskripsi'}</p>
                        <div class="flex space-x-4 mt-1">
                            <span class="text-xs text-gray-500">
                                <i class="fas fa-quote-right mr-1"></i>${category.quoteCount} quotes
                            </span>
                            <span class="text-xs text-gray-500">
                                <i class="fas fa-clock mr-1"></i>${new Date(category.updatedAt).toLocaleDateString('id-ID')}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="flex space-x-2">
                    <button onclick="editCategory(${category.id})" class="text-blue-500 hover:text-blue-700 p-2">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button onclick="deleteCategory(${category.id})" 
                            class="text-red-500 hover:text-red-700 p-2"
                            ${category.quoteCount > 0 ? 'disabled' : ''}>
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `).join('');
    }
}

function updateCategoryChart() {
    const container = document.getElementById('categoryChart');
    const sortedCategories = [...categories].sort((a, b) => b.quoteCount - a.quoteCount).slice(0, 5);
    
    if (sortedCategories.length === 0) {
        container.innerHTML = '<p class="text-gray-500 text-center">Belum ada data</p>';
        return;
    }
    
    const maxQuotes = Math.max(...sortedCategories.map(cat => cat.quoteCount));
    
    container.innerHTML = sortedCategories.map(category => {
        const percentage = maxQuotes > 0 ? (category.quoteCount / maxQuotes) * 100 : 0;
        return `
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-700 w-24 truncate">${category.name}</span>
                <div class="flex-1 mx-3">
                    <div class="bg-gray-200 rounded-full h-3">
                        <div class="bg-${category.color}-500 h-3 rounded-full" style="width: ${percentage}%"></div>
                    </div>
                </div>
                <span class="text-sm text-gray-600 w-8 text-right">${category.quoteCount}</span>
            </div>
        `;
    }).join('');
}

function selectColor(color) {
    document.getElementById('categoryColor').value = color;
    // Remove selected class from all
    document.querySelectorAll('.color-option').forEach(opt => {
        opt.classList.remove('selected');
    });
    // Add selected class to clicked
    document.querySelector(`.color-option[data-color="${color}"]`).classList.add('selected');
}

function showAddForm() {
    document.getElementById('formTitle').textContent = 'Tambah Kategori Baru';
    document.getElementById('editCategoryId').value = '';
    resetForm();
}

function resetForm() {
    document.getElementById('categoryName').value = '';
    document.getElementById('categoryDescription').value = '';
    document.getElementById('categoryFeatured').checked = false;
    selectColor('blue');
    currentEditId = null;
}

function saveCategory(event) {
    event.preventDefault();
    
    const name = document.getElementById('categoryName').value.trim();
    const description = document.getElementById('categoryDescription').value.trim();
    const color = document.getElementById('categoryColor').value;
    const featured = document.getElementById('categoryFeatured').checked;
    const editId = document.getElementById('editCategoryId').value;
    
    if (!name) {
        showNotification('Harap masukkan nama kategori!', 'error');
        return;
    }
    
    // Check for duplicate name (excluding current edit)
    const existing = categories.find(cat => 
        cat.name.toLowerCase() === name.toLowerCase() && cat.id != editId
    );
    if (existing) {
        showNotification('Nama kategori sudah ada!', 'error');
        return;
    }
    
    if (editId) {
        // Edit existing category
        const index = categories.findIndex(cat => cat.id == editId);
        if (index !== -1) {
            categories[index] = {
                ...categories[index],
                name,
                description,
                color,
                featured,
                updatedAt: new Date().toISOString()
            };
            showNotification('Kategori berhasil diperbarui!');
        }
    } else {
        // Add new category
        const newCategory = {
            id: Date.now(),
            name,
            description,
            color,
            featured,
            quoteCount: 0,
            createdAt: new Date().toISOString(),
            updatedAt: new Date().toISOString()
        };
        categories.push(newCategory);
        showNotification('Kategori berhasil ditambahkan!');
    }
    
    saveCategoriesData();
    displayCategories();
    updateCategoryChart();
    resetForm();
}

function editCategory(id) {
    const category = categories.find(cat => cat.id === id);
    if (category) {
        document.getElementById('formTitle').textContent = 'Edit Kategori';
        document.getElementById('editCategoryId').value = category.id;
        document.getElementById('categoryName').value = category.name;
        document.getElementById('categoryDescription').value = category.description || '';
        document.getElementById('categoryFeatured').checked = category.featured;
        selectColor(category.color);
        currentEditId = id;
        
        // Scroll to form
        document.getElementById('categoryName').focus();
    }
}

function deleteCategory(id) {
    const category = categories.find(cat => cat.id === id);
    if (!category) return;
    
    if (category.quoteCount > 0) {
        showNotification('Tidak dapat menghapus kategori yang sudah digunakan!', 'error');
        return;
    }
    
    if (confirm(`Apakah Anda yakin ingin menghapus kategori "${category.name}"?`)) {
        categories = categories.filter(cat => cat.id !== id);
        saveCategoriesData();
        displayCategories();
        updateCategoryChart();
        showNotification('Kategori berhasil dihapus');
    }
}

function filterCategories() {
    displayCategories();
}

function sortCategories() {
    displayCategories();
}

// Fungsi exportCategories dan importCategories dihapus

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    loadCategories();
    selectColor('blue'); // Set default color
});
</script>
@endsection