<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    /**
     * Only user-supplied fields are mass assignable; metadata and status are set server-side.
     *
     * @var list<string>
     */
    protected $fillable = [
        'full_name',
        'mobile',
        'email',
        'qualification',
        'course',
        'message',
        'source',
    ];
}
