@extends('layouts.admin')

@php
    $editing = $product->exists;
    $submitted = old('name') !== null; // true after a failed validation, so unchecked boxes stay unchecked
    $input = 'w-full rounded-lg border border-stone-300 bg-white px-4 py-3 text-base focus:border-[#8c7b6d] focus:outline-none focus:ring-2 focus:ring-[#8c7b6d]/30 sm:text-sm';
    $label = 'mb-1 block text-sm font-semibold';
@endphp

@section('title', $editing ? 'Edit product' : 'New product')
@section('heading', $editing ? 'Edit product' : 'New product')
@section('subheading', $editing ? $product->name : 'Add a piece to the collection.')

@section('actions')
    <a href="{{ route('admin.products.index') }}" class="text-sm font-semibold text-stone-600 hover:text-stone-900">&larr; All products</a>
@endsection

@section('content')
    @if ($categories->isEmpty())
        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-6 text-sm text-amber-900">
            You need at least one category before adding products.
            <a href="{{ route('admin.categories.create') }}" class="font-semibold underline">Create a category</a>.
        </div>
    @else
    <form method="POST" enctype="multipart/form-data" novalidate
        action="{{ $editing ? route('admin.products.update', $product) : route('admin.products.store') }}" class="space-y-6">
        @csrf
        @if ($editing) @method('PUT') @endif

        <section class="space-y-5 rounded-2xl border border-stone-200 bg-white p-5 sm:p-6">
            <h2 class="font-bold">Basics</h2>
            <div>
                <label for="name" class="{{ $label }}">Product name <span class="text-red-600">*</span></label>
                <input id="name" name="name" value="{{ old('name', $product->name) }}" required maxlength="255" class="{{ $input }}">
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="category_id" class="{{ $label }}">Category <span class="text-red-600">*</span></label>
                    <select id="category_id" name="category_id" required class="{{ $input }}">
                        <option value="">Choose…</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((int) old('category_id', $product->category_id) === $category->id)>{{ $category->name }}{{ $category->active ? '' : ' (hidden)' }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="display_order" class="{{ $label }}">Display order</label>
                    <input id="display_order" name="display_order" type="number" min="0" inputmode="numeric" value="{{ old('display_order', $product->display_order ?? 0) }}" class="{{ $input }}">
                    <p class="mt-1 text-xs text-stone-500">Lower numbers appear first.</p>
                </div>
            </div>
            <div>
                <label for="description" class="{{ $label }}">Description <span class="text-red-600">*</span></label>
                <textarea id="description" name="description" rows="5" required maxlength="5000" class="{{ $input }}">{{ old('description', $product->description) }}</textarea>
            </div>
        </section>

        <section class="space-y-5 rounded-2xl border border-stone-200 bg-white p-5 sm:p-6">
            <h2 class="font-bold">Specifications <span class="text-sm font-normal text-stone-500">(shown on the product page)</span></h2>
            <div class="grid gap-5 sm:grid-cols-2">
                @foreach (['materials' => 'Materials', 'finish' => 'Finish', 'dimensions' => 'Dimensions', 'colour' => 'Colour', 'usage' => 'Best for', 'lead_time' => 'Lead time'] as $field => $text)
                    <div>
                        <label for="{{ $field }}" class="{{ $label }}">{{ $text }}</label>
                        <input id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $product->$field) }}" maxlength="255" class="{{ $input }}">
                    </div>
                @endforeach
            </div>
            <div>
                <label for="customisation" class="{{ $label }}">Customisation options</label>
                <textarea id="customisation" name="customisation" rows="2" maxlength="1000" class="{{ $input }}">{{ old('customisation', $product->customisation) }}</textarea>
            </div>
        </section>

        <section class="space-y-5 rounded-2xl border border-stone-200 bg-white p-5 sm:p-6">
            <h2 class="font-bold">Photos</h2>

            @if ($editing && $product->images->isNotEmpty())
                <ul class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                    @foreach ($product->images as $image)
                        <li class="rounded-xl border border-stone-200 p-2">
                            <img src="{{ $image->url }}" alt="" class="aspect-square w-full rounded-lg object-cover" loading="lazy">
                            <label class="mt-2 flex cursor-pointer items-center gap-2 text-xs font-medium">
                                <input type="radio" name="cover_image_id" value="{{ $image->id }}" @checked((int) old('cover_image_id', $product->images->firstWhere('is_cover', true)?->id ?? $product->images->first()->id) === $image->id)> Cover photo
                            </label>
                            <label class="mt-1 flex cursor-pointer items-center gap-2 text-xs text-red-700">
                                <input type="checkbox" name="remove_images[]" value="{{ $image->id }}"> Remove
                            </label>
                        </li>
                    @endforeach
                </ul>
            @endif

            <div>
                <label for="images" class="{{ $label }}">{{ $editing ? 'Add more photos' : 'Upload photos' }}</label>
                <input id="images" name="images[]" type="file" multiple accept="image/jpeg,image/png,image/webp" data-preview="#image-previews"
                    class="block w-full text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-stone-900 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-white hover:file:bg-[#8c7b6d]">
                <p class="mt-1 text-xs text-stone-500">JPG, PNG or WebP, up to 5 MB each (max 8). The first photo is the cover unless you pick another.</p>
                <div id="image-previews" class="mt-3 flex flex-wrap gap-2"></div>
            </div>
        </section>

        <section class="space-y-4 rounded-2xl border border-stone-200 bg-white p-5 sm:p-6">
            <h2 class="font-bold">Visibility</h2>
            <label class="flex items-start gap-3">
                <input type="checkbox" name="published" value="1" class="mt-1 h-5 w-5 rounded" @checked($submitted ? old('published') : $product->published)>
                <span><span class="font-semibold">Published</span><span class="block text-sm text-stone-500">Visible on the website. Untick to keep it as a draft.</span></span>
            </label>
            <label class="flex items-start gap-3">
                <input type="checkbox" name="featured" value="1" class="mt-1 h-5 w-5 rounded" @checked($submitted ? old('featured') : $product->featured)>
                <span><span class="font-semibold">Featured</span><span class="block text-sm text-stone-500">Mark as a highlight piece.</span></span>
            </label>
            @if ($editing)
                <div>
                    <label for="slug" class="{{ $label }}">Page address</label>
                    <input id="slug" name="slug" value="{{ old('slug', $product->slug) }}" maxlength="255" class="{{ $input }}">
                    <p class="mt-1 text-xs text-stone-500">Changing this breaks links that were already shared or indexed by Google.</p>
                </div>
            @endif
        </section>

        <div class="sticky bottom-0 -mx-4 flex gap-3 border-t border-stone-200 bg-stone-100/95 px-4 py-4 backdrop-blur sm:mx-0 sm:rounded-2xl sm:border">
            <button type="submit" class="flex-1 rounded-lg bg-stone-900 px-6 py-3 text-sm font-semibold text-white hover:bg-[#8c7b6d] sm:flex-none">{{ $editing ? 'Save changes' : 'Create product' }}</button>
            <a href="{{ route('admin.products.index') }}" class="rounded-lg border border-stone-300 bg-white px-6 py-3 text-sm font-semibold">Cancel</a>
        </div>
    </form>
    @endif
@endsection
