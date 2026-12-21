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
        'secondary_mobile',
        'email',
        'secondary_email',
        'graduation_qualification',
        'graduation_passout_year',
        'masters_qualification',
        'masters_passout_year',
        'qualification',
        'specialization',
        'college',
        'passing_year',
        'current_status',
        'father_name',
        'guardian_name',
        'guardian_mobile',
        'guardian_relationship',
        'current_street_address',
        'current_city',
        'current_state',
        'current_country',
        'current_pin_code',
        'permanent_street_address',
        'permanent_city',
        'permanent_state',
        'permanent_country',
        'permanent_pin_code',
        'city',
        'state',
        'pin_code',
        'address',
        'heard_about',
        'heard_other',
        'reference_contact',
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
