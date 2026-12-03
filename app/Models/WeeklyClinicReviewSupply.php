<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyClinicReviewSupply extends Model
{
    protected $table = 'b0310_supply';

    protected $fillable = ['sku_code', 'last_cost', 'contact_name', 'contract_until', 'quality_ok', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2', 'contract_until' => 'date', 'quality_ok' => 'boolean'];
}
