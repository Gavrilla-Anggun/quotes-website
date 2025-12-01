<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
    public function index(Request $request)
    {
        $query = Quote::query();
        
        if ($request->has('category') && $request->category != 'all') {
            $query->where('category', $request->category);
        }
        
        if ($request->has('search')) {
            $query->where(function($q) use ($request) {
                $q->where('content', 'like', '%' . $request->search . '%')
                  ->orWhere('author', 'like', '%' . $request->search . '%');
            });
        }
        
        $quotes = $query->latest()->paginate(12);
        $categories = Quote::select('category')->distinct()->get();
        
        return view('quotes.index', compact('quotes', 'categories'));
    }
    
    public function random()
    {
        $quote = Quote::inRandomOrder()->first();
        $relatedQuotes = Quote::where('category', $quote->category)
                            ->where('id', '!=', $quote->id)
                            ->inRandomOrder()
                            ->limit(3)
                            ->get();
        
        return view('quotes.random', compact('quote', 'relatedQuotes'));
    }
    
    public function byCategory($category)
    {
        $quotes = Quote::where('category', $category)->paginate(12);
        $categories = Quote::select('category')->distinct()->get();
        
        return view('quotes.category', compact('quotes', 'categories', 'category'));
    }
    
    public function show(Quote $quote)
    {
        $relatedQuotes = Quote::where('category', $quote->category)
                            ->where('id', '!=', $quote->id)
                            ->inRandomOrder()
                            ->limit(4)
                            ->get();
        
        return view('quotes.show', compact('quote', 'relatedQuotes'));
    }
}