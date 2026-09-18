<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - ABog Admin</title>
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
            <a href="{{ route('admin.products.index') }}" class="flex items-center px-4 py-2.5 bg-stone-800 text-white rounded-md transition-colors">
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
            <h2 class="text-lg font-medium">Product Management</h2>
            <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-2 rounded-md bg-stone-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-stone-800">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                  <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                </svg>
                Add Product
            </a>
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
                                    <th class="px-6 py-4 font-medium">Image</th>
                                    <th class="px-6 py-4 font-medium">Title</th>
                                    <th class="px-6 py-4 font-medium">Category</th>
                                    <th class="px-6 py-4 font-medium">Dimensions</th>
                                    <th class="px-6 py-4 font-medium text-center">Featured</th>
                                    <th class="px-6 py-4 font-medium text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100">
                                @forelse($products as $prod)
                                <tr class="hover:bg-stone-50 transition-colors">
                                    <td class="px-6 py-4">
                                        @if($prod->images->first())
                                            <img src="{{ asset($prod->images->first()->path) }}" alt="{{ $prod->name }}" class="h-10 w-14 rounded object-cover border border-stone-200">
                                        @else
                                            <div class="flex h-10 w-14 items-center justify-center rounded bg-stone-100 text-xs text-stone-400 border border-stone-200">N/A</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-medium text-stone-900">{{ $prod->name }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-stone-500">
                                        <span class="inline-flex items-center rounded-full bg-stone-100 px-2.5 py-0.5 text-xs font-medium text-stone-800">
                                            {{ $prod->category ? $prod->category->name : 'Uncategorized' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-stone-500">{{ $prod->dimensions ?? 'N/A' }}</td>
                                    <td class="px-6 py-4 text-center">
                                        @if($prod->featured)
                                            <span class="inline-flex h-2 w-2 rounded-full bg-emerald-500"></span>
                                        @else
                                            <span class="inline-flex h-2 w-2 rounded-full bg-stone-300"></span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end gap-3">
                                            <a href="{{ route('admin.products.edit', $prod->id) }}" class="text-[#8c7b6d] hover:text-stone-900">Edit</a>
                                            <form action="{{ route('admin.products.destroy', $prod->id) }}" method="POST" onsubmit="return confirm('Delete this product?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-700">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-stone-500">
                                        No products found. Click "Add Product" to create one.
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
