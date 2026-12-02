<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantInventoryAuditCash extends Model
{
    protected $table = 'b0106_cash';

    protected $fillable = ['money_title', 'due_on', 'paid_amount', 'money_state', 'late_fee', 'approved_flag'];

    protected $casts = ['due_on' => 'date', 'paid_amount' => 'decimal:2', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
