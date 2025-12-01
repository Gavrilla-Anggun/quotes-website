@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <!-- Hero Section -->
    <section class="text-center mb-16">
        <div class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl p-8 md:p-12 text-white mb-8">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Tentang QuoteInspire</h1>
            <p class="text-xl md:text-2xl opacity-90 max-w-3xl mx-auto">
                Inspirasi adalah ruang untuk berhenti sejenak, membaca, merenung, dan kembali berani melangkah
            </p>
        </div>
    </section>

    <!-- Our Story -->
    <section class="mb-16">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Cerita Kami</h2>
                <div class="space-y-4 text-gray-600">
                    <p class="text-lg">
                        QuoteInspire lahir dari keyakinan bahwa <span class="text-blue-600 font-semibold">kata-kata memiliki kekuatan</span> untuk mengubah perspektif, memotivasi tindakan, dan menyentuh hati.
                    </p>
                    <p>
                        Didirikan pada tahun 2025, kami memulai perjalanan dengan misi sederhana: 
                        <span class="text-blue-600 font-semibold">menyebarkan inspirasi positif</span> ke setiap sudut dunia melalui kutipan-kutipan bermakna.
                    </p>
                    <p>
                        Setiap hari, ribuan pengguna menemukan semangat baru, penghiburan, dan perspektif segar melalui koleksi quote yang kami kumpulkan dengan penuh ketelitian.
                    </p>
                </div>
            </div>
            <div class="bg-blue-50 rounded-2xl p-8 text-center">
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-white rounded-xl p-6 shadow-lg">
                        <div class="text-3xl font-bold text-blue-600 mb-2">500+</div>
                        <div class="text-gray-600">Quote Inspiratif</div>
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow-lg">
                        <div class="text-3xl font-bold text-green-600 mb-2">50+</div>
                        <div class="text-gray-600">Penulis Terkenal</div>
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow-lg">
                        <div class="text-3xl font-bold text-purple-600 mb-2">4</div>
                        <div class="text-gray-600">Kategori Utama</div>
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow-lg">
                        <div class="text-3xl font-bold text-orange-600 mb-2">24/7</div>
                        <div class="text-gray-600">Tersedia Setiap Saat</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Mission & Vision -->
    <section class="mb-16">
        <div class="grid md:grid-cols-2 gap-8">
            <!-- Mission -->
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-8 text-white">
                <div class="bg-white bg-opacity-20 w-16 h-16 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-bullseye text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4">Misi Kami</h3>
                <p class="text-blue-100 leading-relaxed">
                    Inspirasi berkomitmen untuk membagikan pesan positif tentang love, life, self, dan motivation; menjadi teman perjalanan bagi mereka yang sedang mencari arah; serta mendorong generasi muda untuk berani bermimpi, bangkit, dan melangkah dengan penuh harapan.
                </p>
            </div>

            <!-- Vision -->
            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl p-8 text-white">
                <div class="bg-white bg-opacity-20 w-16 h-16 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-eye text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4">Visi Kami</h3>
                <p class="text-purple-100 leading-relaxed">
                    Menjadi ruang yang menginspirasi setiap hati untuk menemukan makna hidup, mencintai dengan tulus, dan terus bertumbuh melalui kata dan cerita.
                </p>
            </div>
        </div>
    </section>

    <!-- Our Values -->
    <section class="mb-16">
        <h2 class="text-3xl font-bold text-gray-800 text-center mb-12">Nilai-Nilai Kami</h2>
        
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Value 1 -->
            <div class="text-center bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition duration-300">
                <div class="bg-green-100 w-20 h-20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-heart text-green-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Integritas</h3>
                <p class="text-gray-600">
                    Dalam menjaga kejujuran dan ketulusan dalam setiap karya
                </p>
            </div>

            <!-- Value 2 -->
            <div class="text-center bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition duration-300">
                <div class="bg-blue-100 w-20 h-20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-users text-blue-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Inklusif</h3>
                <p class="text-gray-600">
                    Kami menghadirkan kebijaksanaan dari berbagai budaya, latar belakang, dan zaman untuk semua kalangan.
                </p>
            </div>

            <!-- Value 3 -->
            <div class="text-center bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition duration-300">
                <div class="bg-yellow-100 w-20 h-20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-seedling text-yellow-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Inovasi</h3>
                <p class="text-gray-600">
                 Untuk terus menghadirkan ide segar dan solusi yang bermakna
                </p>
            </div>
        </div>
    </section>

    <!-- Team Section  -->
