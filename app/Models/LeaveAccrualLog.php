<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveAccrualLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'leave_type_id', 
        'year', 
        'month',
        'credit_days', 
        'debit_days', 
        'balance_after', 
        'reason',
    ];

    // Quan hệ với User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class, 'leave_type_id');
    }
}
