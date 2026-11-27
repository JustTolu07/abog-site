@extends('layouts.app')

@php
    $images = $product->images;
    $cover = $images->first();
    $coverUrl = $cover && $cover->path ? asset($cover->path) : asset('assets/og-default.jpg');
    $specs = array_filter([
        'Materials' => $product->materials,
        'Finish' => $product->finish,
        'Dimensions' => $product->dimensions,
        'Colour' => $product->colour,
        'Best for' => $product->usage,
        'Customisation' => $product->customisation,
        'Lead time' => $product->lead_time,
    ]);
    $waText = rawurlencode('Hello ABog, I would like a quote for the ' . $product->name . '.');
@endphp

@section('title', $product->name . ' | ' . $category->name . ' — ABog')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($product->description), 155))
@section('og_image', $coverUrl)
@section('og_type', 'product')

@section('content')
    @push('head')
        <script type="application/ld+json">{!! json_encode(array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $product->name,
            'description' => strip_tags($product->description),
            'image' => $images->map(fn ($i) => asset($i->path))->values()->all() ?: [$coverUrl],
            'category' => $category->name,
            'material' => $product->materials,
            'color' => $product->colour,
            'brand' => ['@type' => 'Brand', 'name' => 'ABog'],
            'url' => url()->current(),
        ]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endpush

    <x-navbar />

    <div class="bg-[#f5f3ef] text-stone-900" data-header-theme="light">
        <section class="px-6 pb-20 pt-32 md:px-16 md:pt-40 lg:px-24">
            <div class="mx-auto max-w-7xl">
                <nav aria-label="Breadcrumb" class="mb-8 text-xs uppercase tracking-widest text-stone-500">
                    <a href="{{ route('collections') }}" class="hover:text-[#8c7b6d]">Collections</a>
                    <span aria-hidden="true" class="mx-2">/</span>
                    <a href="{{ route('collections.category', $category->slug) }}" class="hover:text-[#8c7b6d]">{{ $category->name }}</a>
                    <span aria-hidden="true" class="mx-2">/</span>
                    <span class="text-stone-900" aria-current="page">{{ $product->name }}</span>
                </nav>

                <div class="grid gap-10 lg:grid-cols-12 lg:gap-16">
                    <!-- Gallery -->
                    <div class="space-y-4 lg:col-span-7">
                        @forelse($images as $img)
                            <figure class="overflow-hidden rounded-2xl bg-stone-200 {{ $loop->first ? 'aspect-[4/3]' : 'aspect-[16/10]' }}">
                                <img src="{{ asset($img->path) }}" alt="{{ $product->name }}{{ $loop->first ? '' : ' — view ' . $loop->iteration }}"
                                    @if($loop->first) fetchpriority="high" @else loading="lazy" @endif decoding="async"
                                    class="h-full w-full object-cover">
                            </figure>
                        @empty
                            <div class="flex aspect-[4/3] items-center justify-center rounded-2xl bg-stone-200 text-sm text-stone-500">Image coming soon</div>
                        @endforelse
                    </div>

                    <!-- Details + conversion panel (sticks while the gallery scrolls on desktop) -->
                    <div class="lg:col-span-5">
                        <div class="lg:sticky lg:top-28">
                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#8c7b6d]">{{ $category->name }}</p>
                            <h1 class="mt-3 font-display text-4xl font-black leading-tight tracking-tight md:text-5xl">{{ $product->name }}</h1>
                            <p class="mt-6 text-lg leading-relaxed text-stone-600">{{ $product->description }}</p>

                            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                                <button type="button" data-product-title="{{ $product->name }}" data-product-category="{{ $category->name }}" data-product-img="{{ $coverUrl }}"
                                    class="open-quote-modal inline-flex flex-1 items-center justify-center rounded-full bg-[#8c7b6d] px-7 py-4 text-sm font-semibold uppercase tracking-wider text-white shadow-md transition-colors hover:bg-[#7a6a5c]">
                                    Request a quote
                                </button>
                                <a href="https://wa.me/{{ config('site.whatsapp') }}?text={{ $waText }}" target="_blank" rel="noopener"
                                    class="inline-flex items-center justify-center rounded-full border border-stone-300 px-7 py-4 text-sm font-semibold uppercase tracking-wider text-stone-900 transition-colors hover:border-stone-900">
                                    WhatsApp us
                                </a>
                            </div>
                            <ul class="mt-5 space-y-1 text-sm text-stone-500">
                                <li>&check; Free, no-obligation quote within 24 hours</li>
                                <li>&check; Made to order{!! $product->lead_time ? ' &middot; ' . e($product->lead_time) : '' !!}</li>
                                <li>&check; Custom sizes and finishes available</li>
                            </ul>

                            @if(count($specs))
                                <dl class="mt-10 divide-y divide-stone-200 border-y border-stone-200 text-sm">
                                    @foreach($specs as $label => $value)
                                        <div class="grid grid-cols-3 gap-4 py-3">
                                            <dt class="font-semibold uppercase tracking-wider text-stone-500">{{ $label }}</dt>
                                            <dd class="col-span-2 text-stone-800">{{ $value }}</dd>
                                        </div>
                                    @endforeach
                                </dl>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @if($related->count())
            <section class="px-6 pb-24 md:px-16 lg:px-24" aria-labelledby="related-title">
                <div class="mx-auto max-w-7xl border-t border-stone-300 pt-12">
                    <h2 id="related-title" class="font-display text-2xl font-bold md:text-3xl">More from {{ $category->name }}</h2>
                    <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-3">
                        @foreach($related as $item)
                            @php $ri = $item->images->first(); @endphp
                            <a href="{{ route('collections.product', [$category->slug, $item->slug]) }}" class="group block overflow-hidden rounded-2xl border border-stone-200 bg-white transition-shadow hover:shadow-xl">
                                <div class="aspect-[4/3] overflow-hidden bg-stone-200">
                                    @if($ri && $ri->path)
                                        <img src="{{ asset($ri->path) }}" alt="{{ $item->name }}" loading="lazy" decoding="async" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                                    @endif
                                </div>
                                <p class="p-4 font-display font-semibold">{{ $item->name }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    </div>

    <x-footer />
@endsection
