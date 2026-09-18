<!DOCTYPE html>
<html lang="en" class="bg-stone-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - ABog</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-screen flex items-center justify-center bg-stone-100 font-sans text-stone-900">

    <div class="w-full max-w-md p-8 space-y-8 bg-white rounded-xl shadow-lg">
        <div class="text-center">
            <h1 class="text-4xl font-black tracking-tighter text-stone-950 font-display">ABOG</h1>
            <p class="mt-2 text-sm text-stone-500 uppercase tracking-widest">Dashboard Access</p>
        </div>

        @if ($errors->any())
            <div class="p-4 rounded-md bg-red-50 border border-red-200">
                <div class="flex">
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">There were errors with your submission</h3>
                        <div class="mt-2 text-sm text-red-700">
                            <ul class="list-disc pl-5 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <form class="mt-8 space-y-6" action="{{ route('admin.login') }}" method="POST">
            @csrf
            <div class="space-y-4 rounded-md shadow-sm">
                <div>
                    <label for="email" class="sr-only">Email address</label>
                    <input id="email" name="email" type="email" required class="relative block w-full appearance-none rounded-none rounded-t-md border border-stone-300 px-3 py-3 text-stone-900 placeholder-stone-500 focus:z-10 focus:border-stone-900 focus:outline-none focus:ring-stone-900 sm:text-sm" placeholder="Email address" value="{{ old('email') }}">
                </div>
                <div>
                    <label for="password" class="sr-only">Password</label>
                    <input id="password" name="password" type="password" required class="relative block w-full appearance-none rounded-none rounded-b-md border border-stone-300 px-3 py-3 text-stone-900 placeholder-stone-500 focus:z-10 focus:border-stone-900 focus:outline-none focus:ring-stone-900 sm:text-sm" placeholder="Password">
                </div>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox" class="h-4 w-4 rounded border-stone-300 text-stone-900 focus:ring-stone-900">
                    <label for="remember" class="ml-2 block text-sm text-stone-900">Remember me</label>
                </div>
            </div>

            <div>
                <button type="submit" class="group relative flex w-full justify-center rounded-md border border-transparent bg-stone-900 py-3 px-4 text-sm font-medium text-white hover:bg-stone-800 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:ring-offset-2">
                    Sign in
                </button>
            </div>
        </form>
    </div>

</body>
</html>
