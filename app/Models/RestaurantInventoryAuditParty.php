<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantInventoryAuditParty extends Model
{
    protected $table = 'b0106_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'guest_note', 'open_balance', 'handler_name'];

    protected $casts = ['open_balance' => 'decimal:2'];
}
