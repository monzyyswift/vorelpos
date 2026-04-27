<div class="max-w-4xl mx-auto p-6">
    <div class="bg-white rounded-lg shadow-lg">
        <div class="p-6 border-b">
            <h1 class="text-3xl font-bold">Barcode Scanner Tester</h1>
            <p class="text-gray-600 mt-2">Test barcode scanning functionality</p>
        </div>

        <div class="p-6 space-y-6">
            {{-- Scanner Input --}}
            <div>
                <label class="block text-sm font-medium mb-2">Scan or Enter Barcode</label>
                <div class="flex gap-2">
                    <input
                        type="text"
                        wire:model.live="barcode"
                        @keydown.enter="$wire.scanBarcode()"
                        placeholder="Scan barcode here..."
                        class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        autofocus
                    />
                    <button
                        wire:click="scanBarcode"
                        class="px-6 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors font-medium"
                    >
                        Scan
                    </button>
                </div>
            </div>

            {{-- Message --}}
            @if ($message)
                <div class="p-4 bg-blue-50 border border-blue-200 text-blue-700 rounded-lg">
                    {{ $message }}
                </div>
            @endif

            {{-- Product Card --}}
            @if ($product)
                <div class="p-6 bg-gradient-to-r from-blue-50 to-cyan-50 border border-blue-200 rounded-lg">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <h2 class="text-xl font-bold mb-4">{{ $product->name }}</h2>
                            <div class="space-y-2 text-sm">
                                <p><strong>Barcode:</strong> {{ $product->barcode }}</p>
                                <p><strong>SKU:</strong> {{ $product->sku }}</p>
                                <p><strong>Category:</strong> {{ $product->category?->name ?? 'N/A' }}</p>
                                <p><strong>Stock:</strong> <span class="text-lg font-semibold">{{ $product->stock }}</span></p>
                            </div>
                        </div>
                        <div>
                            <p><strong class="block mb-2">Price</strong></p>
                            <p class="text-3xl font-bold text-blue-600">Rp {{ number_format($product->price, 2) }}</p>
                            @if ($product->image)
                                <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="mt-4 h-32 w-full object-cover rounded">
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            {{-- Scan History --}}
            {{-- <div>
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold">Recent Scans</h3>
                    @if (count($scanHistory) > 0)
                        <button
                            wire:click="clearHistory"
                            class="text-sm text-red-600 hover:text-red-700 font-medium"
                        >
                            Clear History
                        </button>
                    @endif
                </div>
                @if (count($scanHistory) > 0)
                    <div class="overflow-hidden border border-gray-200 rounded-lg">
                        <table class="w-full">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-4 py-2 text-left text-sm font-semibold">Time</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold">Barcode</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold">Product</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach ($scanHistory as $scan)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-2 text-sm text-gray-600">{{ $scan['timestamp'] }}</td>
                                        <td class="px-4 py-2 text-sm font-mono font-semibold">{{ $scan['barcode'] }}</td>
                                        <td class="px-4 py-2 text-sm">{{ $scan['product'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-center text-gray-500 py-8">No scans yet</p>
                @endif
            </div> --}}
        </div>
    </div>
</div>
