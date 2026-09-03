<?php

namespace Database\Seeders;

use App\Models\InventoryTransaction;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Repacking;
use App\Models\RepackingDetail;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Vendor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Memulihkan data transaksi Juli 2026 yang terhapus saat `php artisan test`
 * dijalankan terhadap database utama (trait RefreshDatabase menjalankan
 * migrate:fresh karena phpunit.xml tidak meng-override DB_CONNECTION).
 *
 * Sumber data: snapshot HTML halaman Pembelian / Repacking / Penjualan / Stok
 * yang dirender sebelum penghapusan. Angkanya sudah dicocokkan silang dengan
 * agregat dashboard dan saldo stok akhir (Ball 4, Sedang 14, Kecil 3).
 *
 * Jalankan: php artisan db:seed --class=RestoreJul2026Seeder
 * Aman dihapus setelah data terkonfirmasi benar.
 */
class RestoreJul2026Seeder extends Seeder
{
    public function run(): void
    {
        foreach (['purchases', 'repackings', 'sales', 'inventory_transactions'] as $table) {
            if (DB::table($table)->count() > 0) {
                $this->command->error("Tabel `{$table}` tidak kosong. Seeder dibatalkan agar data tidak dobel.");
                return;
            }
        }

        $this->call([UserSeeder::class, ProductSeeder::class, VendorSeeder::class]);

        $ball   = Product::where('category', 'ball')->firstOrFail();
        $sedang = Product::where('category', 'repack_7000')->firstOrFail();
        $kecil  = Product::where('category', 'repack_2000')->firstOrFail();

        $bonang = Vendor::where('name', 'Bonang')->firstOrFail();
        $gunung = Vendor::where('name', 'Gunung Sindur')->firstOrFail();

        DB::transaction(function () use ($ball, $sedang, $kecil, $bonang, $gunung) {

            // ---- Pembelian ----
            $this->purchase($bonang->id, $ball->id, '2026-07-02', 10, 13000, '2026-07-02 09:00:00');
            $this->purchase($gunung->id, $ball->id, '2026-07-02', 3, 39000, '2026-07-02 09:05:00');

            // ---- Repacking ----
            $this->repacking($bonang->id, $ball->id, '2026-07-02', 5, 0, 45, $sedang, $kecil, '2026-07-02 10:00:00');
            $this->repacking($gunung->id, $ball->id, '2026-07-02', 1, 2, 15, $sedang, $kecil, '2026-07-02 10:30:00');

            // ---- Penjualan ----
            $this->sale('2026-07-02', $kecil->id, 7,  2000, '2026-07-02 11:00:00');
            $this->sale('2026-07-02', $kecil->id, 10, 2000, '2026-07-02 11:30:00');
            $this->sale('2026-07-02', $kecil->id, 40, 2000, '2026-07-02 12:00:00');

            // ---- Repacking terakhir (03 Jul) ----
            $this->repacking($bonang->id, $ball->id, '2026-07-03', 3, 12, 0, $sedang, $kecil, '2026-07-03 09:00:00');
        });

        $this->command->info('Data Juli 2026 dipulihkan.');
    }

    private function stamp($model, string $at): void
    {
        DB::table($model->getTable())
            ->where('id', $model->id)
            ->update(['created_at' => $at, 'updated_at' => $at]);
    }

    private function inventory(int $productId, string $type, $ref, int $qty, string $at): void
    {
        $last = InventoryTransaction::where('product_id', $productId)->latest('id')->value('running_balance') ?? 0;

        $txn = InventoryTransaction::create([
            'product_id'       => $productId,
            'transaction_type' => $type,
            'reference_id'     => $ref->id,
            'reference_type'   => get_class($ref),
            'quantity'         => $qty,
            'running_balance'  => $last + $qty,
        ]);

        $this->stamp($txn, $at);
    }

    private function purchase(int $vendorId, int $productId, string $date, int $qty, int $unitPrice, string $at): void
    {
        $total = $qty * $unitPrice;

        $purchase = Purchase::create([
            'vendor_id'     => $vendorId,
            'product_id'    => $productId,
            'purchase_date' => $date,
            'quantity'      => $qty,
            'total_cost'    => $total,
            'notes'         => null,
        ]);
        $this->stamp($purchase, $at);

        $detail = PurchaseDetail::create([
            'purchase_id' => $purchase->id,
            'unit_price'  => $unitPrice,
            'quantity'    => $qty,
            'subtotal'    => $total,
        ]);
        $this->stamp($detail, $at);

        $this->inventory($productId, 'purchase', $purchase, $qty, $at);
    }

    private function repacking(int $vendorId, int $productId, string $date, int $ballQty, int $qtySedang, int $qtyKecil, Product $sedang, Product $kecil, string $at): void
    {
        $repacking = Repacking::create([
            'purchase_id'     => null,
            'vendor_id'       => $vendorId,
            'product_id'      => $productId,
            'repacking_date'  => $date,
            'ball_quantity'   => $ballQty,
            'notes'           => null,
        ]);
        $this->stamp($repacking, $at);

        foreach ([[$sedang, $qtySedang, 7000], [$kecil, $qtyKecil, 2000]] as [$product, $qty, $price]) {
            if ($qty <= 0) {
                continue;
            }

            $detail = RepackingDetail::create([
                'repacking_id' => $repacking->id,
                'product_id'   => $product->id,
                'quantity'     => $qty,
                'unit_price'   => $price,
            ]);
            $this->stamp($detail, $at);

            $this->inventory($product->id, 'repack_in', $repacking, $qty, $at);
        }

        $this->inventory($productId, 'repack_out', $repacking, -$ballQty, $at);
    }

    private function sale(string $date, int $productId, int $qty, int $unitPrice, string $at): void
    {
        $total = $qty * $unitPrice;

        $sale = Sale::create([
            'sale_date'      => $date,
            'customer_name'  => null,
            'total_amount'   => $total,
            'payment_method' => 'Tunai',
            'notes'          => null,
        ]);
        $this->stamp($sale, $at);

        $detail = SaleDetail::create([
            'sale_id'    => $sale->id,
            'product_id' => $productId,
            'quantity'   => $qty,
            'unit_price' => $unitPrice,
            'subtotal'   => $total,
        ]);
        $this->stamp($detail, $at);

        $this->inventory($productId, 'sale', $sale, -$qty, $at);
    }
}
