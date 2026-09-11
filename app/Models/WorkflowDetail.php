<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkflowDetail extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $table = 'workflow_details';

    protected $fillable = [
        'workflow_id',
        'position_id',
        'order_by'
    ];

    public function position()
     {
         return $this->belongsTo(Position::class, 'position_id');
     }
}
