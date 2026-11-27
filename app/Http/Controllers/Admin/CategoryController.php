<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\ImageStorage;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('items')->orderBy('display_order')->orderBy('name')->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.form', ['category' => new Category(['active' => true, 'display_order' => 0])]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $category = new Category($this->fields($request, $validated));
        $category->slug = Category::makeUniqueSlug($validated['slug'] ?? $validated['name']);
        if ($request->hasFile('cover')) {
            $category->cover_image = ImageStorage::store($request->file('cover'), 'categories');
        }
        $category->save();

        return redirect()->route('admin.categories.index')->with('success', 'Category created.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.form', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate($this->rules($category));

        $category->fill($this->fields($request, $validated));
        if (! empty($validated['slug'])) {
            $category->slug = Category::makeUniqueSlug($validated['slug'], $category->id);
        }

        if ($request->boolean('remove_cover') && ! $request->hasFile('cover')) {
            ImageStorage::delete($category->cover_image);
            $category->cover_image = null;
        }
        if ($request->hasFile('cover')) {
            ImageStorage::delete($category->cover_image);
            $category->cover_image = ImageStorage::store($request->file('cover'), 'categories');
        }
        $category->save();

        return redirect()->route('admin.categories.index')->with('success', 'Category saved.');
    }

    public function destroy(Category $category)
    {
        $count = $category->items()->count();
        if ($count > 0) {
            return back()->with('error', "\"{$category->name}\" still has {$count} product(s). Move or delete them first, or just switch the category to Hidden.");
        }

        ImageStorage::delete($category->cover_image);
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Category deleted.');
    }

    private function rules(?Category $category = null): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'alpha_dash:ascii', 'max:160', Rule::unique('categories', 'slug')->ignore($category?->id)],
            'description' => ['nullable', 'string', 'max:1000'],
            'display_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:max_width=6000,max_height=6000'],
        ];
    }

    private function fields(Request $request, array $validated): array
    {
        return [
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'display_order' => (int) ($validated['display_order'] ?? 0),
            'featured' => $request->boolean('featured'),
            'active' => $request->boolean('active'),
        ];
    }
}
