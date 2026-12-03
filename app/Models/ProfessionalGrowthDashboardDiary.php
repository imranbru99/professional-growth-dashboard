<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalGrowthDashboardDiary extends Model
{
    protected $table = 'b0624_diary';

    protected $fillable = ['location_name', 'follow_up_on', 'entry_body', 'next_step', 'happened_on', 'happened_at'];

    protected $casts = ['follow_up_on' => 'date', 'happened_on' => 'date', 'happened_at' => 'datetime'];
}
