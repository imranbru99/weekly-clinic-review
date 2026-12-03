<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyClinicReviewParty extends Model
{
    protected $table = 'b0310_party';

    protected $fillable = ['patient_name', 'chart_no', 'visit_count', 'balance_due', 'approved_flag', 'sequence_no'];

    protected $casts = ['balance_due' => 'decimal:2', 'approved_flag' => 'boolean'];
}
