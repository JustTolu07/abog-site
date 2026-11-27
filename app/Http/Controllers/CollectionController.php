<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class CollectionController extends Controller
{
    /** 12-column editorial grid, repeated: 8+4, 4+8, 6+6, 4+4+4, 6+6, 12. */
    private const ROW_PATTERN = [[8, 4], [4, 8], [6, 6], [4, 4, 4], [6, 6], [12]];

    public function index()
    {
        $categories = Category::where('active', true)->orderBy('display_order')->orderBy('name')->get();

        $products = Product::published()
            ->whereIn('category_id', $categories->pluck('id'))
            ->with(['images', 'category'])
            ->orderBy('display_order')
            ->orderBy('id')
            ->get();

        $counts = $products->groupBy('category_id')->map->count();
        $categories = $categories->filter(fn ($c) => ($counts[$c->id] ?? 0) > 0)->values();
        $spans = $this->spansFor($products->count());

        return view('collections.index', compact('categories', 'products', 'counts', 'spans'));
    }

    public function showCategory($slug)
    {
        $category = Category::where('slug', $slug)->where('active', true)->firstOrFail();
        $products = $category->products()->where('published', true)->with('images')->get();

        return view('collections.category', compact('category', 'products'));
    }

    /** Column span per card so every row of the grid is filled, including the last one. */
    private function spansFor(int $count): array
    {
        $spans = [];
        $row = 0;

        while (count($spans) < $count) {
            $pattern = self::ROW_PATTERN[$row % count(self::ROW_PATTERN)];
            $remaining = $count - count($spans);

            if ($remaining < count($pattern)) {
                $pattern = array_fill(0, $remaining, intdiv(12, $remaining));
            }

            foreach ($pattern as $span) {
                $spans[] = $span;
            }
            $row++;
        }

        return $spans;
    }
}
