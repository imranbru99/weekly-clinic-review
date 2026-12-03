<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyClinicReviewCrew extends Model
{
    protected $table = 'b0310_crew';

    protected $fillable = ['phone_no', 'hours_week', 'active_crew', 'crew_note', 'language_name', 'shift_name'];

    protected $casts = ['active_crew' => 'boolean'];
}
