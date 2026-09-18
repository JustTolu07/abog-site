<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotes & Orders - ABog Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-50 font-sans text-stone-900 flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside class="w-64 bg-stone-950 text-stone-300 flex flex-col hidden md:flex">
        <div class="h-16 flex items-center px-6 border-b border-stone-800">
            <h1 class="text-xl font-black tracking-widest text-white font-display">ABOG ADMIN</h1>
        </div>
        <nav class="flex-1 py-6 space-y-2 px-4 overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2.5 hover:bg-stone-800 hover:text-white rounded-md transition-colors">
                <span class="mr-3">📊</span> Dashboard
            </a>
            <a href="{{ route('admin.products.index') }}" class="flex items-center px-4 py-2.5 hover:bg-stone-800 hover:text-white rounded-md transition-colors">
                <span class="mr-3">🛋️</span> Products
            </a>
            <a href="{{ route('admin.quotes.index') }}" class="flex items-center px-4 py-2.5 bg-stone-800 text-white rounded-md transition-colors">
                <span class="mr-3">📨</span> Quotes & Orders
            </a>
        </nav>
        <div class="p-4 border-t border-stone-800">
            <div class="flex items-center justify-between">
                <span class="text-sm">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="text-xs text-stone-500 hover:text-white">Logout</button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col h-screen overflow-hidden">
        <!-- Header -->
        <header class="h-16 bg-white border-b border-stone-200 flex items-center px-8">
            <h2 class="text-lg font-medium">Quotes & Orders</h2>
        </header>

        <!-- Scrollable content -->
        <div class="flex-1 overflow-y-auto p-8">
            <div class="max-w-7xl mx-auto space-y-6">

                @if(session('success'))
                    <div class="rounded-md border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif
                
                <div class="bg-white rounded-xl shadow-sm border border-stone-100 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="text-xs text-stone-500 uppercase bg-stone-50 border-b border-stone-100">
                                <tr>
                                    <th class="px-6 py-4 font-medium">Date</th>
                                    <th class="px-6 py-4 font-medium">Customer Details</th>
                                    <th class="px-6 py-4 font-medium">Product</th>
                                    <th class="px-6 py-4 font-medium">Message</th>
                                    <th class="px-6 py-4 font-medium text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100">
                                @forelse($quotes as $quote)
                                <tr class="hover:bg-stone-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-stone-500">
                                        {{ $quote->created_at->format('M d, Y g:i A') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-medium text-stone-900">{{ $quote->name }}</p>
                                        <p class="text-xs text-stone-500">{{ $quote->email }}</p>
                                        @if($quote->phone)
                                            <p class="text-xs text-stone-500">{{ $quote->phone }}</p>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($quote->product)
                                            <span class="inline-flex items-center rounded-full bg-stone-100 px-2.5 py-0.5 text-xs font-medium text-stone-800">
                                                {{ $quote->product->name }}
                                            </span>
                                        @else
                                            <span class="text-stone-400">General Inquiry</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-stone-600 max-w-xs truncate" title="{{ $quote->message }}">{{ $quote->message ?? 'No message provided.' }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <form action="{{ route('admin.quotes.destroy', $quote->id) }}" method="POST" onsubmit="return confirm('Delete this quote request?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-stone-500">
                                        No quote requests or orders found yet.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </main>

</body>
</html>
