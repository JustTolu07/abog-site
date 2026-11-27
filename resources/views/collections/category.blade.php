@extends('layouts.app')

@section('title', $category->name . ' — Bespoke Furniture | ABog')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($category->description ?: ('Explore ABog ' . $category->name . ' furniture, made to order in Nigeria.')), 155))

@section('content')
    <x-navbar />

    <div class="bg-[#f5f3ef] text-stone-900" data-header-theme="light">
        <section class="px-6 pb-12 pt-32 md:px-16 md:pt-40 lg:px-24">
            <div class="mx-auto max-w-7xl">
                <nav aria-label="Breadcrumb" class="mb-6 text-xs uppercase tracking-widest text-stone-500">
                    <a href="{{ route('collections') }}" class="hover:text-[#8c7b6d]">Collections</a>
                    <span aria-hidden="true" class="mx-2">/</span>
                    <span class="text-stone-900" aria-current="page">{{ $category->name }}</span>
                </nav>
                <h1 class="font-display text-5xl font-black tracking-tight md:text-6xl">{{ $category->name }}</h1>
                @if($category->description)
                    <p class="mt-6 max-w-2xl text-lg text-stone-600">{{ $category->description }}</p>
                @endif
            </div>
        </section>

        <section class="px-6 pb-24 md:px-16 lg:px-24">
            <div class="mx-auto max-w-7xl">
                @forelse($products as $product)
                    @if($loop->first)<div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">@endif
                        @php $img = $product->images->first(); @endphp
                        <article class="group overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm transition-shadow hover:shadow-xl">
                            <a href="{{ route('collections.product', [$category->slug, $product->slug]) }}" class="block">
                                <div class="aspect-[4/3] overflow-hidden bg-stone-200">
                                    @if($img && $img->path)
                                        <img src="{{ asset($img->path) }}" alt="{{ $product->name }}" loading="lazy" decoding="async"
                                            class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                                    @else
                                        <div class="flex h-full w-full items-center justify-center text-sm text-stone-400">Image coming soon</div>
                                    @endif
                                </div>
                                <div class="p-5">
                                    <h2 class="font-display text-lg font-semibold text-stone-900">{{ $product->name }}</h2>
                                    <p class="mt-2 text-sm text-stone-600">{{ \Illuminate\Support\Str::limit($product->description, 120) }}</p>
                                    @if($product->lead_time)
                                        <p class="mt-3 text-xs uppercase tracking-wider text-stone-500">Lead time: {{ $product->lead_time }}</p>
                                    @endif
                                    <span class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-[#8c7b6d]">View details <span aria-hidden="true">&rarr;</span></span>
                                </div>
                            </a>
                        </article>
                    @if($loop->last)</div>@endif
                @empty
                    <div class="rounded-2xl border border-dashed border-stone-300 p-10 text-center">
                        <p class="font-display text-xl font-bold">New pieces are on the way.</p>
                        <p class="mt-2 text-stone-600">Tell us what you need and we will make it for you.</p>
                        <button type="button" data-product-title="General enquiry" data-product-category="{{ $category->name }}"
                            class="open-quote-modal mt-6 inline-flex rounded-full bg-[#8c7b6d] px-7 py-3 text-sm font-semibold text-white hover:bg-[#7a6a5c]">Request a custom quote</button>
                    </div>
                @endforelse
            </div>
        </section>
    </div>

    <x-footer />
@endsection
