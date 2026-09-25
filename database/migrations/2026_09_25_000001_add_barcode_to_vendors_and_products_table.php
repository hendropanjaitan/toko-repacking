<?php

use App\Support\Barcode;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->string('barcode', 64)->nullable()->unique()->after('name');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->string('barcode', 64)->nullable()->unique()->after('name');
        });

        // Beri barcode otomatis untuk data yang sudah ada
        foreach (DB::table('vendors')->whereNull('barcode')->pluck('id') as $id) {
            DB::table('vendors')->where('id', $id)->update(['barcode' => Barcode::forVendor($id)]);
        }
        foreach (DB::table('products')->whereNull('barcode')->pluck('id') as $id) {
            DB::table('products')->where('id', $id)->update(['barcode' => Barcode::forProduct($id)]);
        }
    }

    public function down(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->dropUnique(['barcode']);
            $table->dropColumn('barcode');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique(['barcode']);
            $table->dropColumn('barcode');
        });
    }
};
