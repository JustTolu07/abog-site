<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->exists ? 'Edit Product' : 'Create Product' }} - ABog Admin</title>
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
        <header class="h-16 bg-white border-b border-stone-200 flex items-center px-8">
            <a href="{{ route('admin.products.index') }}" class="text-sm text-stone-500 hover:text-stone-900">&larr; Back to Products</a>
            <h2 class="text-lg font-medium ml-6">{{ $product->exists ? 'Edit Product' : 'Create New Product' }}</h2>
        </header>

        <!-- Scrollable content -->
        <div class="flex-1 overflow-y-auto p-8">
            <div class="max-w-4xl mx-auto bg-white rounded-xl shadow-sm border border-stone-100 p-8">
                
                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-md bg-red-50 border border-red-200">
                        <ul class="list-disc pl-5 text-sm text-red-700">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ $product->exists ? route('admin.products.update', $product->id) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    @if($product->exists)
                        @method('PUT')
                    @endif

                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-stone-500 font-medium">Product Title *</label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="mt-2 w-full rounded-md border border-stone-300 px-4 py-2.5 text-stone-900 focus:border-stone-500 focus:ring-0">
                        </div>

                        <div>
                            <label class="block text-xs uppercase tracking-wider text-stone-500 font-medium">Category *</label>
                            <select name="category_id" required class="mt-2 w-full rounded-md border border-stone-300 px-4 py-2.5 text-stone-900 focus:border-stone-500 focus:ring-0">
                                <option value="">Select Category</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider text-stone-500 font-medium">Description *</label>
                        <textarea name="description" rows="4" required class="mt-2 w-full rounded-md border border-stone-300 px-4 py-2.5 text-stone-900 focus:border-stone-500 focus:ring-0">{{ old('description', $product->description) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-stone-500 font-medium">Materials</label>
                            <input type="text" name="materials" value="{{ old('materials', $product->materials) }}" placeholder="e.g. Solid Mahogany" class="mt-2 w-full rounded-md border border-stone-300 px-4 py-2.5 text-stone-900 focus:border-stone-500 focus:ring-0">
                        </div>

                        <div>
                            <label class="block text-xs uppercase tracking-wider text-stone-500 font-medium">Dimensions</label>
                            <input type="text" name="dimensions" value="{{ old('dimensions', $product->dimensions) }}" placeholder="e.g. 320cm W x 105cm D" class="mt-2 w-full rounded-md border border-stone-300 px-4 py-2.5 text-stone-900 focus:border-stone-500 focus:ring-0">
                        </div>

                        <div>
                            <label class="block text-xs uppercase tracking-wider text-stone-500 font-medium">Finish</label>
                            <input type="text" name="finish" value="{{ old('finish', $product->finish) }}" placeholder="e.g. Matte Walnut" class="mt-2 w-full rounded-md border border-stone-300 px-4 py-2.5 text-stone-900 focus:border-stone-500 focus:ring-0">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider text-stone-500 font-medium">Product Image</label>
                        @if($product->images->first())
                            <div class="mt-2 mb-4">
                                <img src="{{ asset($product->images->first()->path) }}" class="h-32 object-cover rounded border border-stone-200">
                            </div>
                        @endif
                        <input type="file" name="image" accept="image/*" class="mt-2 block w-full text-sm text-stone-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-stone-100 file:text-stone-700 hover:file:bg-stone-200">
                        <p class="mt-1 text-xs text-stone-500">Upload a new image to replace the current one. Max size 10MB.</p>
                    </div>

                    <div class="flex items-center gap-8 pt-4">
                        <label class="inline-flex items-center gap-3 text-sm text-stone-700">
                            <input type="checkbox" name="featured" value="1" {{ old('featured', $product->featured) ? 'checked' : '' }} class="h-4 w-4 rounded border-stone-300 text-stone-900 focus:ring-stone-900">
                            <span>Featured Product</span>
                        </label>
                        <label class="inline-flex items-center gap-3 text-sm text-stone-700">
                            <input type="checkbox" name="published" value="1" {{ old('published', $product->published ?? true) ? 'checked' : '' }} class="h-4 w-4 rounded border-stone-300 text-stone-900 focus:ring-stone-900">
                            <span>Published</span>
                        </label>
                    </div>

                    <div class="flex justify-end gap-4 border-t border-stone-100 pt-8 mt-8">
                        <a href="{{ route('admin.products.index') }}" class="rounded-md border border-stone-300 px-6 py-2.5 text-sm font-medium text-stone-700 hover:bg-stone-50">Cancel</a>
                        <button type="submit" class="rounded-md bg-stone-900 px-6 py-2.5 text-sm font-medium text-white hover:bg-stone-800">
                            {{ $product->exists ? 'Update Product' : 'Save Product' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

</body>
</html>
