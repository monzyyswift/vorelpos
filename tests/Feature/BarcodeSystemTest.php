<?php

namespace Tests\Feature;

use App\Livewire\Actions\BarcodeAction;
use App\Models\Category;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BarcodeSystemTest extends TestCase
{
    use RefreshDatabase;

    protected Category $category;
    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->category = Category::create([
            'name' => 'Test Category',
            'slug' => 'test-category',
        ]);
        
        $this->product = Product::create([
            'name' => 'Test Product',
            'sku' => 'TEST001',
            'price' => 10000,
            'stock' => 100,
            'category_id' => $this->category->id,
            'is_active' => true,
        ]);
    }

    public function test_product_generates_barcode_on_create()
    {
        $product = Product::create([
            'name' => 'New Product',
            'sku' => 'NEW001',
            'price' => 50000,
            'stock' => 50,
            'category_id' => $this->category->id,
        ]);

        $this->assertNotNull($product->barcode);
        $this->assertTrue(BarcodeAction::isValidBarcode($product->barcode));
    }

    public function test_validate_barcode_format()
    {
        $this->assertTrue(BarcodeAction::isValidBarcode('12345678'));
        $this->assertTrue(BarcodeAction::isValidBarcode('1234567890123'));
        $this->assertFalse(BarcodeAction::isValidBarcode('1234567'));
        $this->assertFalse(BarcodeAction::isValidBarcode('12345678901234'));
    }

    public function test_find_product_by_barcode()
    {
        $result = BarcodeAction::findByBarcode($this->product->barcode);
        $this->assertNotNull($result);
        $this->assertEquals($this->product->id, $result->id);
    }

    public function test_find_product_by_sku()
    {
        $result = BarcodeAction::findByBarcode($this->product->sku);
        $this->assertNotNull($result);
        $this->assertEquals($this->product->id, $result->id);
    }

    public function test_add_product_to_cart_via_barcode()
    {
        $service = new CartService();
        $result = $service->addByBarcode($this->product->barcode, 1);

        $this->assertTrue($result['success']);
        $this->assertNotNull($result['product']);

        $cart = $service->get();
        $this->assertArrayHasKey($this->product->id, $cart);
    }

    public function test_add_to_cart_with_invalid_barcode()
    {
        $service = new CartService();
        $result = $service->addByBarcode('INVALID', 1);

        $this->assertFalse($result['success']);
    }

    public function test_add_inactive_product_fails()
    {
        $this->product->update(['is_active' => false]);

        $service = new CartService();
        $result = $service->addByBarcode($this->product->barcode, 1);

        $this->assertFalse($result['success']);
    }

    public function test_add_out_of_stock_product_fails()
    {
        $this->product->update(['stock' => 0]);

        $service = new CartService();
        $result = $service->addByBarcode($this->product->barcode, 1);

        $this->assertFalse($result['success']);
    }

    public function test_cart_total_calculation()
    {
        $service = new CartService();
        $service->addByBarcode($this->product->barcode, 5);

        $this->assertEquals(5, $service->count());
        $this->assertEquals(50000, $service->total());
    }
}
