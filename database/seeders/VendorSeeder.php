<?php

namespace Database\Seeders;

use App\Models\Vendor;
use Illuminate\Database\Seeder;

class VendorSeeder extends Seeder
{
    public function run(): void
    {
        Vendor::updateOrCreate(['name' => 'Bonang'], ['address' => '-', 'phone' => '-', 'stock' => 0]);
        Vendor::updateOrCreate(['name' => 'Gunung Sindur'], ['address' => '-', 'phone' => '-', 'stock' => 0]);
        Vendor::updateOrCreate(['name' => 'Legok'], ['address' => '-', 'phone' => '-', 'stock' => 0]);
    }
}
