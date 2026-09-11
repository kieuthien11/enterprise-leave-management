<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApprovalStep extends Model
{
    use HasFactory;

    protected $table = 'approval_steps';

    protected $fillable = [
        'leave_request_id', 
        'level', 
        'approved_by', 
        'status',
        'action_at',
        'comment'
    ];

    public function approval()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
