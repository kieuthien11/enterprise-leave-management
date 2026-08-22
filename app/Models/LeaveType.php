<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveType extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 
        'name', 
        'description', 
        'is_paid',
        'max_days', 
        'is_active', 
    ];
}
