<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\QuoteRequest;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'new_quotes' => QuoteRequest::where('status', 'NEW')->count(),
            'total_quotes' => QuoteRequest::count(),
            'quotes_week' => QuoteRequest::where('created_at', '>=', now()->subDays(7))->count(),
            'products' => Product::count(),
            'published' => Product::where('published', true)->count(),
            'categories' => Category::count(),
        ];

        $recentQuotes = QuoteRequest::with('product')->orderByDesc('created_at')->limit(6)->get();
        $needsAttention = Category::where('active', true)->doesntHave('items')->count();

        return view('admin.dashboard', compact('stats', 'recentQuotes', 'needsAttention'));
    }
}
