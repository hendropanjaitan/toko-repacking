<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RepackingDetail extends Model
{
    protected $fillable = ['repacking_id', 'product_id', 'quantity', 'unit_price'];

    public function repacking(): BelongsTo
    {
        return $this->belongsTo(Repacking::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
