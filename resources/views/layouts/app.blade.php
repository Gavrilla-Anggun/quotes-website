<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuoteInspire - Kata Kata Motivasi</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom Styles -->
    <style>
        .quote-card {
            transition: all 0.3s ease;
        }
        .quote-card:hover {
            transform: translateY(-2px);
        }
        .favorited {
            color: #ef4444;
        }
        /* Smooth transitions untuk semua element */
        * {
            transition: color 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <!-- Logo -->
                <div class="flex items-center">
                    <div class="bg-blue-500 text-white p-2 rounded-lg">
                        <i class="fas fa-quote-left text-lg"></i>
                    </div>
                    <h1 class="ml-3 text-2xl font-bold text-gray-800">QuoteInspire</h1>
                </div>

                <!-- Navigation -->
<nav class="flex items-center space-x-6">
    <a href="{{ url('/') }}" class="text-gray-600 hover:text-blue-600 font-medium {{ request()->is('/') ? 'text-blue-600 border-b-2 border-blue-600 pb-1' : '' }}">Home</a>
    
    <!-- Categories Dropdown -->
    <div class="relative group">
        <button class="text-gray-600 hover:text-blue-600 font-medium flex items-center {{ request()->is('categories*') ? 'text-blue-600 border-b-2 border-blue-600 pb-1' : '' }}">
            Kategori
            <i class="fas fa-chevron-down ml-1 text-xs"></i>
        </button>
        
        <!-- Dropdown Menu -->
        <div class="absolute top-full left-0 mt-2 w-48 bg-white rounded-lg shadow-xl border border-gray-200 py-2 z-50 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform group-hover:scale-100 scale-95">
            <a href="{{ url('/categories') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition duration-300">
                <i class="fas fa-th-large mr-2 text-gray-400"></i> All Categories
            </a>
            <div class="border-t border-gray-100 my-1"></div>
            <a href="{{ url('/categories/motivation') }}" class="block px-4 py-2 text-gray-700 hover:bg-yellow-50 hover:text-yellow-600 transition duration-300">
                <i class="fas fa-fire mr-2 text-yellow-500"></i> Motivation
            </a>
            <a href="{{ url('/categories/love') }}" class="block px-4 py-2 text-gray-700 hover:bg-pink-50 hover:text-pink-600 transition duration-300">
                <i class="fas fa-heart mr-2 text-pink-500"></i> Love
            </a>
            <a href="{{ url('/categories/self') }}" class="block px-4 py-2 text-gray-700 hover:bg-green-50 hover:text-green-600 transition duration-300">
                <i class="fas fa-user mr-2 text-green-500"></i> Self
            </a>
            <a href="{{ url('/categories/life') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition duration-300">
                <i class="fas fa-leaf mr-2 text-blue-500"></i> Life
            </a>
        </div>
    </div>
    
    <a href="{{ url('/about') }}" class="text-gray-600 hover:text-blue-600 font-medium {{ request()->is('about') ? 'text-blue-600 border-b-2 border-blue-600 pb-1' : '' }}">Tentang</a>
    <a href="{{ url('/contact') }}" class="text-gray-600 hover:text-blue-600 font-medium {{ request()->is('contact') ? 'text-blue-600 border-b-2 border-blue-600 pb-1' : '' }}">Kontak</a>
</nav>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="text-center text-gray-600">
                <p>&copy; 2025 QuoteInspire. Semua hak cipta dilindungi.</p>
                <p class="mt-2 text-sm">Kumpulan quote inspirasi untuk memotivasi hari Anda</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript Functions -->
    <script>
        // Copy to Clipboard Function
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                showNotification('Quote berhasil disalin!');
            });
        }

        // Toggle Favorite
        function toggleFavorite(button) {
            button.classList.toggle('favorited');
            const icon = button.querySelector('i');
            if (button.classList.contains('favorited')) {
                icon.className = 'fas fa-heart';
                showNotification('Ditambahkan ke favorit');
            } else {
                icon.className = 'far fa-heart';
                showNotification('Dihapus dari favorit');
            }
        }

        // Share Quote
        function shareQuote(quote, author) {
            const text = `"${quote}" - ${author}`;
            if (navigator.share) {
                navigator.share({
                    title: 'Quote Inspirasi',
                    text: text
                });
            } else {
                copyToClipboard(text);
            }
        }

        // Random Quote Generator
        function getRandomQuote() {
            const quotes = [
                {
                    id: 1,
                    quote: "The only way to do great work is to love what you do.",
                    author: "Steve Jobs"
                },
                {
                    id: 2, 
                    quote: "Innovation distinguishes between a leader and a follower.",
                    author: "Steve Jobs"
                },
                {
                    id: 3,
                    quote: "Life is what happens when you're busy making other plans.",
                    author: "John Lennon"
                },
                {
                    id: 4,
                    quote: "Hidupmu adalah kanvas; hari ini, lukislah dengan warna-warna cerah dan penuh semangat.",
                    author: "Elgun"
                }
            ];
            
            const random = quotes[Math.floor(Math.random() * quotes.length)];
            const container = document.getElementById('randomQuoteContainer');
            
            document.getElementById('randomQuote').innerHTML = `"${random.quote}"`;
            document.getElementById('randomAuthor').innerHTML = `- ${random.author}`;
            
            // Update tombol aksi untuk quote random
            document.getElementById('randomCopy').setAttribute('onclick', `copyToClipboard('${random.quote} - ${random.author}')`);
            document.getElementById('randomShare').setAttribute('onclick', `shareQuote('${random.quote}', '${random.author}')`);
            document.getElementById('randomFavorite').setAttribute('data-quote-id', random.id);
            
            container.classList.remove('hidden');
            container.scrollIntoView({ behavior: 'smooth' });
        }

        // Notification System
        function showNotification(message) {
            // Remove existing notification
            const existingNotification = document.getElementById('customNotification');
            if (existingNotification) {
                existingNotification.remove();
            }

            // Create new notification
            const notification = document.createElement('div');
            notification.id = 'customNotification';
            notification.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transform transition-all duration-300 animate-bounce';
            notification.innerHTML = `
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    <span>${message}</span>
                </div>
            `;

            document.body.appendChild(notification);

            // Auto remove after 3 seconds
            setTimeout(() => {
                notification.classList.add('opacity-0', 'transform', 'scale-95');
                setTimeout(() => {
                    notification.remove();
                }, 300);
            }, 2000);
        }

        // Load favorite states on page load
        document.addEventListener('DOMContentLoaded', function() {
            const favoriteButtons = document.querySelectorAll('[data-quote-id]');
            favoriteButtons.forEach(button => {
                const quoteId = button.dataset.quoteId;
                if (localStorage.getItem('favorite_' + quoteId)) {
                    button.classList.add('favorited');
                    const icon = button.querySelector('i');
                    if (icon) {
                        icon.className = 'fas fa-heart';
                    }
                }
            });
        });
    </script>
</body>
</html>