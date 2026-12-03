<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalGrowthDashboardRecord extends Model
{
    protected $table = 'b0624_record';

    protected $fillable = ['matter_code', 'client_name', 'balance_due', 'approved_flag', 'external_ref', 'condition_note'];

    protected $casts = ['balance_due' => 'decimal:2', 'approved_flag' => 'boolean'];
}
