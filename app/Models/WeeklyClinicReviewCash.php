<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyClinicReviewCash extends Model
{
    protected $table = 'b0310_cash';

    protected $fillable = ['reference_code', 'chase_on', 'issued_on', 'net_amount', 'tax_amount', 'paid_amount'];

    protected $casts = ['chase_on' => 'date', 'issued_on' => 'date', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
