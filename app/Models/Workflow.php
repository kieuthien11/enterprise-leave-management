<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Workflow extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $table = 'workflows';

    protected $fillable = [
        'name',
        'description',
        'is_default',
        'department_id'
    ];

    public function department()
     {
         return $this->belongsTo(Department::class, 'department_id');
     }
}
