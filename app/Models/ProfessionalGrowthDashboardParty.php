<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalGrowthDashboardParty extends Model
{
    protected $table = 'b0624_party';

    protected $fillable = ['account_name', 'contact_name', 'reference_code', 'location_name', 'money_amount', 'handler_name'];

    protected $casts = ['money_amount' => 'decimal:2'];
}
