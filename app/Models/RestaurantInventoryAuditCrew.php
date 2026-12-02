<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantInventoryAuditCrew extends Model
{
    protected $table = 'b0106_crew';

    protected $fillable = ['crew_name', 'hourly_rate', 'skill_name', 'review_on', 'overtime_ok', 'emergency_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'review_on' => 'date', 'overtime_ok' => 'boolean'];
}
