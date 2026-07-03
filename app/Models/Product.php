<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = ['name', 'category', 'description', 'default_price'];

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

    public function repackingDetails(): HasMany
    {
        return $this->hasMany(RepackingDetail::class);
    }

    public function salesDetails(): HasMany
    {
        return $this->hasMany(SaleDetail::class);
    }

    public function inventoryTransactions(): HasMany
    {
        return $this->hasMany(InventoryTransaction::class);
    }
}
