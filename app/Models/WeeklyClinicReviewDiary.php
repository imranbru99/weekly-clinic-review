<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyClinicReviewDiary extends Model
{
    protected $table = 'b0310_diary';

    protected $fillable = ['witness_name', 'minutes_spent', 'happened_at', 'follow_up_on', 'entry_body', 'severity'];

    protected $casts = ['happened_at' => 'datetime', 'follow_up_on' => 'date'];
}
