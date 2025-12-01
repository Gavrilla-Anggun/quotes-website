<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin Quotes</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Sidebar -->
    <div class="flex h-screen">
        <div class="w-64 bg-blue-800 text-white flex flex-col">
            <!-- Header -->
            <div class="p-4 flex-shrink-0">
                <h1 class="text-xl font-bold">Admin Quotes</h1>
                <p class="text-blue-200 text-sm">Admin Panel</p>
            </div>
            
            <!-- Navigation Menu -->
            <nav class="flex-1 overflow-y-auto">
                <a href="{{ url('/admin') }}" 
                   class="block py-3 px-4 hover:bg-blue-700 {{ request()->is('admin') && !request()->is('admin/quotes') && !request()->is('admin/categories') ? 'bg-blue-700' : '' }}">
                    <i class="fas fa-tachometer-alt mr-3"></i>Dashboard
                </a>
                <a href="{{ url('/admin/quotes') }}" 
                   class="block py-3 px-4 hover:bg-blue-700 {{ request()->is('admin/quotes') ? 'bg-blue-700' : '' }}">
                    <i class="fas fa-quote-right mr-3"></i>Kelola Quotes
                </a>
                <a href="{{ url('/admin/categories') }}" 
                   class="block py-3 px-4 hover:bg-blue-700 {{ request()->is('admin/categories') ? 'bg-blue-700' : '' }}">
                    <i class="fas fa-tags mr-3"></i>Kategori
                </a>
            </nav>

            <!-- Logout Button - STICKY BOTTOM -->
            <div class="p-4 border-t border-blue-700 bg-blue-800 sticky bottom-0 flex-shrink-0">
                <a href="{{ url('/logout') }}" 
                   class="flex items-center py-3 px-4 hover:bg-blue-700 rounded-lg transition duration-200 w-full">
                    <i class="fas fa-sign-out-alt mr-3"></i>Logout
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow-sm border-b flex-shrink-0">
                <div class="flex justify-between items-center px-6 py-4">
                    <h2 class="text-lg font-semibold text-gray-800">@yield('title')</h2>
                    <div class="flex items-center space-x-4">
                        <span class="text-sm text-gray-600">
                            <i class="fas fa-user mr-2"></i>Admin
                        </span>
                        <a href="{{ url('/') }}" target="_blank" 
                           class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-sm">
                            <i class="fas fa-external-link-alt mr-2"></i>Lihat Website
                        </a>
                    </div>
                </div>
            </header>

            <!-- Content Area - Scrollable -->
            <main class="flex-1 overflow-y-auto p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Simple Notification -->
    <div id="notification" class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg hidden z-50">
        <span id="notificationMessage"></span>
    </div>

    <script>
        // Auth check untuk setiap halaman admin
        document.addEventListener('DOMContentLoaded', function() {
            // Cek cookie untuk authentication
            function getCookie(name) {
                const value = `; ${document.cookie}`;
                const parts = value.split(`; ${name}=`);
                if (parts.length === 2) return parts.pop().split(';').shift();
            }

            const isLoggedIn = getCookie('admin_logged_in') === 'true';

            if (!isLoggedIn && !window.location.pathname.includes('/login')) {
                window.location.href = '/login';
                return;
            }

            // Jika di halaman login tapi sudah login, redirect ke admin
            if (isLoggedIn && window.location.pathname.includes('/login')) {
                window.location.href = '/admin';
            }
        });

        // Simple notification function
        function showNotification(message, type = 'success') {
            const notification = document.getElementById('notification');
            const messageEl = document.getElementById('notificationMessage');
            
            // Set background color based on type
            if (type === 'error') {
                notification.className = 'fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg hidden z-50';
            } else if (type === 'warning') {
                notification.className = 'fixed top-4 right-4 bg-yellow-500 text-white px-6 py-3 rounded-lg shadow-lg hidden z-50';
            } else {
                notification.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg hidden z-50';
            }
            
            messageEl.textContent = message;
            notification.classList.remove('hidden');
            
            // Auto hide after 3 seconds
            setTimeout(() => {
                notification.classList.add('hidden');
            }, 3000);
        }

        // Global helper functions
        window.showNotification = showNotification;

        // Data management functions
        function getQuotes() {
            return JSON.parse(localStorage.getItem('quotes') || '[]');
        }

        function saveQuotes(quotes) {
            localStorage.setItem('quotes', JSON.stringify(quotes));
        }

        function getCategories() {
            const stored = localStorage.getItem('categories');
            if (stored) {
                return JSON.parse(stored);
            } else {
                // Default categories
                const defaultCategories = [
                    { id: 1, name: 'Motivasi', color: 'blue', quoteCount: 0 },
                    { id: 2, name: 'Cinta', color: 'red', quoteCount: 0 },
                    { id: 3, name: 'Kehidupan', color: 'green', quoteCount: 0 },
                    { id: 4, name: 'Sukses', color: 'yellow', quoteCount: 0 }
                ];
                saveCategories(defaultCategories);
                return defaultCategories;
            }
        }

        function saveCategories(categories) {
            localStorage.setItem('categories', JSON.stringify(categories));
        }

        // Initialize sample data
        function initializeSampleData() {
            if (getQuotes().length === 0) {
                const sampleQuotes = [
                    {
                        id: 1,
                        text: "Hidup adalah petualangan yang berani atau tidak sama sekali.",
                        author: "Helen Keller",
                        category: "Motivasi",
                        featured: true,
                        createdAt: new Date().toISOString()
                    },
                    {
                        id: 2,
                        text: "Kesuksesan adalah kemampuan untuk berpindah dari satu kegagalan ke kegagalan lain tanpa kehilangan antusiasme.",
                        author: "Winston Churchill",
                        category: "Sukses",
                        featured: false,
                        createdAt: new Date().toISOString()
                    }
                ];
                saveQuotes(sampleQuotes);
            }
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            initializeSampleData();
        });
    </script>
</body>
</html>