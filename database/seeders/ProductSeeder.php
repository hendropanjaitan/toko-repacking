<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::updateOrCreate(
            ['name' => 'Ball Induk'],
            ['category' => 'ball', 'description' => 'Barang induk dari vendor', 'default_price' => 20000]
        );

        Product::updateOrCreate(
            ['name' => 'Repack Ukuran Sedang'],
            ['category' => 'repack_7000', 'description' => 'Hasil repack ukuran sedang (Rp7.000)', 'default_price' => 7000]
        );

        Product::updateOrCreate(
            ['name' => 'Repack Ukuran Kecil'],
            ['category' => 'repack_2000', 'description' => 'Hasil repack ukuran kecil (Rp2.000)', 'default_price' => 2000]
        );
    }
}
