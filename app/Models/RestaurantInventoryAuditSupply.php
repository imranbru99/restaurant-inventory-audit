<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantInventoryAuditSupply extends Model
{
    protected $table = 'b0106_supply';

    protected $fillable = ['supplier_name', 'last_cost', 'lead_days', 'min_order', 'supply_note', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2'];
}
