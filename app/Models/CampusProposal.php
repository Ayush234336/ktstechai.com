<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampusProposal extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'full_name',
        'email',
        'mobile',
        'college',
        'current_status',
        'program',
        'student_count',
    ];
}
