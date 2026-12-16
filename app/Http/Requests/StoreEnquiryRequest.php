<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEnquiryRequest extends FormRequest
{
    /**
     * Public enquiry endpoint; protected by CSRF, rate limiting, honeypot, and CAPTCHA.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Sanitize user input before validation rules execute.
     */
    protected function prepareForValidation(): void
    {
        $cleanString = static function (?string $value): ?string {
            if ($value === null) {
                return null;
            }
            $stripped = strip_tags($value);
            $noControls = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $stripped) ?? '';

            return trim($noControls);
        };

        $mobile = $cleanString($this->input('mobile'));
        if ($mobile !== null) {
            $mobile = preg_replace('/[\s\-]+/', '', $mobile) ?? '';
        }

        $email = $cleanString($this->input('email'));
        if ($email === '') {
            $email = null;
        }

        $this->merge([
            'full_name' => $cleanString($this->input('full_name')),
            'mobile' => $mobile,
            'email' => $email,
            'course' => $cleanString($this->input('course')),
            'message' => $cleanString($this->input('message')),
            'captcha' => strtoupper((string) $cleanString($this->input('captcha'))),
            'source' => $cleanString($this->input('source')) ?: 'popup_modal',
        ]);
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'min:2', 'max:100', "regex:/^[\\p{L}\\s.'-]+$/u"],
            'mobile' => ['required', 'string', 'regex:/^[6-9]\\d{9}$/'],
            'email' => ['nullable', 'string', 'email:rfc', 'max:150'],
            'course' => ['required', 'string', 'min:2', 'max:150'],
            'message' => ['nullable', 'string', 'max:1000'],
            'source' => ['required', 'string', 'in:popup_modal,contact_page'],
            'captcha' => ['required', 'string', 'size:5', 'alpha_num'],
            'website' => ['nullable', 'max:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'full_name.required' => 'Please enter your full name.',
            'full_name.regex' => 'Full name may only contain letters, spaces, dots, hyphens, and apostrophes.',
            'mobile.required' => 'Please enter your 10-digit mobile number.',
            'mobile.regex' => 'Please enter a valid 10-digit mobile number (e.g. 9876543210).',
            'email.email' => 'Please enter a valid email address.',
            'course.required' => 'Please enter the program or course you are interested in.',
            'captcha.required' => 'Please enter the 5-character captcha code.',
            'captcha.size' => 'Captcha code must be exactly 5 characters.',
            'captcha.alpha_num' => 'Captcha code may only contain letters and numbers.',
            'website.max' => 'Invalid submission detected.',
        ];
    }
}
