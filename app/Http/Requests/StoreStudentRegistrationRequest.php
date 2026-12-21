<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\SanitizesSubmissionInput;
use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRegistrationRequest extends FormRequest
{
    use SanitizesSubmissionInput;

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

        $this->merge([
            'course' => $this->cleanString($this->input('course')),
            'full_name' => $this->cleanString($this->input('full_name')),
            'date_of_birth' => $cleanNullable('date_of_birth'),
            'mobile' => $this->cleanMobile($this->input('mobile')),
            'whatsapp_number' => $cleanMobileNullable('whatsapp_number'),
            'secondary_mobile' => $cleanMobileNullable('secondary_mobile'),
            'email' => $this->cleanString($this->input('email')),
            'secondary_email' => $cleanNullable('secondary_email'),
            'graduation_qualification' => $this->cleanString($this->input('graduation_qualification')),
            'graduation_passout_year' => $this->cleanString($this->input('graduation_passout_year')),
            'masters_qualification' => $cleanNullable('masters_qualification'),
            'masters_passout_year' => $cleanNullable('masters_passout_year'),
            'father_name' => $this->cleanString($this->input('father_name')),
            'guardian_name' => $cleanNullable('guardian_name'),
            'guardian_mobile' => $this->cleanMobile($this->input('guardian_mobile')),
            'guardian_relationship' => $cleanNullable('guardian_relationship'),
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
            'reference_contact' => $cleanNullable('reference_contact'),
            'captcha' => strtoupper((string) $this->cleanString($this->input('captcha'))),
        ]);
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return array_merge($this->baseSubmissionRules(), [
            'photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'mimetypes:image/jpeg,image/png', 'max:2048'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'whatsapp_number' => ['nullable', 'string', 'regex:/^[6-9]\\d{9}$/'],
            'secondary_mobile' => ['nullable', 'string', 'regex:/^[6-9]\\d{9}$/'],
            'email' => ['required', 'string', 'email:rfc', 'max:150'],
            'secondary_email' => ['nullable', 'string', 'email:rfc', 'max:150'],
            'graduation_qualification' => ['required', 'string', 'max:100'],
            'graduation_passout_year' => ['required', 'string', 'max:20'],
            'masters_qualification' => ['nullable', 'string', 'max:120'],
            'masters_passout_year' => ['nullable', 'string', 'max:20'],
            'father_name' => ['required', 'string', 'min:2', 'max:100', "regex:/^[\\p{L}\\s.'-]+$/u"],
            'guardian_name' => ['nullable', 'string', 'max:100', "regex:/^[\\p{L}\\s.'-]+$/u"],
            'guardian_mobile' => ['required', 'string', 'regex:/^[6-9]\\d{9}$/'],
            'guardian_relationship' => ['nullable', 'string', 'max:60'],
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
            'reference_contact' => ['nullable', 'string', 'max:150'],
            'declaration' => ['accepted'],
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return array_merge($this->baseSubmissionMessages(), [
            'photo.mimes' => 'Student photo must be a JPG, JPEG, or PNG image.',
            'photo.mimetypes' => 'Invalid image file type. Only JPG and PNG are allowed.',
            'photo.max' => 'Student photo size must not exceed 2 MB.',
            'email.required' => 'Please enter your primary email address.',
            'email.email' => 'Please enter a valid primary email address.',
            'secondary_email.email' => 'Please enter a valid secondary email address.',
            'whatsapp_number.regex' => 'WhatsApp number must be a valid 10-digit mobile number.',
            'secondary_mobile.regex' => 'Secondary mobile number must be a valid 10-digit mobile number.',
            'graduation_qualification.required' => 'Please select your graduation qualification.',
            'graduation_passout_year.required' => 'Please select your graduation passout year.',
            'father_name.required' => 'Please enter your father\'s full name.',
            'father_name.regex' => 'Father name may only contain letters, spaces, dots, hyphens, and apostrophes.',
            'guardian_mobile.required' => 'Please enter parent / guardian contact number.',
            'guardian_mobile.regex' => 'Parent / guardian contact number must be a valid 10-digit mobile number.',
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
