<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    // The 'show' method handles requests for a single product view
    public function show($category, $product)
    {
        // Fetches the product from the database using the Model.
        // 'where' filters by slug, 'with' eager-loads related models to prevent N+1 query problems.
        // 'firstOrFail' retrieves the first matching record or throws a 404 Not Found exception if it doesn't exist.
        $prod = Product::where('slug', $product)->with('images','category')->firstOrFail();
        
        // Returns the View ('products.show' maps to resources/views/products/show.blade.php)
        // and passes the retrieved product data to it.
        return view('products.show', ['product' => $prod]);
    }
}
