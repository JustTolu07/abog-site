<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Sign in &middot; ABog Admin</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/admin.js'])
</head>
<body class="flex min-h-dvh items-center justify-center bg-stone-950 px-4 py-10 font-sans text-stone-900 antialiased">
    <main class="w-full max-w-sm">
        <div class="mb-8 text-center">
            <p class="text-3xl font-extrabold tracking-tight text-white">ABOG <span class="text-[#8c7b6d]">Admin</span></p>
            <p class="mt-2 text-sm text-stone-400">Sign in to manage products and quote requests.</p>
        </div>

        <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-5 rounded-2xl bg-white p-6 shadow-2xl sm:p-8">
            @csrf

            @if ($errors->any())
                <div role="alert" class="rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700">{{ $errors->first() }}</div>
            @endif

            <div>
                <label for="email" class="mb-1 block text-sm font-semibold">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" inputmode="email"
                    class="w-full rounded-lg border border-stone-300 px-4 py-3 text-base focus:border-[#8c7b6d] focus:outline-none focus:ring-2 focus:ring-[#8c7b6d]/30">
            </div>

            <div>
                <label for="password" class="mb-1 block text-sm font-semibold">Password</label>
                <input id="password" name="password" type="password" required autocomplete="current-password"
                    class="w-full rounded-lg border border-stone-300 px-4 py-3 text-base focus:border-[#8c7b6d] focus:outline-none focus:ring-2 focus:ring-[#8c7b6d]/30">
            </div>

            <button type="submit" class="w-full rounded-lg bg-stone-900 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#8c7b6d]">Sign in</button>
        </form>

        <p class="mt-6 text-center text-sm"><a href="{{ route('home') }}" class="text-stone-400 hover:text-white">&larr; Back to website</a></p>
    </main>
</body>
</html>
