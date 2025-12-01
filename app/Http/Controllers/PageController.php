<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PageController extends Controller
{
    public function home()
    {
        $featuredQuotes = Quote::inRandomOrder()->limit(6)->get();
        $categories = Quote::select('category')->distinct()->get();
        $latestQuotes = Quote::latest()->limit(4)->get();
        
        return view('home', compact('featuredQuotes', 'categories', 'latestQuotes'));
    }
    
    public function about()
    {
        $teamMembers = [
            [
                'name' => 'Ahmad Rizki',
                'role' => 'Founder & CEO',
                'image' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80',
                'bio' => 'Penggiat motivasi dan pengembangan diri dengan pengalaman 10 tahun di bidangnya.'
            ],
            [
                'name' => 'Sari Dewi',
                'role' => 'Content Writer',
                'image' => 'https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80',
                'bio' => 'Penulis konten inspiratif yang passionate tentang kata-kata yang mengubah hidup.'
            ],
            [
                'name' => 'Budi Santoso',
                'role' => 'Web Developer',
                'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80',
                'bio' => 'Developer yang memastikan website berjalan dengan baik dan user-friendly.'
            ],
        ];
        
        return view('about', compact('teamMembers'));
    }
    
    public function contact()
    {
        return view('contact');
    }
    
    public function sendMessage(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);
        
        // Here you can implement email sending logic
        // For demo purposes, we'll just flash a success message
        
        return redirect()->route('contact')
            ->with('success', 'Pesan Anda telah berhasil dikirim! Kami akan membalas dalam 1-2 hari kerja.');
    }
}