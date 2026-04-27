@extends('layouts.admin')
@section('title', 'Edit Produk')
@section('content')
<div class="max-w-3xl mx-auto">
    <h2 class="text-2xl font-bold mb-6 text-slate-900 dark:text-slate-100">Edit Produk</h2>
    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 space-y-4 dark:bg-slate-900 dark:border-slate-700">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Nama Produk</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 outline-none" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">SKU</label>
                <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 outline-none" required>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Kategori</label>
                <select name="category_id" class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 outline-none">
                    @foreach($categories as $c) <option value="{{ $c->id }}" {{ old('category_id', $product->category_id) == $c->id ? 'selected' : '' }}>{{ $c->name }}</option> @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Harga (Rp)</label>
                    <input type="number" name="price" value="{{ old('price', $product->price) }}" class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 outline-none" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Stok</label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 outline-none" required>
                </div>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Deskripsi Produk</label>
            <textarea name="description" rows="5" class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 outline-none resize-y min-h-[120px]" placeholder="Jelaskan detail produk...">{{ old('description', $product->description) }}</textarea>
        </div>

        {{-- Drag & Drop Upload Zone --}}
        <div>
            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Gambar Produk</label>
            <div x-data="{ preview: '{{ $product->image ? asset('storage/' . $product->image) : null }}', fileName: '' }" class="border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-lg p-6 text-center hover:bg-slate-50 dark:hover:bg-slate-800 transition relative bg-white dark:bg-slate-950">
                <input type="file" name="image" id="imageUpload" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="image/*"
                       @change="preview = URL.createObjectURL($event.target.files[0]); fileName = $event.target.files[0].name">
                <div x-show="!preview && !$product->image" class="text-slate-500 dark:text-slate-400">
                    <p class="font-medium">Drag & drop gambar atau klik untuk pilih</p>
                    <p class="text-xs mt-1">JPG, PNG, WEBP (Maks 2MB)</p>
                </div>
                <img x-show="preview || $product->image" :src="preview || '{{ $product->image ? asset('storage/' . $product->image) : '' }}'" class="mx-auto h-48 object-contain rounded-lg shadow-sm">
                <p x-show="fileName" class="text-xs text-indigo-600 dark:text-indigo-300 mt-2" x-text="fileName"></p>
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-slate-200 dark:border-slate-700">
            <a href="{{ route('admin.products.index') }}" class="px-4 py-2 border rounded-lg text-gray-600 dark:text-slate-200 hover:bg-gray-50 dark:hover:bg-slate-800">Batal</a>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium">Update Produk</button>
        </div>
    </form>
</div>
@endsection 