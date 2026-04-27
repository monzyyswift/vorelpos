<?php

namespace App\Livewire\Forms;

use Livewire\Attributes\Validate;
use Livewire\Form;

class BarcodeInput extends Form
{
    #[Validate('required|string')]
    public string $barcode = '';

    public function clear(): void
    {
        $this->reset();
    }
}
