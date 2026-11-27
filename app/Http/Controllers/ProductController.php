<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class ProductController extends Controller
{
    public function show($category, $product)
    {
        $cat = Category::where('slug', $category)->where('active', true)->firstOrFail();

        // The product must belong to this category and be published (previously any slug resolved, even drafts).
        $prod = Product::where('slug', $product)
            ->where('category_id', $cat->id)
            ->where('published', true)
            ->with('images', 'category')
            ->firstOrFail();

        $related = Product::where('category_id', $cat->id)
            ->where('published', true)
            ->where('id', '!=', $prod->id)
            ->with('images')
            ->orderBy('display_order')
            ->take(3)
            ->get();

        return view('products.show', ['product' => $prod, 'category' => $cat, 'related' => $related]);
    }
}
