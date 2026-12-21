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

            return $val === '' ? null : $val;
        };

        $cleanMobileNullable = function (string $key): ?string {
            $val = $this->cleanMobile($this->input($key));

            return ($val === null || $val === '') ? null : $val;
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

        $pinCode = $cleanNullable('pin_code');
        if ($pinCode !== null) {
            $pinCode = preg_replace('/\D+/', '', $pinCode) ?? '';
            $pinCode = $pinCode === '' ? null : $pinCode;
        }

        $this->merge([
            'course' => $this->cleanString($this->input('course')),
            'full_name' => $this->cleanString($this->input('full_name')),
            'date_of_birth' => $cleanNullable('date_of_birth'),
            'mobile' => $this->cleanMobile($this->input('mobile')),
            'whatsapp_number' => $cleanMobileNullable('whatsapp_number'),
            'email' => $this->cleanString($this->input('email')),
            'qualification' => $cleanNullable('qualification'),
            'specialization' => $cleanNullable('specialization'),
            'college' => $cleanNullable('college'),
            'passing_year' => $cleanNullable('passing_year'),
            'current_status' => $this->cleanString($this->input('current_status')),
            'guardian_name' => $cleanNullable('guardian_name'),
            'guardian_mobile' => $cleanMobileNullable('guardian_mobile'),
            'city' => $cleanNullable('city'),
            'state' => $cleanNullable('state'),
            'pin_code' => $pinCode,
            'address' => $cleanNullable('address'),
            'heard_about' => $sanitizedHeard,
            'heard_other' => $cleanNullable('heard_other'),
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
            'email' => ['required', 'string', 'email:rfc', 'max:150'],
            'qualification' => ['nullable', 'string', 'max:100'],
            'specialization' => ['nullable', 'string', 'max:120'],
            'college' => ['nullable', 'string', 'max:180'],
            'passing_year' => ['nullable', 'digits:4'],
            'current_status' => ['required', 'string', 'in:Student,Fresher,Working Professional'],
            'guardian_name' => ['nullable', 'string', 'max:100', "regex:/^[\\p{L}\\s.'-]+$/u"],
            'guardian_mobile' => ['nullable', 'string', 'regex:/^[6-9]\\d{9}$/'],
            'city' => ['nullable', 'string', 'max:80'],
            'state' => ['nullable', 'string', 'max:80'],
            'pin_code' => ['nullable', 'digits:6'],
            'address' => ['nullable', 'string', 'max:300'],
            'heard_about' => ['nullable', 'array', 'max:8'],
            'heard_about.*' => ['string', 'in:Friend,LinkedIn,WhatsApp,Instagram,Facebook,YouTube,Google,Other'],
            'heard_other' => ['nullable', 'string', 'max:120'],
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
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'whatsapp_number.regex' => 'WhatsApp number must be a valid 10-digit mobile number.',
            'guardian_mobile.regex' => 'Guardian contact number must be a valid 10-digit mobile number.',
            'pin_code.digits' => 'PIN code must be 6 digits.',
            'current_status.required' => 'Please select your current status.',
            'declaration.accepted' => 'Please accept the declaration to submit your registration.',
        ]);
    }
}
