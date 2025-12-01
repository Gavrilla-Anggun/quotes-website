@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <!-- Header Section -->
    <section class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-800 mb-4">Hubungi Kami</h1>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto">
            Ada pertanyaan, saran, atau ingin berbagi quote inspirasi? Kami siap mendengarkan Anda!
        </p>
    </section>

    <div class="grid lg:grid-cols-2 gap-12">
        <!-- Contact Form -->
        <div class="bg-white rounded-2xl p-8 shadow-lg">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Kirim Pesan</h2>
            
            <form id="contactForm">
                <div class="space-y-6">
                    <!-- Nama -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300"
                            placeholder="Masukkan nama lengkap Anda"
                        >
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300"
                            placeholder="email@contoh.com"
                        >
                    </div>

                    <!-- Subject -->
                    <div>
                        <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">Subjek</label>
                        <select 
                            id="subject" 
                            name="subject"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300"
                        >
                            <option value="">Pilih subjek pesan</option>
                            <option value="saran">Saran untuk website</option>
                            <option value="quote">Mengirim quote</option>
                            <option value="kerjasama">Kerjasama</option>
                            <option value="laporan">Laporan masalah</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>

                    <!-- Message -->
                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Pesan</label>
                        <textarea 
                            id="message" 
                            name="message"
                            rows="6"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300 resize-none"
                            placeholder="Tulis pesan Anda di sini..."
                        ></textarea>
                    </div>

                    <!-- Submit Button -->
                    <button 
                        type="submit"
                        class="w-full bg-blue-500 hover:bg-blue-600 text-white font-semibold py-3 px-6 rounded-lg transition duration-300 transform hover:scale-105"
                    >
                        <i class="fas fa-paper-plane mr-2"></i> Kirim Pesan
                    </button>
                </div>
            </form>
        </div>

        <!-- Contact Info -->
        <div class="space-y-8">
            <!-- Info Kontak -->
            <div class="bg-white rounded-2xl p-8 shadow-lg">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Informasi Kontak</h2>
                
                <div class="space-y-4">
                    <!-- Email -->
                    <div class="flex items-start">
                        <div class="bg-blue-100 p-3 rounded-lg mr-4">
                            <i class="fas fa-envelope text-blue-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Email</h3>
                            <p class="text-gray-600">hello@quoteinspire.com</p>
                            <p class="text-sm text-gray-500">Response dalam 24 jam</p>
                        </div>
                    </div>

                    <!-- Social Media -->
                    <div class="flex items-start">
                        <div class="bg-purple-100 p-3 rounded-lg mr-4">
                            <i class="fas fa-share-alt text-purple-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Media Sosial</h3>
                            <div class="flex space-x-4 mt-2">
                                <a href="#" class="text-gray-400 hover:text-blue-500 transition duration-300">
                                    <i class="fab fa-facebook text-2xl"></i>
                                </a>
                                <a href="#" class="text-gray-400 hover:text-pink-500 transition duration-300">
                                    <i class="fab fa-instagram text-2xl"></i>
                                </a>
                                <a href="#" class="text-gray-400 hover:text-blue-400 transition duration-300">
                                    <i class="fab fa-twitter text-2xl"></i>
                                </a>
                            </div>
                        </div>
                    </div>


                </div>
            </div>

            <!-- FAQ Section -->
            <div class="bg-white rounded-2xl p-8 shadow-lg">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Pertanyaan Umum</h2>
                
                <div class="space-y-4">
                    <!-- FAQ 1 -->
                    <div class="border-b border-gray-200 pb-4">
                        <h3 class="font-semibold text-gray-800 mb-2">Bagaimana cara mengirim quote?</h3>
                        <p class="text-gray-600 text-sm">Anda bisa mengirim quote melalui form kontak dengan memilih subjek "Mengirim quote". Pastikan mencantumkan sumber yang valid.</p>
                    </div>

                    <!-- FAQ 2 -->
                    <div class="border-b border-gray-200 pb-4">
                        <h3 class="font-semibold text-gray-800 mb-2">Berapa lama proses moderasi quote?</h3>
                        <p class="text-gray-600 text-sm">Proses moderasi biasanya memakan waktu 1-3 hari kerja. Kami akan memastikan quote memenuhi panduan konten kami.</p>
                    </div>

                    <!-- FAQ 3 -->
                    <div>
                        <h3 class="font-semibold text-gray-800 mb-2">Bisakah saya request fitur tertentu?</h3>
                        <p class="text-gray-600 text-sm">Tentu! Kami sangat terbuka dengan saran dan masukan untuk membuat QuoteInspire lebih baik.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Success Modal -->
<div id="successModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 transition-opacity duration-300 opacity-0 pointer-events-none">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-2xl p-8 max-w-md w-full transform transition-all duration-300 scale-95">
            <div class="text-center">
                <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-check text-green-600 text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">Pesan Terkirim!</h3>
                <p class="text-gray-600 mb-6">Terima kasih telah menghubungi kami. Kami akan membalas pesan Anda secepatnya.</p>
                <button 
                    onclick="closeSuccessModal()"
                    class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-6 rounded-lg transition duration-300"
                >
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Contact Form Handling
    document.getElementById('contactForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Simulate form submission
        const formData = {
            name: document.getElementById('name').value,
            email: document.getElementById('email').value,
            subject: document.getElementById('subject').value,
            message: document.getElementById('message').value
        };
        
        // Show success modal
        showSuccessModal();
        
        // Reset form
        this.reset();
    });

    function showSuccessModal() {
        const modal = document.getElementById('successModal');
        modal.classList.remove('opacity-0', 'pointer-events-none');
        modal.classList.add('opacity-100', 'pointer-events-auto');
        
        setTimeout(() => {
            modal.querySelector('div > div').classList.remove('scale-95');
            modal.querySelector('div > div').classList.add('scale-100');
        }, 100);
    }

    function closeSuccessModal() {
        const modal = document.getElementById('successModal');
        modal.querySelector('div > div').classList.remove('scale-100');
        modal.querySelector('div > div').classList.add('scale-95');
        
        setTimeout(() => {
            modal.classList.remove('opacity-100', 'pointer-events-auto');
            modal.classList.add('opacity-0', 'pointer-events-none');
        }, 300);
    }

    // Close modal when clicking outside
    document.getElementById('successModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeSuccessModal();
        }
    });
</script>
@endsection