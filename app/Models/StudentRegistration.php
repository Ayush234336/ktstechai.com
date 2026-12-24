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
        'preferred_training_mode',
        'photo_path',
        'first_name',
        'last_name',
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
        'guardian_relationship',
        'guardian_mobile',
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
        'reference_name',
        'reference_mobile',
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
