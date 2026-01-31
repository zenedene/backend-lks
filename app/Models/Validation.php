<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Validation extends Model
{
    protected $fillable = [
        'job_category',
        'society_id',
        'status',
        'work_experience',
        'job_position',
        
    ];

    protected $hidden = [
'reason_accepted',
        'validator_notes'
        
        // 'validator_id',
    ]
}
