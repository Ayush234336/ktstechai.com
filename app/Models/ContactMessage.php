<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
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
        'enquiry_type',
        'course',
        'preferred_contact_mode',
        'message',
    ];
}
