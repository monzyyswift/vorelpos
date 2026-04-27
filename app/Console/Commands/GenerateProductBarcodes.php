<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;

class GenerateProductBarcodes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'product:generate-barcodes {--force : Force overwrite existing barcodes}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate barcodes for products';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $force = $this->option('force');
        
        // Get products without barcode or all if force flag is set
        $query = Product::query();
        
        if (!$force) {
            $query->whereNull('barcode');
        }
        
        $products = $query->get();
        
        if ($products->isEmpty()) {
            $this->info('No products found to generate barcodes.');
            return;
        }
        
        $this->info("Generating barcodes for {$products->count()} product(s)...");
        
        $bar = $this->output->createProgressBar($products->count());
        $bar->start();
        
        foreach ($products as $product) {
            // Generate barcode using product code or ID as EAN13 format
            $code = $product->code ?? sprintf('PRD%06d', $product->id);
            $barcode = $this->generateEAN13($code);
            
            $product->update(['barcode' => $barcode]);
            
            $bar->advance();
        }
        
        $bar->finish();
        $this->newLine();
        
        $this->info('Barcodes generated successfully!');
    }
    
    /**
     * Generate EAN13 barcode from a string
     */
    private function generateEAN13(string $code): string
    {
        // Pad or truncate to 12 digits (EAN13 will be 13 with checksum)
        $code = substr(preg_replace('/[^0-9]/', '', $code), 0, 12);
        $code = str_pad($code, 12, '0', STR_PAD_LEFT);
        
        // Calculate checksum
        $sum = 0;
        for ($i = 0; $i < 12; $i++) {
            $sum += (int)$code[$i] * (($i % 2 == 0) ? 1 : 3);
        }
        $checksum = (10 - ($sum % 10)) % 10;
        
        return $code . $checksum;
    }
}
