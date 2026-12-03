<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyClinicReviewRecord extends Model
{
    protected $table = 'b0310_record';

    protected $fillable = ['chart_no', 'clinician_name', 'fee_amount', 'owner_name', 'tax_amount', 'external_ref'];

    protected $casts = ['fee_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
