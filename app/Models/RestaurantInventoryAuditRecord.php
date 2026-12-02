<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantInventoryAuditRecord extends Model
{
    protected $table = 'b0106_record';

    protected $fillable = ['sku_code', 'bin_code', 'on_hand', 'barcode_value', 'balance_due', 'source_name'];

    protected $casts = ['balance_due' => 'decimal:2'];
}
