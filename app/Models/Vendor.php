<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vendor extends Model
{
    protected $fillable = ['name', 'address', 'phone', 'stock'];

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
