<div class="space-y-4">
    <div class="flex gap-2">
        <div class="flex-1">
            <input
                type="text"
                wire:model.live="barcode"
                @keydown.enter="$wire.scanBarcode()"
                placeholder="Scan barcode here..."
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                autofocus
            />
        </div>
        <button
            wire:click="scanBarcode"
            type="button"
            class="px-6 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors"
        >
            Scan
        </button>
    </div>

    {{-- Error Message --}}
    @if ($error)
        <div class="p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
            {{ $error }}
        </div>
    @endif

    {{-- Success Message --}}
    @if ($success)
        <div class="p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            {{ $success }}
        </div>
    @endif

    {{-- Product Info --}}
    @if ($product)
        <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
            <div class="flex items-center gap-4">
                @if ($product->image)
                    <img
                        src="{{ Storage::url($product->image) }}"
                        alt="{{ $product->name }}"
                        class="w-16 h-16 object-cover rounded"
                    />
                @else
                    <div class="w-16 h-16 bg-gray-300 rounded flex items-center justify-center">
                        <span class="text-gray-500 text-sm">No Image</span>
                    </div>
                @endif
                <div class="flex-1">
                    <h3 class="font-semibold text-lg">{{ $product->name }}</h3>
                    <p class="text-gray-600 text-sm">SKU: {{ $product->sku }}</p>
                    <p class="text-gray-600 text-sm">Barcode: {{ $product->barcode }}</p>
                    <p class="font-semibold text-blue-600">Price: Rp {{ number_format($product->price, 2) }}</p>
                    <p class="text-sm text-gray-600">Stock: {{ $product->stock }}</p>
                </div>
            </div>
        </div>
    @endif
</div>
