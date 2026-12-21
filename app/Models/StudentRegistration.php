<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentRegistration extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'course',
        'photo_path',
        'full_name',
        'date_of_birth',
        'mobile',
        'whatsapp_number',
        'email',
        'qualification',
        'specialization',
        'college',
        'passing_year',
        'current_status',
        'guardian_name',
        'guardian_mobile',
        'city',
        'state',
        'pin_code',
        'address',
        'heard_about',
        'heard_other',
        'declaration_accepted',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'declaration_accepted' => 'boolean',
        ];
    }
}
