<?php

namespace App\Livewire;

use App\Livewire\Actions\BarcodeAction;
use App\Models\Product;
use Livewire\Component;

class BarcodeInput extends Component
{
    public string $barcode = '';
    public ?Product $product = null;
    public ?string $error = null;
    public ?string $success = null;
    
    public function scanBarcode(): void
    {
        if (empty($this->barcode)) {
            $this->error = 'Please scan a barcode';
            return;
        }

        // Validate barcode format
        if (!BarcodeAction::isValidBarcode($this->barcode)) {
            $this->error = 'Invalid barcode format';
            $this->barcode = '';
            return;
        }

        // Find product by barcode
        $product = BarcodeAction::findByBarcode($this->barcode);

        if (!$product) {
            $this->error = "Product with barcode '{$this->barcode}' not found";
            $this->barcode = '';
            return;
        }

        if (!$product->is_active) {
            $this->error = "Product '{$product->name}' is inactive";
            $this->barcode = '';
            return;
        }

        if ($product->stock <= 0) {
            $this->error = "Product '{$product->name}' is out of stock";
            $this->barcode = '';
            return;
        }

        $this->product = $product;
        $this->success = "Product found: {$product->name}";
        $this->error = null;
        $this->dispatch('barcode-scanned', product: $product);
        $this->barcode = '';
    }

    public function render()
    {
        return view('livewire.barcode-input');
    }
}
