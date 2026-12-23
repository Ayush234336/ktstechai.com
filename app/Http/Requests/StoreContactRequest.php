<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\SanitizesSubmissionInput;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContactRequest extends FormRequest
{
    use SanitizesSubmissionInput;

    /**
     * Allowed enquiry types shown on the Contact Us form.
     *
     * @var list<string>
     */
    public const ENQUIRY_TYPES = [
        'Training Program Enquiry',
        'Career Transformation Program',
        'Campus Training / Live Projects',
        'Corporate Training',
        'Software & IT Services',
        'General Enquiry',
    ];

    /**
     * Allowed programs and services shown on the Contact Us form.
     *
     * @var list<string>
     */
    public const PROGRAMS_AND_SERVICES = [
        'AI & Data Science',
        'Full Stack Development',
        'AI-Powered Software Testing',
        'Six Months Live Projects',
        'PHP & Laravel Development',
        'Other IT Trainings',
        'Custom Software Development',
        'Mobile App Development',
        'Cloud & DevOps Solutions',
        'Digital Marketing',
        'Not Sure / Need Guidance',
    ];

    /**
     * Allowed preferred contact modes shown on the Contact Us form.
     *
     * @var list<string>
     */
    public const CONTACT_MODES = [
        'Phone Call',
        'WhatsApp',
        'Email',
        'In-Person Visit',
    ];

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $email = $this->cleanString($this->input('email'));
        if ($email === '') {
            $email = null;
        }

        $preferredMode = $this->cleanString($this->input('preferred_contact_mode'));
        if ($preferredMode === '') {
            $preferredMode = null;
        }

        $message = $this->cleanString($this->input('message'));
        if ($message === '') {
            $message = null;
        }

        $this->merge([
            'full_name' => $this->cleanString($this->input('full_name')),
            'mobile' => $this->cleanMobile($this->input('mobile')),
            'email' => $email,
            'enquiry_type' => $this->cleanString($this->input('enquiry_type')),
            'course' => $this->cleanString($this->input('course')),
            'preferred_contact_mode' => $preferredMode,
            'message' => $message,
            'captcha' => strtoupper((string) $this->cleanString($this->input('captcha'))),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return array_merge($this->baseSubmissionRules(), [
            'email' => ['nullable', 'string', 'email:rfc', 'max:150'],
            'enquiry_type' => ['required', 'string', Rule::in(self::ENQUIRY_TYPES)],
            'course' => ['required', 'string', Rule::in(self::PROGRAMS_AND_SERVICES)],
            'preferred_contact_mode' => ['nullable', 'string', Rule::in(self::CONTACT_MODES)],
            'message' => ['nullable', 'string', 'max:1000'],
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return array_merge($this->baseSubmissionMessages(), [
            'email.email' => 'Please enter a valid email address.',
            'enquiry_type.required' => 'Please select an enquiry type.',
            'enquiry_type.in' => 'Please select a valid enquiry type.',
            'course.required' => 'Please select a program or service of interest.',
            'course.in' => 'Please select a valid program or service of interest.',
            'preferred_contact_mode.in' => 'Please select a valid preferred contact mode.',
        ]);
    }
}
