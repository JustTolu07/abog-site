<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class SitemapController extends Controller
{
    public function sitemap()
    {
        $urls = [
            [route('home'), '1.0'],
            [route('collections'), '0.9'],
            [route('projects'), '0.8'],
            [route('process'), '0.7'],
            [route('about'), '0.7'],
        ];

        foreach (Category::where('active', true)->get() as $category) {
            $urls[] = [route('collections.category', $category->slug), '0.8'];
        }

        $products = Product::where('published', true)->with('category')->get();
        foreach ($products as $product) {
            if ($product->category && $product->category->active) {
                $urls[] = [route('collections.product', [$product->category->slug, $product->slug]), '0.7'];
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as [$loc, $priority]) {
            $xml .= '  <url><loc>' . e($loc) . '</loc><priority>' . $priority . "</priority></url>\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots()
    {
        $txt = "User-agent: *\nDisallow: /admin\n\nSitemap: " . url('/sitemap.xml') . "\n";

        return response($txt, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
