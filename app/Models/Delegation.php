<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Delegation extends Model
{
    use HasFactory;

    protected $fillable = [
        'delegator_id', 
        'delegatee_id', 
        'valid_from', 
        'valid_to',
        'scope',
        'department_id',
        'is_active'
    ];
}
