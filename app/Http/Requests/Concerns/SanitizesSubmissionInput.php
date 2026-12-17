<?php

namespace App\Http\Requests\Concerns;

trait SanitizesSubmissionInput
{
    /**
     * Strip HTML tags and ASCII control characters from string input.
     */
    protected function cleanString(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $stripped = strip_tags($value);
        $noControls = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $stripped) ?? '';

        return trim($noControls);
    }

    /**
     * Normalize 10-digit mobile number input by removing spaces and dashes.
     */
    protected function cleanMobile(?string $value): ?string
    {
        $cleaned = $this->cleanString($value);
        if ($cleaned === null) {
            return null;
        }

        return preg_replace('/[\s\-]+/', '', $cleaned) ?? '';
    }

    /**
     * Shared validation rules for enquiry and contact submissions.
     *
     * @return array<string, array<int, string>>
     */
    protected function baseSubmissionRules(): array
    {
        return [
            'full_name' => ['required', 'string', 'min:2', 'max:100', "regex:/^[\\p{L}\\s.'-]+$/u"],
            'mobile' => ['required', 'string', 'regex:/^[6-9]\\d{9}$/'],
            'course' => ['required', 'string', 'min:2', 'max:150'],
            'captcha' => ['required', 'string', 'size:5', 'alpha_num'],
            'website' => ['nullable', 'max:0'],
        ];
    }

    /**
     * Shared validation error messages for enquiry and contact submissions.
     *
     * @return array<string, string>
     */
    protected function baseSubmissionMessages(): array
    {
        return [
            'full_name.required' => 'Please enter your full name.',
            'full_name.regex' => 'Full name may only contain letters, spaces, dots, hyphens, and apostrophes.',
            'mobile.required' => 'Please enter your 10-digit mobile number.',
            'mobile.regex' => 'Please enter a valid 10-digit mobile number (e.g. 7048993705).',
            'course.required' => 'Please enter the program or course you are interested in.',
            'captcha.required' => 'Please enter the 5-character captcha code.',
            'captcha.size' => 'Captcha code must be exactly 5 characters.',
            'captcha.alpha_num' => 'Captcha code may only contain letters and numbers.',
            'website.max' => 'Invalid submission detected.',
        ];
    }
}
