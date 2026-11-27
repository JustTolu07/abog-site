@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('subheading', 'What needs your attention today.')

@section('actions')
    <a href="{{ route('admin.products.create') }}" class="inline-flex items-center rounded-lg bg-stone-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#8c7b6d]">+ Add product</a>
@endsection

@section('content')
    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        <a href="{{ route('admin.quotes.index', ['status' => 'NEW']) }}" class="rounded-2xl border {{ $stats['new_quotes'] ? 'border-amber-300 bg-amber-50' : 'border-stone-200 bg-white' }} p-4 sm:p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">New quotes</p>
            <p class="mt-2 text-3xl font-extrabold">{{ $stats['new_quotes'] }}</p>
            <p class="mt-1 text-xs text-stone-500">awaiting a reply</p>
        </a>
        <a href="{{ route('admin.quotes.index') }}" class="rounded-2xl border border-stone-200 bg-white p-4 sm:p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">All quotes</p>
            <p class="mt-2 text-3xl font-extrabold">{{ $stats['total_quotes'] }}</p>
            <p class="mt-1 text-xs text-stone-500">{{ $stats['quotes_week'] }} in the last 7 days</p>
        </a>
        <a href="{{ route('admin.products.index') }}" class="rounded-2xl border border-stone-200 bg-white p-4 sm:p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Products</p>
            <p class="mt-2 text-3xl font-extrabold">{{ $stats['products'] }}</p>
            <p class="mt-1 text-xs text-stone-500">{{ $stats['published'] }} live, {{ $stats['products'] - $stats['published'] }} draft</p>
        </a>
        <a href="{{ route('admin.categories.index') }}" class="rounded-2xl border border-stone-200 bg-white p-4 sm:p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Categories</p>
            <p class="mt-2 text-3xl font-extrabold">{{ $stats['categories'] }}</p>
            <p class="mt-1 text-xs text-stone-500">{{ $needsAttention }} empty</p>
        </a>
    </div>

    <section class="mt-8 rounded-2xl border border-stone-200 bg-white" aria-labelledby="recent-quotes">
        <div class="flex items-center justify-between border-b border-stone-200 px-4 py-4 sm:px-6">
            <h2 id="recent-quotes" class="font-bold">Latest quote requests</h2>
            <a href="{{ route('admin.quotes.index') }}" class="text-sm font-semibold text-[#8c7b6d] hover:underline">View all</a>
        </div>
        <ul class="divide-y divide-stone-100">
            @forelse ($recentQuotes as $quote)
                <li>
                    <a href="{{ route('admin.quotes.show', $quote) }}" class="flex items-center gap-3 px-4 py-4 hover:bg-stone-50 sm:px-6">
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-semibold">{{ $quote->name }}</p>
                            <p class="truncate text-sm text-stone-500">{{ $quote->product->name ?? $quote->product_name ?? 'General enquiry' }} &middot; {{ $quote->created_at?->diffForHumans() }}</p>
                        </div>
                        <x-admin.status :status="$quote->status" />
                    </a>
                </li>
            @empty
                <li class="px-6 py-10 text-center text-sm text-stone-500">No quote requests yet. They will appear here the moment a visitor submits the form.</li>
            @endforelse
        </ul>
    </section>
@endsection