<section class="mb-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-gray-800 text-center mb-12">Tim di Balik QuoteInspire</h2>
        
        <div class="flex flex-col md:flex-row justify-center items-center gap-8">
            <!-- Team Member 1 -->
            <div class="text-center bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition duration-300 flex-1 max-w-md">
                <div class="w-28 h-28 bg-gradient-to-r from-blue-400 to-blue-600 rounded-full mx-auto mb-6 flex items-center justify-center">
                    <span class="text-white text-2xl font-bold">SN</span>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Sella Nahak</h3>
                <p class="text-blue-600 font-medium mb-3">Copywriter</p>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Menyusun narasi strategis untuk memperkuat citra dan komunikasi brand inspirasi secara efektif.
                </p>
            </div>

            <!-- Team Member 2 -->
            <div class="text-center bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition duration-300 flex-1 max-w-md">
                <div class="w-28 h-28 bg-gradient-to-r from-purple-400 to-purple-600 rounded-full mx-auto mb-6 flex items-center justify-center">
                    <span class="text-white text-2xl font-bold">PP</span>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Putri Puspita</h3>
                <p class="text-purple-600 font-medium mb-3">Web Design</p>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Mengembangkan design yang memperkuat pesan dan nilai inspirasi melalui estetika yang harmonis.
                </p>
            </div>
        </div>
    </div>
</section>

    <!-- Community Impact -->
    <section class="mb-16">
        <div class="bg-gradient-to-r from-green-500 to-teal-600 rounded-2xl p-8 text-white">
            <div class="text-center max-w-3xl mx-auto">
                <h2 class="text-3xl font-bold mb-6">Dampak Komunitas</h2>
                <p class="text-xl mb-8 text-green-100">
                    Setiap hari, ribuan orang menemukan kekuatan baru melalui kata-kata yang kami bagikan. 
                    Inilah yang membuat kami terus bersemangat untuk berbagi inspirasi.
                </p>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    <div class="text-center">
                        <div class="text-3xl font-bold mb-2">10K+</div>
                        <div class="text-green-200">Pengguna Harian</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold mb-2">50K+</div>
                        <div class="text-green-200">Quote Dibagikan</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold mb-2">100+</div>
                        <div class="text-green-200">Negara</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold mb-2">95%</div>
                        <div class="text-green-200">Kepuasan Pengguna</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="text-center">
        <div class="bg-white rounded-2xl p-8 shadow-lg border-2 border-blue-200">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Mulai Perjalanan Inspirasi Anda</h2>
            <p class="text-gray-600 text-lg mb-6 max-w-2xl mx-auto">
                Bergabunglah dengan komunitas kami dan temukan kata-kata yang dapat mengubah hari bahkan hidup Anda.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ url('/') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-3 px-8 rounded-lg transition duration-300 transform hover:scale-105">
                    <i class="fas fa-home mr-2"></i> Jelajahi Quote
                </a>
                <a href="{{ url('/contact') }}" class="bg-white border-2 border-blue-500 text-blue-500 hover:bg-blue-50 font-semibold py-3 px-8 rounded-lg transition duration-300 transform hover:scale-105">
                    <i class="fas fa-envelope mr-2"></i> Hubungi Kami
                </a>
            </div>
        </div>
    </section>

</div>
@endsection