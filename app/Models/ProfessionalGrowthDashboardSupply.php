<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalGrowthDashboardSupply extends Model
{
    protected $table = 'b0624_supply';

    protected $fillable = ['item_name', 'sku_code', 'pack_qty', 'next_delivery', 'preferred', 'warehouse_name'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean'];
}
