@extends('layouts.admin')

@section('title', 'Quote from ' . $quote->name)
@section('heading', $quote->name)
@section('subheading', 'Received ' . $quote->created_at?->format('j F Y, H:i') . ' (' . $quote->created_at?->diffForHumans() . ')')

@section('actions')
    <a href="{{ route('admin.quotes.index') }}" class="text-sm font-semibold text-stone-600 hover:text-stone-900">&larr; All requests</a>
@endsection

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <section class="rounded-2xl border border-stone-200 bg-white p-5 sm:p-6">
                <h2 class="font-bold">Enquiry</h2>
                <dl class="mt-4 divide-y divide-stone-100 text-sm">
                    <div class="grid grid-cols-3 gap-4 py-3"><dt class="text-stone-500">Interested in</dt><dd class="col-span-2 font-semibold">{{ $quote->product->name ?? $quote->product_name ?? 'General enquiry' }}</dd></div>
                    @if ($quote->product)
                        <div class="grid grid-cols-3 gap-4 py-3"><dt class="text-stone-500">Category</dt><dd class="col-span-2">{{ $quote->product->category->name ?? '—' }}</dd></div>
                    @endif
                    @if ($quote->material)<div class="grid grid-cols-3 gap-4 py-3"><dt class="text-stone-500">Preferred finish</dt><dd class="col-span-2">{{ $quote->material }}</dd></div>@endif
                    @if ($quote->project_type)<div class="grid grid-cols-3 gap-4 py-3"><dt class="text-stone-500">Project type</dt><dd class="col-span-2">{{ $quote->project_type }}</dd></div>@endif
                    @if ($quote->quantity)<div class="grid grid-cols-3 gap-4 py-3"><dt class="text-stone-500">Quantity</dt><dd class="col-span-2">{{ $quote->quantity }}</dd></div>@endif
                    @if ($quote->company)<div class="grid grid-cols-3 gap-4 py-3"><dt class="text-stone-500">Company</dt><dd class="col-span-2">{{ $quote->company }}</dd></div>@endif
                </dl>
                <h3 class="mt-4 text-sm font-semibold text-stone-500">Message</h3>
                <p class="mt-2 whitespace-pre-line rounded-xl bg-stone-50 p-4 text-sm">{{ $quote->message ?: 'No message was left.' }}</p>
            </section>
        </div>

        <aside class="space-y-6">
            <section class="rounded-2xl border border-stone-200 bg-white p-5 sm:p-6">
                <h2 class="font-bold">Contact</h2>
                <ul class="mt-3 space-y-1 text-sm">
                    @if ($quote->phone)<li>{{ $quote->phone }}</li>@endif
                    @if ($quote->email)<li class="break-all">{{ $quote->email }}</li>@endif
                </ul>
                <div class="mt-4 grid gap-2 text-center text-sm font-semibold">
                    @if ($quote->phone)<a href="tel:{{ $quote->phone }}" class="rounded-lg bg-stone-900 py-3 text-white hover:bg-[#8c7b6d]">Call</a>@endif
                    @if ($quote->whatsapp_number)
                        <a href="https://wa.me/{{ $quote->whatsapp_number }}?text={{ rawurlencode('Hello ' . $quote->name . ', this is ABog regarding your quote request' . ($quote->product_name || $quote->product ? ' for the ' . ($quote->product->name ?? $quote->product_name) : '') . '.') }}" target="_blank" rel="noopener" class="rounded-lg bg-[#25D366] py-3 text-white">WhatsApp</a>
                    @endif
                    @if ($quote->email)<a href="mailto:{{ $quote->email }}?subject={{ rawurlencode('Your ABog quote') }}" class="rounded-lg border border-stone-300 py-3 hover:bg-stone-50">Email</a>@endif
                </div>
            </section>

            <section class="rounded-2xl border border-stone-200 bg-white p-5 sm:p-6">
                <h2 class="font-bold">Status</h2>
                <p class="mt-2"><x-admin.status :status="$quote->status" /></p>
                <form method="POST" action="{{ route('admin.quotes.update', $quote) }}" class="mt-4 space-y-3">
                    @csrf @method('PUT')
                    <label for="status" class="sr-only">Change status</label>
                    <select id="status" name="status" class="w-full rounded-lg border border-stone-300 bg-white px-3 py-3 text-base sm:text-sm">
                        @foreach (\App\Models\QuoteRequest::STATUSES as $key => $text)
                            <option value="{{ $key }}" @selected($quote->status === $key)>{{ $text }}</option>
                        @endforeach
                    </select>
                    <button class="w-full rounded-lg bg-stone-900 py-3 text-sm font-semibold text-white hover:bg-[#8c7b6d]">Update status</button>
                </form>
            </section>

            <form method="POST" action="{{ route('admin.quotes.destroy', $quote) }}" data-confirm="Delete this quote request permanently?">
                @csrf @method('DELETE')
                <button class="w-full rounded-lg border border-red-200 bg-white py-3 text-sm font-semibold text-red-700 hover:bg-red-50">Delete request</button>
            </form>
        </aside>
    </div>
@endsection
