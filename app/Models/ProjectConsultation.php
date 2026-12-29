<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectConsultation extends Model
{
    /**
     * Only user-supplied fields are mass assignable; metadata and status are set server-side.
     *
     * @var list<string>
     */
    protected $fillable = [
        'full_name',
        'email',
        'mobile',
        'organization',
        'project_type',
        'project_details',
        'estimated_timeline',
        'budget_range',
    ];
}
