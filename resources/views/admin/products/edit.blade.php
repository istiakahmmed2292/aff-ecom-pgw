@extends('layouts.admin')

@section('title', 'Edit Product')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-white mb-2 flex items-center"><i class="fas fa-edit text-primary-400 mr-3"></i>Edit Product</h1>
    <p class="text-gray-300">Update product information</p>
</div>

@if(session('error'))
    <div class="mb-4 bg-red-900/30 border border-red-600/50 text-red-300 px-4 py-3 rounded">{{ session('error') }}</div>
@endif
@if($errors->any())
    <div class="mb-4 bg-red-900/30 border border-red-600/50 text-red-300 px-4 py-3 rounded">
        <ul class="list-disc pl-5 text-sm">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="bg-gray-800 rounded-lg shadow-xl p-8">
    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" class="space-y-6" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-2">Product Name *</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full bg-gray-700 text-white px-4 py-3 rounded focus:ring-2 focus:ring-primary-500 focus:outline-none" placeholder="e.g., Wireless Headphones" />
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-2">SKU</label>
                <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="w-full bg-gray-700 text-white px-4 py-3 rounded focus:ring-2 focus:ring-primary-500 focus:outline-none" placeholder="Optional unique identifier" />
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-2">Category *</label>
                <select name="category_id" required class="w-full bg-gray-700 text-white px-4 py-3 rounded focus:ring-2 focus:ring-primary-500 focus:outline-none">
                    <option value="">-- Select Category --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-300 mb-2">Price *</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required class="w-full bg-gray-700 text-white px-3 py-2 rounded focus:ring-2 focus:ring-primary-500 focus:outline-none" />
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-300 mb-2">Cost Price</label>
                    <input type="number" step="0.01" name="cost_price" value="{{ old('cost_price', $product->cost_price) }}" class="w-full bg-gray-700 text-white px-3 py-2 rounded focus:ring-2 focus:ring-primary-500 focus:outline-none" />
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-300 mb-2">Sale Price</label>
                    <input type="number" step="0.01" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}" class="w-full bg-gray-700 text-white px-3 py-2 rounded focus:ring-2 focus:ring-primary-500 focus:outline-none" />
                </div>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-2">Stock Quantity *</label>
                <input type="number" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" required class="w-full bg-gray-700 text-white px-4 py-3 rounded focus:ring-2 focus:ring-primary-500 focus:outline-none" />
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-2">Images (JSON array)</label>
                <textarea name="images" rows="2" placeholder='["img1.jpg", "img2.jpg"]' class="w-full bg-gray-700 text-white px-4 py-3 rounded focus:ring-2 focus:ring-primary-500 focus:outline-none">{{ old('images', is_array($product->images) ? json_encode($product->images) : $product->images) }}</textarea>
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-300 mb-2">Short Description</label>
            <textarea name="short_description" rows="2" class="w-full bg-gray-700 text-white px-4 py-3 rounded focus:ring-2 focus:ring-primary-500 focus:outline-none" placeholder="Concise marketing blurb">{{ old('short_description', $product->short_description) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-300 mb-2">Full Description</label>
            <textarea name="description" rows="5" class="w-full bg-gray-700 text-white px-4 py-3 rounded focus:ring-2 focus:ring-primary-500 focus:outline-none" placeholder="Detailed product information">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="flex items-center space-x-6 pt-2">
            <label class="inline-flex items-center text-gray-300 text-sm">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="form-checkbox h-4 w-4 text-primary-500 bg-gray-700 border-gray-600 rounded" />
                <span class="ml-2">Active</span>
            </label>
            <label class="inline-flex items-center text-gray-300 text-sm">
                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} class="form-checkbox h-4 w-4 text-primary-500 bg-gray-700 border-gray-600 rounded" />
                <span class="ml-2">Featured</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-8">
            <a href="{{ route('admin.products.index') }}" class="text-gray-300 hover:text-white transition text-sm font-medium"><i class="fas fa-arrow-left mr-1"></i> Back to Products</a>
            <div class="flex items-center space-x-3">
                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold px-5 py-3 rounded-lg shadow-lg transition">
                        <i class="fas fa-trash-alt mr-2"></i>Delete
                    </button>
                </form>
                <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white font-semibold px-6 py-3 rounded-lg shadow-lg transition">
                    <i class="fas fa-save mr-2"></i>Update Product
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
