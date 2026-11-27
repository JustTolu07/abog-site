<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Support\Db;
use App\Support\ImageStorage;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('q', ''));
        $status = $request->input('status');
        $categoryId = $request->integer('category');

        $products = Product::with(['category', 'images'])
            ->when($search !== '', function ($q) use ($search) {
                $like = '%' . Db::escapeLike($search) . '%';
                $q->where(fn ($w) => $w->where('name', Db::like(), $like)->orWhere('slug', Db::like(), $like));
            })
            ->when($status === 'published', fn ($q) => $q->where('published', true))
            ->when($status === 'draft', fn ($q) => $q->where('published', false))
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->orderBy('display_order')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('display_order')->orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories', 'search', 'status', 'categoryId'));
    }

    public function create()
    {
        return view('admin.products.form', [
            'product' => new Product(['published' => true, 'display_order' => 0]),
            'categories' => Category::orderBy('display_order')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $product = DB::transaction(function () use ($request, $validated) {
            $product = Product::create($this->fields($request, $validated) + [
                'slug' => Product::makeUniqueSlug($validated['slug'] ?? $validated['name']),
            ]);
            $this->syncImages($request, $product);

            return $product;
        });

        return redirect()->route('admin.products.edit', $product)->with('success', 'Product created. It is ' . ($product->published ? 'live on the site.' : 'saved as a draft.'));
    }

    public function edit(Product $product)
    {
        $product->load('images');

        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::orderBy('display_order')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate($this->rules($product));

        DB::transaction(function () use ($request, $validated, $product) {
            $slug = ! empty($validated['slug'])
                ? Product::makeUniqueSlug($validated['slug'], $product->id)
                : $product->slug; // keep URLs stable unless an admin changes the slug on purpose

            $product->update($this->fields($request, $validated) + ['slug' => $slug]);
            $this->syncImages($request, $product);
        });

        return redirect()->route('admin.products.edit', $product)->with('success', 'Product saved.');
    }

    public function toggle(Product $product)
    {
        $product->update(['published' => ! $product->published]);

        return back()->with('success', '"' . $product->name . '" is now ' . ($product->published ? 'published.' : 'a draft (hidden from the site).'));
    }

    public function destroy(Product $product)
    {
        DB::transaction(function () use ($product) {
            foreach ($product->images as $image) {
                ImageStorage::delete($image->path);
                $image->delete();
            }
            $product->delete();
        });

        return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
    }

    private function rules(?Product $product = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'alpha_dash:ascii', 'max:255', Rule::unique('products', 'slug')->ignore($product?->id)],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'description' => ['required', 'string', 'max:5000'],
            'materials' => ['nullable', 'string', 'max:255'],
            'finish' => ['nullable', 'string', 'max:255'],
            'dimensions' => ['nullable', 'string', 'max:255'],
            'colour' => ['nullable', 'string', 'max:255'],
            'usage' => ['nullable', 'string', 'max:255'],
            'customisation' => ['nullable', 'string', 'max:1000'],
            'lead_time' => ['nullable', 'string', 'max:100'],
            'display_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'images' => ['nullable', 'array', 'max:8'],
            // No SVG/GIF: SVG can carry scripts and these files are served from our own origin.
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:max_width=6000,max_height=6000'],
            'remove_images' => ['nullable', 'array'],
            'remove_images.*' => ['integer'],
            'cover_image_id' => ['nullable', 'integer'],
        ];
    }

    private function fields(Request $request, array $validated): array
    {
        return Arr::only($validated, [
            'name', 'category_id', 'description', 'materials', 'finish', 'dimensions', 'colour',
            'usage', 'customisation', 'lead_time',
        ]) + [
            'display_order' => (int) ($validated['display_order'] ?? 0),
            'published' => $request->boolean('published'),
            'featured' => $request->boolean('featured'),
        ];
    }

    /** Apply removals, uploads and the cover choice; keeps sort_order = 1..n with the cover first. */
    private function syncImages(Request $request, Product $product): void
    {
        $remove = array_map('intval', (array) $request->input('remove_images', []));
        if ($remove) {
            $product->images()->whereIn('id', $remove)->get()->each(function ($image) {
                ImageStorage::delete($image->path);
                $image->delete();
            });
        }

        // Aggregate on the model, not the ordered relation (PostgreSQL rejects ORDER BY inside max()).
        $next = (int) \App\Models\ProductImage::where('product_id', $product->id)->max('sort_order');
        foreach ((array) $request->file('images', []) as $file) {
            $product->images()->create([
                'path' => ImageStorage::store($file, 'products'),
                'sort_order' => ++$next,
                'is_cover' => false,
            ]);
        }

        $images = $product->images()->get();
        if ($images->isEmpty()) {
            return;
        }

        $cover = $images->firstWhere('id', $request->integer('cover_image_id'))
            ?? $images->firstWhere('is_cover', true)
            ?? $images->first();

        $ordered = $images->reject(fn ($i) => $i->id === $cover->id)->prepend($cover)->values();
        foreach ($ordered as $index => $image) {
            $image->update(['sort_order' => $index + 1, 'is_cover' => $image->id === $cover->id]);
        }
    }
}
