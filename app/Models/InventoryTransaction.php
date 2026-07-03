<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryTransaction extends Model
{
    protected $fillable = ['product_id', 'transaction_type', 'reference_id', 'reference_type', 'quantity', 'running_balance'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
