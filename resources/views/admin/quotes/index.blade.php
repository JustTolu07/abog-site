@extends('layouts.admin')

@section('title', 'Quote requests')
@section('heading', 'Quote requests')
@section('subheading', 'Enquiries from the website. Reply fast: first responders win the job.')

@section('actions')
    <a href="{{ route('admin.quotes.export', array_filter(['status' => $status, 'q' => $search])) }}" class="inline-flex items-center rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm font-semibold hover:bg-stone-50">Export CSV</a>
@endsection

@section('content')
    @php $all = $counts->sum(); @endphp
    <nav class="-mx-4 mb-4 flex gap-2 overflow-x-auto px-4 pb-1 sm:mx-0 sm:px-0" aria-label="Filter by status">
        <a href="{{ route('admin.quotes.index', array_filter(['q' => $search])) }}" class="shrink-0 rounded-full border px-4 py-2 text-sm font-semibold {{ ! $status ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-white text-stone-700' }}">All ({{ $all }})</a>
        @foreach (\App\Models\QuoteRequest::STATUSES as $key => $text)
            <a href="{{ route('admin.quotes.index', array_filter(['status' => $key, 'q' => $search])) }}" class="shrink-0 rounded-full border px-4 py-2 text-sm font-semibold {{ $status === $key ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-white text-stone-700' }}">{{ $text }} ({{ $counts[$key] ?? 0 }})</a>
        @endforeach
    </nav>

    <form method="GET" action="{{ route('admin.quotes.index') }}" class="mb-5 flex gap-2">
        @if ($status)<input type="hidden" name="status" value="{{ $status }}">@endif
        <input type="search" name="q" value="{{ $search }}" placeholder="Search name, phone, email or product…" aria-label="Search quote requests"
            class="min-w-0 flex-1 rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-base sm:text-sm">
        <button class="rounded-lg bg-stone-900 px-5 py-2.5 text-sm font-semibold text-white">Search</button>
    </form>

    @if ($quotes->isEmpty())
        <div class="rounded-2xl border border-dashed border-stone-300 bg-white p-10 text-center">
            <p class="font-bold">{{ $status || $search ? 'No requests match your filters' : 'No quote requests yet' }}</p>
            <p class="mt-1 text-sm text-stone-500">New enquiries from the quote form appear here instantly.</p>
        </div>
    @else
        {{-- Mobile: cards --}}
        <ul class="space-y-3 md:hidden">
            @foreach ($quotes as $quote)
                <li class="rounded-2xl border {{ $quote->status === 'NEW' ? 'border-amber-300' : 'border-stone-200' }} bg-white p-4">
                    <a href="{{ route('admin.quotes.show', $quote) }}" class="block">
                        <div class="flex items-start justify-between gap-3">
                            <p class="font-bold">{{ $quote->name }}</p>
                            <x-admin.status :status="$quote->status" />
                        </div>
                        <p class="mt-1 text-sm text-stone-600">{{ $quote->product->name ?? $quote->product_name ?? 'General enquiry' }}</p>
                        <p class="mt-1 text-xs text-stone-500">{{ $quote->created_at?->format('j M Y, H:i') }}</p>
                    </a>
                    <div class="mt-3 grid grid-cols-3 gap-2 text-center text-sm font-semibold">
                        @if ($quote->phone)<a href="tel:{{ $quote->phone }}" class="rounded-lg bg-stone-900 py-2.5 text-white">Call</a>@endif
                        @if ($quote->whatsapp_number)<a href="https://wa.me/{{ $quote->whatsapp_number }}" target="_blank" rel="noopener" class="rounded-lg bg-[#25D366] py-2.5 text-white">WhatsApp</a>@endif
                        @if ($quote->email)<a href="mailto:{{ $quote->email }}" class="rounded-lg border border-stone-300 py-2.5">Email</a>@endif
                    </div>
                </li>
            @endforeach
        </ul>

        {{-- Desktop: table --}}
        <div class="hidden overflow-hidden rounded-2xl border border-stone-200 bg-white md:block">
            <table class="w-full text-left text-sm">
                <thead class="bg-stone-50 text-xs uppercase tracking-wider text-stone-500">
                    <tr>
                        <th scope="col" class="px-5 py-3">Received</th>
                        <th scope="col" class="px-5 py-3">Customer</th>
                        <th scope="col" class="px-5 py-3">Interested in</th>
                        <th scope="col" class="px-5 py-3">Status</th>
                        <th scope="col" class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach ($quotes as $quote)
                        <tr class="{{ $quote->status === 'NEW' ? 'bg-amber-50/50' : '' }} hover:bg-stone-50">
                            <td class="whitespace-nowrap px-5 py-3 text-stone-500">{{ $quote->created_at?->format('j M Y') }}<br><span class="text-xs">{{ $quote->created_at?->format('H:i') }}</span></td>
                            <td class="px-5 py-3">
                                <a href="{{ route('admin.quotes.show', $quote) }}" class="font-semibold hover:text-[#8c7b6d]">{{ $quote->name }}</a>
                                <p class="text-xs text-stone-500">{{ $quote->phone }}{{ $quote->phone && $quote->email ? ' · ' : '' }}{{ $quote->email }}</p>
                            </td>
                            <td class="px-5 py-3">
                                {{ $quote->product->name ?? $quote->product_name ?? 'General enquiry' }}
                                @if ($quote->project_type)<p class="text-xs text-stone-500">{{ $quote->project_type }}</p>@endif
                            </td>
                            <td class="px-5 py-3"><x-admin.status :status="$quote->status" /></td>
                            <td class="px-5 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.quotes.show', $quote) }}" class="rounded-lg bg-stone-900 px-3 py-1.5 font-semibold text-white hover:bg-[#8c7b6d]">Open</a>
                                    <form method="POST" action="{{ route('admin.quotes.destroy', $quote) }}" data-confirm="Delete this quote request from {{ $quote->name }}?">@csrf @method('DELETE')
                                        <button class="rounded-lg px-3 py-1.5 text-red-700 hover:bg-red-50">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $quotes->links('vendor.pagination.admin') }}
    @endif
@endsection
