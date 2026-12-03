<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalGrowthDashboardCrew extends Model
{
    protected $table = 'b0624_crew';

    protected $fillable = ['crew_name', 'station_name', 'review_on', 'crew_note', 'emergency_name', 'language_name'];

    protected $casts = ['review_on' => 'date'];
}
