<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeavePolicy extends Model
{
    use HasFactory;

    protected $table = 'levae_policies';

    protected $fillable = [
        'leave_type_id', 
        'max_days_per_year', 
        'min_advance_days', 
        'allow_haif_day',
        'allow_carry_over', 
        'max_carray_over_days', 
        'note',
        'is_active'
    ];
}
