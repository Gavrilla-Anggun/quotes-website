<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/categories', function () {
    $categories = [
        [
            'name' => 'Motivation',
            'slug' => 'motivation',
            'description' => 'Quote penyemangat untuk menginspirasi hari Anda',
            'count' => 128,
            'icon' => 'fas fa-fire',
            'iconColor' => 'bg-yellow-500',
            'borderColor' => 'border-l-yellow-500',
            'countColor' => 'bg-yellow-100 text-yellow-800',
            'previewQuotes' => [
                ['text' => 'Fokus pada solusi, bukan masalah', 'author' => 'Ansel'],
                ['text' => 'Believe you can and you\'re halfway there', 'author' => 'Theodore Roosevelt']
            ]
        ],
        [
            'name' => 'Love',
            'slug' => 'love', 
            'description' => 'Kata-kata cinta dan hubungan yang menyentuh hati',
            'count' => 95,
            'icon' => 'fas fa-heart',
            'iconColor' => 'bg-pink-500',
            'borderColor' => 'border-l-pink-500',
            'countColor' => 'bg-pink-100 text-pink-800',
            'previewQuotes' => [
                ['text' => 'Love is not what you say, it\'s what you do', 'author' => 'Gavrilla'],
                ['text' => 'Love is composed of a single soul inhabiting two bodies', 'author' => 'Aristotle']
            ]
        ],
        [
            'name' => 'Self',
            'slug' => 'self',
            'description' => 'Pengembangan diri dan pencarian jati diri',
            'count' => 87,
            'icon' => 'fas fa-user',
            'iconColor' => 'bg-green-500',
            'borderColor' => 'border-l-green-500',
            'countColor' => 'bg-green-100 text-green-800',
            'previewQuotes' => [
                ['text' => 'Kamu jauh lebih kuat dari apa yang kamu pikirkan', 'author' => 'Valishia'],
                ['text' => 'The only person you should try to be better than is who you were yesterday', 'author' => 'Unknown']
            ]
        ],
        [
            'name' => 'Life', 
            'slug' => 'life',
            'description' => 'Filsafat kehidupan dan makna keberadaan',
            'count' => 156,
            'icon' => 'fas fa-leaf',
            'iconColor' => 'bg-blue-500',
            'borderColor' => 'border-l-blue-500',
            'countColor' => 'bg-blue-100 text-blue-800',
            'previewQuotes' => [
                ['text' => 'jangan berharap jalan pintas menuju masa depan yang sukses, segala hal di dunia butuh proses', 'author' => 'Elgun'],
                ['text' => 'The purpose of our lives is to be happy', 'author' => 'Dalai Lama']
            ]
        ]
    ];

    return view('categories', [
        'categories' => $categories,
        'totalQuotes' => 466,
        'favoriteQuotes' => 234,
        'popularCategory' => 'Life'
    ]);
});

Route::get('/categories/{slug}', function ($slug) {
    $categories = [
        'motivation' => [
            'name' => 'Motivation',
            'slug' => 'motivation',
            'description' => 'Quote penyemangat untuk menginspirasi hari Anda',
            'count' => 128,
            'icon' => 'fas fa-fire',
            'gradient' => 'from-yellow-500 to-orange-600',
            'cardBg' => 'bg-yellow-50',
            'iconColor' => 'bg-yellow-500',
            'tagColor' => 'bg-yellow-100 text-yellow-800',
            'quotes' => [
                [
                    'id' => 1,
                    'text' => 'Fokus pada solusi, bukan masalah',
                    'author' => 'Ansel'
                ],
                [
                    'id' => 2, 
                    'text' => 'Believe you can and you\'re halfway there',
                    'author' => 'Theodore Roosevelt',
                    'source' => 'Success'
                ],
                [
                    'id' => 3,
                    'text' => 'Your time is limited, don\'t waste it living someone else\'s life',
                    'author' => 'Steve Jobs',
                    'source' => 'Life'
                ]
            ]
        ],
        'love' => [
            'name' => 'Love',
            'slug' => 'love',
            'description' => 'Kata-kata cinta dan hubungan yang menyentuh hati', 
            'count' => 95,
            'icon' => 'fas fa-heart',
            'gradient' => 'from-pink-500 to-rose-600',
            'cardBg' => 'bg-pink-50',
            'iconColor' => 'bg-pink-500',
            'tagColor' => 'bg-pink-100 text-pink-800',
            'quotes' => [
                [
                    'id' => 4,
                    'text' => ' Love is not what you say, it’s what you do',
                    'author' => 'Gavrilla'
                ],
                [
                    'id' => 5,
                    'text' => 'Love is composed of a single soul inhabiting two bodies', 
                    'author' => 'Aristotle',
                    'source' => 'Philosophy'
                ]
            ]
        ],
        'self' => [
            'name' => 'Self', 
            'slug' => 'self',
            'description' => 'Pengembangan diri dan pencarian jati diri',
            'count' => 87,
            'icon' => 'fas fa-user',
            'gradient' => 'from-green-500 to-emerald-600',
            'cardBg' => 'bg-green-50', 
            'iconColor' => 'bg-green-500',
            'tagColor' => 'bg-green-100 text-green-800',
            'quotes' => [
                [
                    'id' => 6,
                    'text' => 'Kamu jauh lebih kuat dari apa yang kamu pikirkan',
                    'author' => 'Valishia'
                ],
                [
                    'id' => 7,
                    'text' => 'The only person you should try to be better than is who you were yesterday',
                    'author' => 'Unknown', 
                    'source' => 'Growth'
                ]
            ]
        ],
        'life' => [
            'name' => 'Life',
            'slug' => 'life',
            'description' => 'Filsafat kehidupan dan makna keberadaan',
            'count' => 156, 
            'icon' => 'fas fa-leaf',
            'gradient' => 'from-blue-500 to-cyan-600',
            'cardBg' => 'bg-blue-50',
            'iconColor' => 'bg-blue-500',
            'tagColor' => 'bg-blue-100 text-blue-800',
            'quotes' => [
                [
                    'id' => 8,
                    'text' => 'Jangan berharap jalan pintas menuju masa depan yang sukses, segala hal di dunia butuh proses',
                    'author' => 'Elgun'
                ],
                [
                    'id' => 9,
                    'text' => 'The purpose of our lives is to be happy',
                    'author' => 'Dalai Lama',
                ]
            ]
        ]
    ];

    if (!array_key_exists($slug, $categories)) {
        abort(404);
    }

    return view('category-detail', ['category' => $categories[$slug]]);
});

Route::get('/about', function () {
    return view('about');
});

// Halaman login admin
Route::get('/login', function () {
    // Jika sudah login, redirect ke admin dashboard
    if (isset($_COOKIE['admin_logged_in']) && $_COOKIE['admin_logged_in'] === 'true') {
        return redirect('/admin');
    }
    return view('auth.login');
})->name('login');

// Halaman admin utama (dashboard)
Route::get('/admin', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');

// Halaman kelola quotes
Route::get('/admin/quotes', function () {
    return view('admin.quotes');
})->name('admin.quotes');

// Halaman kelola kategori
Route::get('/admin/categories', function () {
    return view('admin.categories');
})->name('admin.categories');

// Route logout
Route::get('/logout', function () {
    setcookie('admin_logged_in', 'false', time() - 3600, '/');
    return view('auth.logout');
})->name('logout');