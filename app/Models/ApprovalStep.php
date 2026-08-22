<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApprovalStep extends Model
{
    use HasFactory;

    protected $fillable = [
        'leave_request_id', 
        'level', 
        'approver_id', 
        'status',
        'action_at',
        'comment'
    ];
}
