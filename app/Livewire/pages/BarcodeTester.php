<?php

namespace App\Livewire\Pages;

use App\Livewire\Actions\BarcodeAction;
use App\Models\Product;
use Livewire\Component;

class BarcodeTester extends Component
{
    public string $barcode = '';
    public ?Product $product = null;
    public array $scanHistory = [];
    public ?string $message = null;

    public function mount(): void
    {
        $this->loadScanHistory();
    }

    public function scanBarcode(): void
    {
        if (empty($this->barcode)) {
            $this->message = 'Please enter a barcode';
            return;
        }

        $product = BarcodeAction::findByBarcode($this->barcode);

        if (!$product) {
            $this->message = "Product not found with barcode: {$this->barcode}";
            $this->barcode = '';
            return;
        }

        $this->product = $product;
        $this->message = "Product found: {$product->name}";
        
        // Add to history
        $history = session()->get('barcode_history', []);
        array_unshift($history, [
            'barcode' => $this->barcode,
            'product' => $product->name,
            'timestamp' => now()->format('H:i:s')
        ]);
        $history = array_slice($history, 0, 10); // Keep last 10
        session()->put('barcode_history', $history);

        $this->loadScanHistory();
        $this->barcode = '';
    }

    private function loadScanHistory(): void
    {
        $this->scanHistory = session()->get('barcode_history', []);
    }

    public function clearHistory(): void
    {
        session()->forget('barcode_history');
        $this->scanHistory = [];
        $this->message = 'History cleared';
    }

    public function render()
    {
        return view('livewire.pages.barcode-tester');
    }
}
