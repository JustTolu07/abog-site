@extends('layouts.admin')

@php
    $editing = $category->exists;
    $submitted = old('name') !== null;
    $input = 'w-full rounded-lg border border-stone-300 bg-white px-4 py-3 text-base focus:border-[#8c7b6d] focus:outline-none focus:ring-2 focus:ring-[#8c7b6d]/30 sm:text-sm';
    $label = 'mb-1 block text-sm font-semibold';
@endphp

@section('title', $editing ? 'Edit category' : 'New category')
@section('heading', $editing ? 'Edit category' : 'New category')

@section('actions')
    <a href="{{ route('admin.categories.index') }}" class="text-sm font-semibold text-stone-600 hover:text-stone-900">&larr; All categories</a>
@endsection

@section('content')
    <form method="POST" enctype="multipart/form-data" novalidate class="max-w-2xl space-y-6"
        action="{{ $editing ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
        @csrf
        @if ($editing) @method('PUT') @endif

        <section class="space-y-5 rounded-2xl border border-stone-200 bg-white p-5 sm:p-6">
            <div>
                <label for="name" class="{{ $label }}">Name <span class="text-red-600">*</span></label>
                <input id="name" name="name" value="{{ old('name', $category->name) }}" required maxlength="120" class="{{ $input }}">
            </div>
            <div>
                <label for="description" class="{{ $label }}">Short description</label>
                <textarea id="description" name="description" rows="3" maxlength="1000" class="{{ $input }}">{{ old('description', $category->description) }}</textarea>
            </div>
            <div>
                <label for="display_order" class="{{ $label }}">Display order</label>
                <input id="display_order" name="display_order" type="number" min="0" inputmode="numeric" value="{{ old('display_order', $category->display_order ?? 0) }}" class="{{ $input }}">
            </div>
            @if ($editing)
                <div>
                    <label for="slug" class="{{ $label }}">Page address</label>
                    <input id="slug" name="slug" value="{{ old('slug', $category->slug) }}" maxlength="160" class="{{ $input }}">
                    <p class="mt-1 text-xs text-stone-500">Changing this breaks links that were already shared or indexed by Google.</p>
                </div>
            @endif
        </section>

        <section class="space-y-4 rounded-2xl border border-stone-200 bg-white p-5 sm:p-6">
            <h2 class="font-bold">Cover image</h2>
            @if ($category->cover_url)
                <div class="flex items-center gap-4">
                    <img src="{{ $category->cover_url }}" alt="" class="h-20 w-20 rounded-lg object-cover">
                    <label class="flex cursor-pointer items-center gap-2 text-sm text-red-700"><input type="checkbox" name="remove_cover" value="1"> Remove cover</label>
                </div>
            @endif
            <input id="cover" name="cover" type="file" accept="image/jpeg,image/png,image/webp" data-preview="#cover-preview"
                class="block w-full text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-stone-900 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-white hover:file:bg-[#8c7b6d]">
            <div id="cover-preview" class="flex flex-wrap gap-2"></div>
            <p class="text-xs text-stone-500">JPG, PNG or WebP, up to 5 MB.</p>
        </section>

        <section class="space-y-4 rounded-2xl border border-stone-200 bg-white p-5 sm:p-6">
            <label class="flex items-start gap-3">
                <input type="checkbox" name="active" value="1" class="mt-1 h-5 w-5 rounded" @checked($submitted ? old('active') : $category->active)>
                <span><span class="font-semibold">Visible on the website</span><span class="block text-sm text-stone-500">Untick to hide this category and everything in it.</span></span>
            </label>
            <label class="flex items-start gap-3">
                <input type="checkbox" name="featured" value="1" class="mt-1 h-5 w-5 rounded" @checked($submitted ? old('featured') : $category->featured)>
                <span><span class="font-semibold">Featured</span></span>
            </label>
        </section>

        <div class="flex gap-3">
            <button type="submit" class="flex-1 rounded-lg bg-stone-900 px-6 py-3 text-sm font-semibold text-white hover:bg-[#8c7b6d] sm:flex-none">{{ $editing ? 'Save changes' : 'Create category' }}</button>
            <a href="{{ route('admin.categories.index') }}" class="rounded-lg border border-stone-300 bg-white px-6 py-3 text-sm font-semibold">Cancel</a>
        </div>
    </form>
@endsection
