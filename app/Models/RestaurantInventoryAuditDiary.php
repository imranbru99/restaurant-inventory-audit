<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantInventoryAuditDiary extends Model
{
    protected $table = 'b0106_diary';

    protected $fillable = ['entry_title', 'location_name', 'entry_body', 'witness_name', 'attachment_ref', 'diary_note'];

    protected $casts = [];
}
