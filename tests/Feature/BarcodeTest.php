<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use App\Models\Vendor;
use App\Support\Barcode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BarcodeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_vendor_without_barcode_gets_generated_code(): void
    {
        $this->post(route('vendors.store'), ['name' => 'Bonang'])->assertRedirect(route('vendors.index'));

        $vendor = Vendor::first();
        $this->assertSame(Barcode::forVendor($vendor->id), $vendor->barcode);
    }

    public function test_scanned_barcode_is_saved_as_is(): void
    {
        $this->post(route('vendors.store'), ['name' => 'Legok', 'barcode' => ' 8991234567890 ']);

        $this->assertSame('8991234567890', Vendor::first()->barcode);
    }

    public function test_barcode_cannot_be_shared_between_vendor_and_product(): void
    {
        Vendor::create(['name' => 'Bonang', 'barcode' => 'ABC123']);

        $this->post(route('products.store'), [
            'name' => 'Repack Sedang', 'category' => 'repack_7000', 'default_price' => 7000, 'barcode' => 'ABC123',
        ])->assertSessionHasErrors('barcode');

        $this->assertSame(0, Product::count());
    }

    public function test_barcode_with_spaces_is_rejected(): void
    {
        $this->post(route('vendors.store'), ['name' => 'Bonang', 'barcode' => 'AB 12'])
            ->assertSessionHasErrors('barcode');
    }

    public function test_product_keeps_own_barcode_on_update_and_clearing_restores_generated_code(): void
    {
        $product = Product::create(['name' => 'Kecil', 'category' => 'repack_2000', 'default_price' => 2000, 'barcode' => 'KCL-01']);

        $payload = ['name' => 'Kecil', 'category' => 'repack_2000', 'default_price' => 2000];

        $this->put(route('products.update', $product), $payload + ['barcode' => 'KCL-01'])->assertSessionHasNoErrors();
        $this->assertSame('KCL-01', $product->fresh()->barcode);

        $this->put(route('products.update', $product), $payload + ['barcode' => ''])->assertSessionHasNoErrors();
        $this->assertSame(Barcode::forProduct($product->id), $product->fresh()->barcode);
    }

    public function test_lookup_table_maps_codes_to_vendors_and_products(): void
    {
        $vendor = Vendor::create(['name' => 'Bonang']);
        $product = Product::create(['name' => 'Sedang', 'category' => 'repack_7000', 'default_price' => 7000]);

        $table = Barcode::lookupTable();

        $this->assertSame(['type' => 'vendor', 'id' => $vendor->id, 'name' => 'Bonang'], $table[$vendor->barcode]);
        $this->assertSame('repack_7000', $table[$product->barcode]['category']);
        $this->assertSame(7000.0, $table[$product->barcode]['price']);
    }

    public function test_transaction_forms_show_scan_bar_and_barcode_data(): void
    {
        $vendor = Vendor::create(['name' => 'Bonang']);
        Product::create(['name' => 'Ball', 'category' => 'ball', 'default_price' => 20000]);

        foreach (['purchases.create', 'repackings.create', 'sales.create'] as $route) {
            $this->get(route($route))
                ->assertOk()
                ->assertSee('id="scanInput"', false)
                ->assertSee($vendor->barcode);
        }
    }

    public function test_scanning_on_sales_list_opens_new_sale_with_scanned_item(): void
    {
        $product = Product::create(['name' => 'Kecil', 'category' => 'repack_2000', 'default_price' => 2000]);

        $this->get(route('sales.index'))
            ->assertOk()
            ->assertSee('id="scanInput"', false)
            ->assertSee($product->barcode);

        $this->get(route('sales.create', ['scan' => $product->barcode]))
            ->assertOk()
            ->assertSee('LyoBarcode.emit("' . $product->barcode . '")', false);
    }

    public function test_label_page_lists_all_barcodes(): void
    {
        $vendor = Vendor::create(['name' => 'Bonang']);
        $product = Product::create(['name' => 'Sedang', 'category' => 'repack_7000', 'default_price' => 7000]);

        $ball = Product::create(['name' => 'Ball Induk', 'category' => 'ball', 'default_price' => 20000]);

        $this->get(route('barcodes.index'))
            ->assertOk()
            ->assertSeeInOrder(['QR Jual', $product->barcode, 'Ball Induk (jual 1 ball)', $ball->barcode, 'QR Beli', $vendor->barcode, 'QR Packing', $vendor->barcode]);
    }
}
