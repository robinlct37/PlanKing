<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserSchedule extends Model
{
    protected $fillable = ['user_id','day_of_week','is_active','morning_active','afternoon_active','work_type','morning_start','morning_end','afternoon_start','afternoon_end'];
}
