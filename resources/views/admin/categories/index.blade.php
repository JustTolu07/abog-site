@extends('layouts.admin')

@section('title', 'Categories')
@section('heading', 'Categories')
@section('subheading', 'Groups shown as filters on the Collections page. Hidden categories and their products disappear from the site.')

@section('actions')
    <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center rounded-lg bg-stone-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#8c7b6d]">+ Add category</a>
@endsection

@section('content')
    @if ($categories->isEmpty())
        <div class="rounded-2xl border border-dashed border-stone-300 bg-white p-10 text-center">
            <p class="font-bold">No categories yet</p>
            <p class="mt-1 text-sm text-stone-500">Create one (for example "Living Room") and then add products to it.</p>
        </div>
    @else
        <ul class="divide-y divide-stone-100 overflow-hidden rounded-2xl border border-stone-200 bg-white">
            @foreach ($categories as $category)
                <li class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:p-5">
                    <div class="flex min-w-0 flex-1 items-center gap-4">
                        @if ($category->cover_url)
                            <img src="{{ $category->cover_url }}" alt="" class="h-14 w-14 shrink-0 rounded-lg object-cover" loading="lazy">
                        @else
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-stone-100 text-[10px] text-stone-400">None</div>
                        @endif
                        <div class="min-w-0">
                            <p class="truncate font-bold">{{ $category->name }}
                                @unless ($category->active)<span class="ml-1 rounded-full bg-stone-200 px-2 py-0.5 text-xs font-semibold text-stone-700">Hidden</span>@endunless
                            </p>
                            <p class="text-sm text-stone-500">{{ $category->items_count }} {{ \Illuminate\Support\Str::plural('product', $category->items_count) }} &middot; /collections/{{ $category->slug }}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2 text-center text-sm font-semibold sm:flex">
                        <a href="{{ route('admin.categories.edit', $category) }}" class="rounded-lg bg-stone-900 px-4 py-2.5 text-white hover:bg-[#8c7b6d]">Edit</a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" data-confirm="Delete the category &quot;{{ $category->name }}&quot;?">@csrf @method('DELETE')
                            <button class="w-full rounded-lg border border-red-200 px-4 py-2.5 text-red-700 hover:bg-red-50">Delete</button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
