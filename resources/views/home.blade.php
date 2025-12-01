@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <!-- Hero Section - Quote of the Day -->
    <section class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl p-6 md:p-8 text-white mb-12 shadow-lg">
        <div class="text-center max-w-4xl mx-auto">
            <div class="flex justify-center items-center mb-4">
                <i class="fas fa-star text-yellow-300 text-xl md:text-2xl"></i>
                <span class="ml-2 text-lg md:text-xl font-semibold">Quote Hari Ini</span>
            </div>
            
            <blockquote class="text-xl md:text-2xl lg:text-3xl font-light leading-relaxed mb-4 md:mb-6">
                "Jadilah cahaya dalam kegelapan orang lain."
            </blockquote>
            
            <p class="text-lg md:text-xl font-medium mb-6 md:mb-8">- Ansel</p>
            
            <!-- Tombol Aksi -->
            <div class="flex flex-col sm:flex-row justify-center space-y-3 sm:space-y-0 sm:space-x-4">
                <button 
                    onclick="copyToClipboard('Jadilah cahaya dalam kegelapan orang lain. - Ansel')"
                    class="bg-white text-blue-600 px-4 py-2 md:px-6 md:py-3 rounded-lg font-semibold hover:bg-gray-100 transition duration-300 flex items-center justify-center"
                >
                    <i class="far fa-copy mr-2"></i> Salin
                </button>
                
                <button 
                    onclick="toggleFavorite(this)"
                    data-quote-id="daily"
                    class="bg-white text-blue-600 px-4 py-2 md:px-6 md:py-3 rounded-lg font-semibold hover:bg-gray-100 transition duration-300 flex items-center justify-center"
                >
                    <i class="far fa-heart mr-2"></i> Favorit
                </button>
                
                <button 
                    onclick="shareQuote('The only way to do great work is to love what you do.', 'Steve Jobs')"
                    class="bg-white text-blue-600 px-4 py-2 md:px-6 md:py-3 rounded-lg font-semibold hover:bg-gray-100 transition duration-300 flex items-center justify-center"
                >
                    <i class="fas fa-share-alt mr-2"></i> Bagikan
                </button>
            </div>
        </div>
    </section>

    <!-- Quote Acak Section -->
    <section class="mb-12">
        <div class="text-center mb-8">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4">Butuh Inspirasi Lain?</h2>
            <button 
                onclick="getRandomQuote()"
                class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 md:px-8 md:py-4 rounded-lg font-semibold transition duration-300 text-base md:text-lg flex items-center mx-auto shadow-lg"
            >
                <i class="fas fa-dice mr-2"></i> Get a random quote
            </button>
        </div>
        
        <!-- Display Random Quote -->
        <div id="randomQuoteContainer" class="bg-white rounded-xl p-6 shadow-md max-w-2xl mx-auto text-center hidden">
            <p id="randomQuote" class="text-lg md:text-xl text-gray-700 mb-4"></p>
            <p id="randomAuthor" class="text-base md:text-lg font-medium text-gray-600 mb-4"></p>
            
            <div class="flex justify-center space-x-4">
                <button id="randomCopy" class="text-gray-400 hover:text-blue-500 transition duration-300">
                    <i class="far fa-copy text-lg"></i>
                </button>
                <button id="randomFavorite" onclick="toggleFavorite(this)" class="text-gray-400 hover:text-red-500 transition duration-300">
                    <i class="far fa-heart text-lg"></i>
                </button>
                <button id="randomShare" class="text-gray-400 hover:text-green-500 transition duration-300">
                    <i class="fas fa-share-alt text-lg"></i>
                </button>
            </div>
        </div>
    </section>

    <!-- Kategori Cepat -->
    <section class="mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Jelajahi Kategori</h2>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
            <!-- Motivasi -->
            <a href="#" class="bg-white rounded-xl p-4 md:p-6 shadow-md hover:shadow-lg transition duration-300 text-center group quote-card">
                <div class="bg-yellow-100 w-12 h-12 md:w-16 md:h-16 rounded-full flex items-center justify-center mx-auto mb-3 md:mb-4 group-hover:bg-yellow-200 transition duration-300">
                    <i class="fas fa-fire text-yellow-600 text-xl md:text-2xl"></i>
                </div>
                <h3 class="font-semibold text-gray-800 text-base md:text-lg">Motivation</h3>
                <p class="text-gray-600 text-xs md:text-sm mt-1 md:mt-2">128 quotes</p>
            </a>
            
            <!-- Cinta -->
            <a href="#" class="bg-white rounded-xl p-4 md:p-6 shadow-md hover:shadow-lg transition duration-300 text-center group quote-card">
                <div class="bg-pink-100 w-12 h-12 md:w-16 md:h-16 rounded-full flex items-center justify-center mx-auto mb-3 md:mb-4 group-hover:bg-pink-200 transition duration-300">
                    <i class="fas fa-heart text-pink-600 text-xl md:text-2xl"></i>
                </div>
                <h3 class="font-semibold text-gray-800 text-base md:text-lg">Love</h3>
                <p class="text-gray-600 text-xs md:text-sm mt-1 md:mt-2">95 quotes</p>
            </a>
            
            <!-- Diri Sendiri -->
            <a href="#" class="bg-white rounded-xl p-4 md:p-6 shadow-md hover:shadow-lg transition duration-300 text-center group quote-card">
                <div class="bg-green-100 w-12 h-12 md:w-16 md:h-16 rounded-full flex items-center justify-center mx-auto mb-3 md:mb-4 group-hover:bg-green-200 transition duration-300">
                    <i class="fas fa-user text-green-600 text-xl md:text-2xl"></i>
                </div>
                <h3 class="font-semibold text-gray-800 text-base md:text-lg">Oneself</h3>
                <p class="text-gray-600 text-xs md:text-sm mt-1 md:mt-2">87 quotes</p>
            </a>
            
            <!-- Kehidupan -->
            <a href="#" class="bg-white rounded-xl p-4 md:p-6 shadow-md hover:shadow-lg transition duration-300 text-center group quote-card">
                <div class="bg-blue-100 w-12 h-12 md:w-16 md:h-16 rounded-full flex items-center justify-center mx-auto mb-3 md:mb-4 group-hover:bg-blue-200 transition duration-300">
                    <i class="fas fa-leaf text-blue-600 text-xl md:text-2xl"></i>
                </div>
                <h3 class="font-semibold text-gray-800 text-base md:text-lg">Life</h3>
                <p class="text-gray-600 text-xs md:text-sm mt-1 md:mt-2">156 quotes</p>
            </a>
        </div>
    </section>

    <!-- Quote Terbaru -->
    <section class="mb-12">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-2 sm:mb-0">Quote Terbaru</h2>
            <a href="{{ url('/categories') }}" class="text-blue-600 hover:text-blue-700 font-medium flex items-center">
                Lihat Semua <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
            <!-- Quote 1 -->
            <div class="bg-white rounded-xl p-4 md:p-6 shadow-md quote-card">
                <p class="text-gray-700 text-base md:text-lg mb-3 md:mb-4">"The future belongs to those who believe in the beauty of their dreams."</p>
                <div class="flex justify-between items-center">
                    <span class="font-medium text-gray-800 text-sm md:text-base">- Eleanor Roosevelt</span>
                    <div class="flex space-x-2">
                        <button onclick="copyToClipboard('The future belongs to those who believe in the beauty of their dreams. - Eleanor Roosevelt')" 
                                class="text-gray-400 hover:text-blue-500 transition duration-300">
                            <i class="far fa-copy text-sm md:text-base"></i>
                        </button>
                        <button onclick="toggleFavorite(this)" 
                                data-quote-id="1"
                                class="text-gray-400 hover:text-red-500 transition duration-300">
                            <i class="far fa-heart text-sm md:text-base"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Quote 2 -->
            <div class="bg-white rounded-xl p-4 md:p-6 shadow-md quote-card">
                <p class="text-gray-700 text-base md:text-lg mb-3 md:mb-4">"It is during our darkest moments that we must focus to see the light."</p>
                <div class="flex justify-between items-center">
                    <span class="font-medium text-gray-800 text-sm md:text-base">- Aristotle</span>
                    <div class="flex space-x-2">
                        <button onclick="copyToClipboard('It is during our darkest moments that we must focus to see the light. - Aristotle')" 
                                class="text-gray-400 hover:text-blue-500 transition duration-300">
                            <i class="far fa-copy text-sm md:text-base"></i>
                        </button>
                        <button onclick="toggleFavorite(this)" 
                                data-quote-id="2"
                                class="text-gray-400 hover:text-red-500 transition duration-300">
                            <i class="far fa-heart text-sm md:text-base"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Quote 3 -->
            <div class="bg-white rounded-xl p-4 md:p-6 shadow-md quote-card">
                <p class="text-gray-700 text-base md:text-lg mb-3 md:mb-4">"Whoever is happy will make others happy too."</p>
                <div class="flex justify-between items-center">
                    <span class="font-medium text-gray-800 text-sm md:text-base">- Anne Frank</span>
                    <div class="flex space-x-2">
                        <button onclick="copyToClipboard('Whoever is happy will make others happy too. - Anne Frank')" 
                                class="text-gray-400 hover:text-blue-500 transition duration-300">
                            <i class="far fa-copy text-sm md:text-base"></i>
                        </button>
                        <button onclick="toggleFavorite(this)" 
                                data-quote-id="3"
                                class="text-gray-400 hover:text-red-500 transition duration-300">
                            <i class="far fa-heart text-sm md:text-base"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Quote 4 -->
            <div class="bg-white rounded-xl p-4 md:p-6 shadow-md quote-card">
                <p class="text-gray-700 text-base md:text-lg mb-3 md:mb-4">"Tetap tenang dan percaya pada dirimu sendiri; ini adalah kunci untuk menaklukkan hari ini."</p>
                <div class="flex justify-between items-center">
                    <span class="font-medium text-gray-800 text-sm md:text-base">- PP</span>
                    <div class="flex space-x-2">
                        <button onclick="copyToClipboard('Tetap tenang dan percaya pada dirimu sendiri; ini adalah kunci untuk menaklukkan hari ini. - PP')" 
                                class="text-gray-400 hover:text-blue-500 transition duration-300">
                            <i class="far fa-copy text-sm md:text-base"></i>
                        </button>
                        <button onclick="toggleFavorite(this)" 
                                data-quote-id="4"
                                class="text-gray-400 hover:text-red-500 transition duration-300">
                            <i class="far fa-heart text-sm md:text-base"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Quote 5 -->
            <div class="bg-white rounded-xl p-4 md:p-6 shadow-md quote-card">
                <p class="text-gray-700 text-base md:text-lg mb-3 md:mb-4">"In the middle of difficulty lies opportunity."</p>
                <div class="flex justify-between items-center">
                    <span class="font-medium text-gray-800 text-sm md:text-base">- Albert Einstein</span>
                    <div class="flex space-x-2">
                        <button onclick="copyToClipboard('In the middle of difficulty lies opportunity. - Albert Einstein')" 
                                class="text-gray-400 hover:text-blue-500 transition duration-300">
                            <i class="far fa-copy text-sm md:text-base"></i>
                        </button>
                        <button onclick="toggleFavorite(this)" 
                                data-quote-id="5"
                                class="text-gray-400 hover:text-red-500 transition duration-300">
                            <i class="far fa-heart text-sm md:text-base"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Quote 6 -->
            <div class="bg-white rounded-xl p-4 md:p-6 shadow-md quote-card">
                <p class="text-gray-700 text-base md:text-lg mb-3 md:mb-4">"Tetap jadi dirimu sendiri karena keaslianmu adalah kekuatanmu."</p>
                <div class="flex justify-between items-center">
                    <span class="font-medium text-gray-800 text-sm md:text-base">- MVN </span>
                    <div class="flex space-x-2">
                        <button onclick="copyToClipboard('Tetap jadi dirimu sendiri karena keaslianmu adalah kekuatanmu. - MVN')" 
                                class="text-gray-400 hover:text-blue-500 transition duration-300">
                            <i class="far fa-copy text-sm md:text-base"></i>
                        </button>
                        <button onclick="toggleFavorite(this)" 
                                data-quote-id="6"
                                class="text-gray-400 hover:text-red-500 transition duration-300">
                            <i class="far fa-heart text-sm md:text-base"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

<script>
    // Enhanced notification dengan animasi
    function showNotification(message) {
        // Remove existing notification
        const existingNotification = document.getElementById('customNotification');
        if (existingNotification) {
            existingNotification.remove();
        }

        // Create new notification
        const notification = document.createElement('div');
        notification.id = 'customNotification';
        notification.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transform transition-all duration-300';
        notification.style.transform = 'translateX(100%)';
        notification.innerHTML = `
            <div class="flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                <span class="font-medium">${message}</span>
            </div>
        `;

        document.body.appendChild(notification);

        // Animate in
        setTimeout(() => {
            notification.style.transform = 'translateX(0)';
        }, 100);

        // Auto remove after 3 seconds
        setTimeout(() => {
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 300);
        }, 3000);
    }
</script>
@endsection