@php
    $newQuotes = \App\Models\QuoteRequest::where('status', 'NEW')->count();
    $nav = [
        ['admin.dashboard', 'Dashboard', 'admin.dashboard', 'M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10'],
        ['admin.products.index', 'Products', 'admin.products.*', 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
        ['admin.categories.index', 'Categories', 'admin.categories.*', 'M4 6h16M4 12h16M4 18h7'],
        ['admin.quotes.index', 'Quote requests', 'admin.quotes.*', 'M3 8l9 6 9-6M5 6h14a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2z'],
        ['admin.account', 'Account', 'admin.account*', 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 21a8 8 0 0116 0'],
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#1c1917">
    <title>@yield('title', 'Admin') &middot; ABog Admin</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/admin.js'])
</head>
<body class="min-h-dvh bg-stone-100 font-sans text-stone-900 antialiased">
    {{-- CSS-only mobile drawer: the checkbox is the state, the labels are the controls (no JavaScript needed). --}}
    <input id="admin-nav-toggle" type="checkbox" class="peer sr-only" aria-label="Toggle navigation menu">
    <label for="admin-nav-toggle" aria-hidden="true" class="fixed inset-0 z-30 hidden bg-black/50 peer-checked:max-lg:block"></label>

    <aside class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-stone-950 text-stone-200 transition-transform duration-200 peer-checked:translate-x-0 lg:translate-x-0">
        <div class="flex h-16 items-center justify-between border-b border-stone-800 px-5">
            <a href="{{ route('admin.dashboard') }}" class="text-lg font-extrabold tracking-tight text-white">ABOG <span class="text-[#8c7b6d]">Admin</span></a>
            <label for="admin-nav-toggle" class="flex h-10 w-10 cursor-pointer items-center justify-center rounded-lg text-2xl leading-none text-stone-400 hover:bg-stone-800 lg:hidden" aria-label="Close menu">&times;</label>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4" aria-label="Admin">
            @foreach ($nav as [$route, $label, $pattern, $icon])
                <a href="{{ route($route) }}" @if (request()->routeIs($pattern)) aria-current="page" @endif
                    class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium transition-colors {{ request()->routeIs($pattern) ? 'bg-stone-800 text-white' : 'text-stone-400 hover:bg-stone-900 hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $icon }}"/></svg>
                    <span class="flex-1">{{ $label }}</span>
                    @if ($route === 'admin.quotes.index' && $newQuotes > 0)
                        <span class="rounded-full bg-amber-500 px-2 py-0.5 text-xs font-bold text-stone-950">{{ $newQuotes }}</span>
                    @endif
                </a>
            @endforeach
        </nav>

        <div class="space-y-1 border-t border-stone-800 px-3 py-4">
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm text-stone-400 hover:bg-stone-900 hover:text-white">View website &nearr;</a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-3 text-left text-sm text-stone-400 hover:bg-stone-900 hover:text-white">Sign out</button>
            </form>
            <p class="truncate px-3 pt-2 text-xs text-stone-600">{{ auth()->user()->email }}</p>
        </div>
    </aside>

    <div class="lg:pl-64">
        <header class="sticky top-0 z-20 flex h-14 items-center gap-3 border-b border-stone-200 bg-white/95 px-4 backdrop-blur lg:hidden">
            <label for="admin-nav-toggle" class="-ml-2 flex h-11 w-11 cursor-pointer items-center justify-center rounded-lg hover:bg-stone-100" aria-label="Open menu">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            </label>
            <span class="font-bold">@yield('title', 'Admin')</span>
            @if ($newQuotes > 0)
                <a href="{{ route('admin.quotes.index', ['status' => 'NEW']) }}" class="ml-auto rounded-full bg-amber-500 px-3 py-1 text-xs font-bold text-stone-950">{{ $newQuotes }} new</a>
            @endif
        </header>

        <main class="mx-auto w-full max-w-6xl px-4 py-6 sm:px-6 lg:px-10 lg:py-10">
            <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl">@yield('heading', View::getSection('title') ?? 'Admin')</h1>
                    @hasSection('subheading')
                        <p class="mt-1 text-sm text-stone-500">@yield('subheading')</p>
                    @endif
                </div>
                @yield('actions')
            </div>

            @include('admin.partials.flash')

            @yield('content')
        </main>
    </div>
</body>
</html>
