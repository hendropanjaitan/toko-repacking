<?php

namespace App\Support;

use App\Models\Product;
use App\Models\Vendor;

class Barcode
{
    /** Kode otomatis vendor, contoh: LYOV0001 */
    public static function forVendor(int $id): string
    {
        return 'LYOV' . str_pad((string) $id, 4, '0', STR_PAD_LEFT);
    }

    /** Kode otomatis barang, contoh: LYOP0001 */
    public static function forProduct(int $id): string
    {
        return 'LYOP' . str_pad((string) $id, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Semua barcode yang terdaftar, untuk dicocokkan langsung di browser saat scan.
     *
     * @return array<string, array{type: string, id: int, name: string, category?: string, price?: float}>
     */
    public static function lookupTable(): array
    {
        $table = [];

        foreach (Vendor::whereNotNull('barcode')->get(['id', 'name', 'barcode']) as $v) {
            $table[$v->barcode] = ['type' => 'vendor', 'id' => $v->id, 'name' => $v->name];
        }
        foreach (Product::whereNotNull('barcode')->get(['id', 'name', 'barcode', 'category', 'default_price']) as $p) {
            $table[$p->barcode] = [
                'type' => 'product', 'id' => $p->id, 'name' => $p->name,
                'category' => $p->category, 'price' => (float) $p->default_price,
            ];
        }

        return $table;
    }

    /** Aturan validasi kolom barcode untuk form vendor/barang. */
    public static function rules(?Vendor $exceptVendor = null, ?Product $exceptProduct = null): array
    {
        return [
            'nullable', 'string', 'max:64', 'regex:/^[\x21-\x7E]+$/',
            function (string $attribute, mixed $value, \Closure $fail) use ($exceptVendor, $exceptProduct) {
                if (self::isTaken(trim($value), $exceptVendor, $exceptProduct)) {
                    $fail('Barcode ini sudah dipakai vendor atau barang lain.');
                }
            },
        ];
    }

    public static function messages(): array
    {
        return ['barcode.regex' => 'Barcode hanya boleh berisi huruf, angka, atau simbol tanpa spasi.'];
    }

    public static function normalize(?string $code): ?string
    {
        $code = trim((string) $code);
        return $code === '' ? null : $code;
    }

    /** Barcode harus unik di vendor DAN barang, supaya hasil scan tidak ambigu. */
    public static function isTaken(string $code, ?Vendor $exceptVendor = null, ?Product $exceptProduct = null): bool
    {
        return Vendor::where('barcode', $code)->when($exceptVendor, fn ($q) => $q->whereKeyNot($exceptVendor->id))->exists()
            || Product::where('barcode', $code)->when($exceptProduct, fn ($q) => $q->whereKeyNot($exceptProduct->id))->exists();
    }
}
