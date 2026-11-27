@extends('layouts.admin')

@section('title', 'Products')
@section('heading', 'Products')
@section('subheading', 'Everything visitors can browse and request a quote for.')

@section('actions')
    <a href="{{ route('admin.products.create') }}" class="inline-flex items-center rounded-lg bg-stone-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#8c7b6d]">+ Add product</a>
@endsection

@section('content')
    <form method="GET" action="{{ route('admin.products.index') }}" class="mb-5 grid grid-cols-1 gap-3 sm:grid-cols-4">
        <input type="search" name="q" value="{{ $search }}" placeholder="Search name or URL…" aria-label="Search products"
            class="rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-base sm:col-span-2 sm:text-sm">
        <select name="category" aria-label="Filter by category" class="rounded-lg border border-stone-300 bg-white px-3 py-2.5 text-base sm:text-sm">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected($categoryId === $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <select name="status" aria-label="Filter by status" class="min-w-0 flex-1 rounded-lg border border-stone-300 bg-white px-3 py-2.5 text-base sm:text-sm">
                <option value="">Any status</option>
                <option value="published" @selected($status === 'published')>Live</option>
                <option value="draft" @selected($status === 'draft')>Draft</option>
            </select>
            <button type="submit" class="rounded-lg bg-stone-900 px-4 py-2.5 text-sm font-semibold text-white">Filter</button>
        </div>
    </form>

    @if ($products->isEmpty())
        <div class="rounded-2xl border border-dashed border-stone-300 bg-white p-10 text-center">
            <p class="font-bold">No products found</p>
            <p class="mt-1 text-sm text-stone-500">{{ $categories->isEmpty() ? 'Create a category first, then add your first product.' : 'Try a different filter, or add a new product.' }}</p>
            <a href="{{ $categories->isEmpty() ? route('admin.categories.create') : route('admin.products.create') }}" class="mt-4 inline-flex rounded-lg bg-stone-900 px-4 py-2.5 text-sm font-semibold text-white">{{ $categories->isEmpty() ? 'Create a category' : 'Add a product' }}</a>
        </div>
    @else
        {{-- Mobile: cards --}}
        <ul class="space-y-3 md:hidden">
            @foreach ($products as $product)
                <li class="rounded-2xl border border-stone-200 bg-white p-4">
                    <div class="flex gap-3">
                        @if ($product->cover_url)
                            <img src="{{ $product->cover_url }}" alt="" class="h-16 w-16 shrink-0 rounded-lg object-cover" loading="lazy">
                        @else
                            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-lg bg-stone-100 text-xs text-stone-400">No photo</div>
                        @endif
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-bold">{{ $product->name }}</p>
                            <p class="truncate text-sm text-stone-500">{{ $product->category->name ?? 'No category' }}</p>
                            <span class="mt-1 inline-flex rounded-full px-2 py-0.5 text-xs font-semibold {{ $product->published ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-700' }}">{{ $product->published ? 'Live' : 'Draft' }}</span>
                        </div>
                    </div>
                    <div class="mt-3 grid grid-cols-3 gap-2 text-center text-sm font-semibold">
                        <a href="{{ route('admin.products.edit', $product) }}" class="rounded-lg bg-stone-900 py-2.5 text-white">Edit</a>
                        <form method="POST" action="{{ route('admin.products.toggle', $product) }}">@csrf @method('PATCH')
                            <button class="w-full rounded-lg border border-stone-300 py-2.5">{{ $product->published ? 'Unpublish' : 'Publish' }}</button>
                        </form>
                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" data-confirm="Delete &quot;{{ $product->name }}&quot; and its photos? This cannot be undone.">@csrf @method('DELETE')
                            <button class="w-full rounded-lg border border-red-200 py-2.5 text-red-700">Delete</button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>

        {{-- Desktop: table --}}
        <div class="hidden overflow-hidden rounded-2xl border border-stone-200 bg-white md:block">
            <table class="w-full text-left text-sm">
                <thead class="bg-stone-50 text-xs uppercase tracking-wider text-stone-500">
                    <tr>
                        <th scope="col" class="px-5 py-3">Product</th>
                        <th scope="col" class="px-5 py-3">Category</th>
                        <th scope="col" class="px-5 py-3">Status</th>
                        <th scope="col" class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach ($products as $product)
                        <tr class="hover:bg-stone-50">
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    @if ($product->cover_url)
                                        <img src="{{ $product->cover_url }}" alt="" class="h-12 w-12 rounded-lg object-cover" loading="lazy">
                                    @else
                                        <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-stone-100 text-[10px] text-stone-400">None</div>
                                    @endif
                                    <div>
                                        <a href="{{ route('admin.products.edit', $product) }}" class="font-semibold hover:text-[#8c7b6d]">{{ $product->name }}</a>
                                        <p class="text-xs text-stone-500">/{{ $product->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3 text-stone-600">{{ $product->category->name ?? '—' }}</td>
                            <td class="px-5 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $product->published ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-700' }}">{{ $product->published ? 'Live' : 'Draft' }}</span>
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    @if ($product->published && $product->category)
                                        <a href="{{ route('collections.product', [$product->category->slug, $product->slug]) }}" target="_blank" rel="noopener" class="rounded-lg px-3 py-1.5 text-stone-600 hover:bg-stone-100">View</a>
                                    @endif
                                    <form method="POST" action="{{ route('admin.products.toggle', $product) }}">@csrf @method('PATCH')
                                        <button class="rounded-lg px-3 py-1.5 text-stone-600 hover:bg-stone-100">{{ $product->published ? 'Unpublish' : 'Publish' }}</button>
                                    </form>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="rounded-lg bg-stone-900 px-3 py-1.5 font-semibold text-white hover:bg-[#8c7b6d]">Edit</a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" data-confirm="Delete &quot;{{ $product->name }}&quot; and its photos? This cannot be undone.">@csrf @method('DELETE')
                                        <button class="rounded-lg px-3 py-1.5 text-red-700 hover:bg-red-50">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $products->links('vendor.pagination.admin') }}
    @endif
@endsection
