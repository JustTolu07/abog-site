@props(['status'])
@php
    $classes = match ($status) {
        'NEW' => 'bg-amber-100 text-amber-800 ring-amber-200',
        'CONTACTED' => 'bg-sky-100 text-sky-800 ring-sky-200',
        'QUOTED' => 'bg-indigo-100 text-indigo-800 ring-indigo-200',
        'WON' => 'bg-emerald-100 text-emerald-800 ring-emerald-200',
        'LOST' => 'bg-stone-200 text-stone-700 ring-stone-300',
        default => 'bg-stone-100 text-stone-700 ring-stone-200',
    };
@endphp
<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $classes }}">{{ \App\Models\QuoteRequest::STATUSES[$status] ?? ucfirst(strtolower($status)) }}</span>
