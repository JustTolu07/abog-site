<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\QuoteRequest;

class QuoteRequestController extends Controller
{
    public function index()
    {
        $quotes = QuoteRequest::with('product')->orderBy('created_at', 'desc')->get();
        return view('admin.quotes.index', compact('quotes'));
    }

    public function destroy(QuoteRequest $quote)
    {
        $quote->delete();
        return redirect()->route('admin.quotes.index')->with('success', 'Quote request deleted successfully.');
    }
}
