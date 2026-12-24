<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\SanitizesSubmissionInput;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudentRegistrationRequest extends FormRequest
{
    use SanitizesSubmissionInput;

    /**
     * Allowed guardian relationships shown on the Career Transformation registration form.
     *
     * @var list<string>
     */
    public const RELATIONSHIPS = [
        'Father',
        'Mother',
        'Brother',
        'Sister',
        'Spouse',
        'Uncle',
        'Aunt',
        'Other',
    ];

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $cleanNullable = function (string $key): ?string {
            $val = $this->cleanString($this->input($key));

            return ($val === null || $val === '') ? null : $val;
        };

        $cleanMobileNullable = function (string $key): ?string {
            $val = $this->cleanMobile($this->input($key));

            return ($val === null || $val === '') ? null : $val;
        };

        $cleanDigits = function (string $key): ?string {
            $val = $this->cleanString($this->input($key));
            if ($val === null || $val === '') {
                return null;
            }
            $digits = preg_replace('/\D+/', '', $val) ?? '';

            return $digits === '' ? null : $digits;
        };

        $heardAbout = $this->input('heard_about');
        $sanitizedHeard = [];
        if (is_array($heardAbout)) {
            foreach ($heardAbout as $item) {
                if (is_string($item)) {
                    $clean = $this->cleanString($item);
                    if ($clean !== null && $clean !== '') {
                        $sanitizedHeard[] = $clean;
                    }
                }
            }
        }

        $firstName = $this->cleanString($this->input('first_name'));
        $lastName = $this->cleanString($this->input('last_name'));

        $this->merge([
            'course' => $this->cleanString($this->input('course')),
            'preferred_training_mode' => $this->cleanString($this->input('preferred_training_mode')),
            'first_name' => $firstName,
            'last_name' => $lastName,
            'date_of_birth' => $cleanNullable('date_of_birth'),
            'mobile' => $this->cleanMobile($this->input('mobile')),
            'whatsapp_number' => $cleanMobileNullable('whatsapp_number'),
            'email' => mb_strtolower((string) $this->cleanString($this->input('email'))),
            'qualification' => $cleanNullable('qualification'),
            'specialization' => $cleanNullable('specialization'),
            'college' => $cleanNullable('college'),
            'passing_year' => $cleanNullable('passing_year'),
            'current_status' => $this->cleanString($this->input('current_status')),
            'guardian_name' => $cleanNullable('guardian_name'),
            'guardian_relationship' => $cleanNullable('guardian_relationship'),
            'guardian_mobile' => $cleanMobileNullable('guardian_mobile'),
            'current_street_address' => $this->cleanString($this->input('current_street_address')),
            'current_city' => $this->cleanString($this->input('current_city')),
            'current_state' => $this->cleanString($this->input('current_state')),
            'current_country' => $this->cleanString($this->input('current_country')),
            'current_pin_code' => $cleanDigits('current_pin_code'),
            'permanent_street_address' => $this->cleanString($this->input('permanent_street_address')),
            'permanent_city' => $this->cleanString($this->input('permanent_city')),
            'permanent_state' => $this->cleanString($this->input('permanent_state')),
            'permanent_country' => $this->cleanString($this->input('permanent_country')),
            'permanent_pin_code' => $cleanDigits('permanent_pin_code'),
            'heard_about' => $sanitizedHeard,
            'heard_other' => $cleanNullable('heard_other'),
            'reference_name' => $cleanNullable('reference_name'),
            'reference_mobile' => $cleanMobileNullable('reference_mobile'),
            'captcha' => strtoupper((string) $this->cleanString($this->input('captcha'))),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'course' => ['required', 'string', 'min:2', 'max:150'],
            'preferred_training_mode' => ['required', 'string', 'max:80'],
            'first_name' => ['required', 'string', 'min:2', 'max:60', "regex:/^[\\p{L}\\s.'-]+$/u"],
            'last_name' => ['required', 'string', 'min:1', 'max:60', "regex:/^[\\p{L}\\s.'-]+$/u"],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'mobile' => ['required', 'string', 'regex:/^[6-9]\\d{9}$/'],
            'whatsapp_number' => ['nullable', 'string', 'regex:/^[6-9]\\d{9}$/'],
            'email' => ['required', 'string', 'email:rfc', 'max:150'],
            'qualification' => ['required', 'string', 'max:100'],
            'specialization' => ['required', 'string', 'min:2', 'max:120'],
            'college' => ['required', 'string', 'min:2', 'max:180'],
            'passing_year' => ['required', 'string', 'max:20'],
            'current_status' => ['required', 'string', 'in:Student,Fresher,Working Professional'],
            'guardian_name' => ['required', 'string', 'min:2', 'max:100', "regex:/^[\\p{L}\\s.'-]+$/u"],
            'guardian_relationship' => ['required', 'string', Rule::in(self::RELATIONSHIPS)],
            'guardian_mobile' => ['required', 'string', 'regex:/^[6-9]\\d{9}$/'],
            'current_street_address' => ['required', 'string', 'min:3', 'max:300'],
            'current_city' => ['required', 'string', 'max:80'],
            'current_state' => ['required', 'string', 'max:80'],
            'current_country' => ['required', 'string', 'max:80'],
            'current_pin_code' => ['required', 'digits:6'],
            'permanent_street_address' => ['required', 'string', 'min:3', 'max:300'],
            'permanent_city' => ['required', 'string', 'max:80'],
            'permanent_state' => ['required', 'string', 'max:80'],
            'permanent_country' => ['required', 'string', 'max:80'],
            'permanent_pin_code' => ['required', 'digits:6'],
            'heard_about' => ['nullable', 'array', 'max:9'],
            'heard_about.*' => ['string', 'in:Friend,Old Candidate,LinkedIn,WhatsApp,Instagram,Facebook,YouTube,Google,Other'],
            'heard_other' => ['nullable', 'string', 'max:120'],
            'reference_name' => ['nullable', 'string', 'max:100', "regex:/^[\\p{L}\\s.'-]+$/u"],
            'reference_mobile' => ['nullable', 'string', 'regex:/^[6-9]\\d{9}$/'],
            'declaration' => ['accepted'],
            'captcha' => ['required', 'string', 'size:5', 'alpha_num'],
            'website' => ['nullable', 'max:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return array_merge($this->baseSubmissionMessages(), [
            'course.required' => 'Please select a program or course of interest.',
            'preferred_training_mode.required' => 'Please select your preferred training mode.',
            'first_name.required' => 'Please enter your first name.',
            'first_name.regex' => 'First name may only contain letters, spaces, dots, hyphens, and apostrophes.',
            'last_name.required' => 'Please enter your last name.',
            'last_name.regex' => 'Last name may only contain letters, spaces, dots, hyphens, and apostrophes.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'whatsapp_number.regex' => 'WhatsApp number must be a valid 10-digit mobile number.',
            'qualification.required' => 'Please select your highest qualification.',
            'specialization.required' => 'Please enter your specialization or branch.',
            'college.required' => 'Please enter your college or university name.',
            'passing_year.required' => 'Please select your passing year.',
            'current_status.required' => 'Please select your current status.',
            'guardian_name.required' => 'Please enter parent / guardian name.',
            'guardian_name.regex' => 'Parent / guardian name may only contain letters, spaces, dots, hyphens, and apostrophes.',
            'guardian_relationship.required' => 'Please select parent / guardian relationship.',
            'guardian_relationship.in' => 'Please select a valid parent / guardian relationship.',
            'guardian_mobile.required' => 'Please enter parent / guardian contact number.',
            'guardian_mobile.regex' => 'Guardian contact number must be a valid 10-digit mobile number.',
            'reference_name.regex' => 'Reference name may only contain letters, spaces, dots, hyphens, and apostrophes.',
            'reference_mobile.regex' => 'Reference mobile number must be a valid 10-digit mobile number.',
            'current_street_address.required' => 'Please enter your current street address.',
            'current_city.required' => 'Please enter your current city.',
            'current_state.required' => 'Please select your current state.',
            'current_country.required' => 'Please select your current country.',
            'current_pin_code.required' => 'Please enter your current PIN code.',
            'current_pin_code.digits' => 'Current PIN code must be 6 digits.',
            'permanent_street_address.required' => 'Please enter your permanent street address.',
            'permanent_city.required' => 'Please enter your permanent city.',
            'permanent_state.required' => 'Please select your permanent state.',
            'permanent_country.required' => 'Please select your permanent country.',
            'permanent_pin_code.required' => 'Please enter your permanent PIN code.',
            'permanent_pin_code.digits' => 'Permanent PIN code must be 6 digits.',
            'declaration.accepted' => 'Please accept the declaration to submit your registration.',
        ]);
    }
}
