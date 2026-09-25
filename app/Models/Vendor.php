<?php

namespace App\Models;

use App\Support\Barcode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vendor extends Model
{
    protected $fillable = ['name', 'barcode', 'address', 'phone', 'stock'];

    protected static function booted(): void
    {
        // Barcode dikosongkan saat input -> buat kode otomatis
        static::created(function (self $vendor) {
            if (! $vendor->barcode) {
                $vendor->updateQuietly(['barcode' => Barcode::forVendor($vendor->id)]);
            }
        });
    }

    public function repackConfigs(): HasMany
    {
        return $this->hasMany(VendorRepackConfig::class);
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    public function repackings(): HasMany
    {
        return $this->hasMany(Repacking::class);
    }
}
