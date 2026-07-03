<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    protected $fillable = ['sale_date', 'customer_name', 'total_amount', 'payment_method', 'notes'];

    public function details(): HasMany
    {
        return $this->hasMany(SaleDetail::class);
    }
}
