<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - ABog</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-50 font-sans text-stone-900 flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside class="w-64 bg-stone-950 text-stone-300 flex flex-col hidden md:flex">
        <div class="h-16 flex items-center px-6 border-b border-stone-800">
            <h1 class="text-xl font-black tracking-widest text-white font-display">ABOG ADMIN</h1>
        </div>
        <nav class="flex-1 py-6 space-y-2 px-4 overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2.5 bg-stone-800 text-white rounded-md transition-colors">
                <span class="mr-3">📊</span> Dashboard
            </a>
            <a href="{{ route('admin.products.index') }}" class="flex items-center px-4 py-2.5 hover:bg-stone-800 hover:text-white rounded-md transition-colors">
                <span class="mr-3">🛋️</span> Products
            </a>
            <a href="{{ route('admin.quotes.index') }}" class="flex items-center px-4 py-2.5 hover:bg-stone-800 hover:text-white rounded-md transition-colors">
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
        <header class="h-16 bg-white border-b border-stone-200 flex items-center justify-between px-8">
            <h2 class="text-lg font-medium">Dashboard Overview</h2>
        </header>

        <!-- Scrollable content -->
        <div class="flex-1 overflow-y-auto p-8">
            <div class="max-w-7xl mx-auto space-y-8">
                
                <!-- Stats Grid -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-stone-100 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-stone-500 uppercase tracking-wider">Total Products</p>
                            <p class="mt-2 text-3xl font-light text-stone-900">{{ $stats['total_products'] }}</p>
                        </div>
                        <div class="w-12 h-12 bg-stone-50 rounded-full flex items-center justify-center text-xl">🛋️</div>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-stone-100 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-stone-500 uppercase tracking-wider">Categories</p>
                            <p class="mt-2 text-3xl font-light text-stone-900">{{ $stats['total_categories'] }}</p>
                        </div>
                        <div class="w-12 h-12 bg-stone-50 rounded-full flex items-center justify-center text-xl">📁</div>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-stone-100 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-stone-500 uppercase tracking-wider">Quote Requests</p>
                            <p class="mt-2 text-3xl font-light text-stone-900">{{ $stats['total_quotes'] }}</p>
                        </div>
                        <div class="w-12 h-12 bg-stone-50 rounded-full flex items-center justify-center text-xl">📨</div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="bg-white rounded-xl shadow-sm border border-stone-100 overflow-hidden">
                    <div class="px-6 py-5 border-b border-stone-100 flex justify-between items-center">
                        <h3 class="text-base font-medium">Recent Quote Requests</h3>
                        <a href="{{ route('admin.quotes.index') }}" class="text-sm text-[#8c7b6d] hover:underline">View all</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="text-xs text-stone-500 uppercase bg-stone-50 border-b border-stone-100">
                                <tr>
                                    <th class="px-6 py-4 font-medium">Name</th>
                                    <th class="px-6 py-4 font-medium">Email</th>
                                    <th class="px-6 py-4 font-medium">Product ID</th>
                                    <th class="px-6 py-4 font-medium">Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100">
                                @forelse($stats['recent_quotes'] as $quote)
                                <tr class="hover:bg-stone-50 transition-colors">
                                    <td class="px-6 py-4 font-medium text-stone-900">{{ $quote->name }}</td>
                                    <td class="px-6 py-4 text-stone-500">{{ $quote->email }}</td>
                                    <td class="px-6 py-4 text-stone-500">{{ $quote->product_id }}</td>
                                    <td class="px-6 py-4 text-stone-500">{{ $quote->created_at->format('M d, Y') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-stone-500">No recent quote requests found.</td>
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
