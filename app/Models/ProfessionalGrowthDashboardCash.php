<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalGrowthDashboardCash extends Model
{
    protected $table = 'b0624_cash';

    protected $fillable = ['money_title', 'paid_amount', 'reference_code', 'chase_on', 'receipt_sent', 'money_note'];

    protected $casts = ['paid_amount' => 'decimal:2', 'chase_on' => 'date', 'receipt_sent' => 'boolean'];
}
