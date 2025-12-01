<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Data statistik untuk dashboard
        $stats = [
            'totalQuotes' => 0,
            'totalKategori' => 0,
            'quotesUnggulan' => 0,
            'quoteHariIni' => null
        ];

        return view('admin.dashboard', compact('stats'));
    }
}