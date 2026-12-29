<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\SanitizesSubmissionInput;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreConsultationRequest extends FormRequest
{
    use SanitizesSubmissionInput;

    public const PROJECT_TYPES = [
        'AI Services & Intelligent Automation',
        'Custom Software & Web App Development',
        'Mobile App Development (Android / iOS)',
        'Cloud & DevOps Modernization',
        'Digital Marketing & Growth Solutions',
        'Dedicated Engineering / Technical Consultation',
        'Other / Mixed Project Scope',
    ];

    public const TIMELINES = [
        'Immediate (Within 2 Weeks)',
        '1 - 2 Months',
        '3 - 6 Months',
        'Flexible / Exploratory',
    ];

    public const BUDGET_RANGES = [
        'Under INR 1,00,000',
        'INR 1,00,000 - 3,00,000',
        'INR 3,00,000 - 7,00,000',
        'INR 7,00,000+',
        'To Be Discussed',
    ];

    /**
     * Public visitors can request project consultations.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalize user input prior to validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'full_name' => $this->cleanString($this->input('full_name')),
            'email' => mb_strtolower((string) $this->cleanString($this->input('email'))),
            'mobile' => $this->cleanMobile($this->input('mobile')),
            'organization' => $this->cleanString($this->input('organization')),
            'project_type' => $this->cleanString($this->input('project_type')),
            'project_details' => $this->cleanString($this->input('project_details')),
            'estimated_timeline' => $this->cleanString($this->input('estimated_timeline')),
            'budget_range' => $this->cleanString($this->input('budget_range')),
            'captcha' => $this->cleanString($this->input('captcha')),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'website' => ['nullable', 'max:0'],
            'full_name' => ['required', 'string', 'min:2', 'max:100', 'regex:/^[\pL\s.\'-]+$/u'],
            'email' => ['required', 'string', 'email:rfc', 'max:150'],
            'mobile' => ['required', 'string', 'regex:/^[6-9][0-9]{9}$/'],
            'organization' => ['required', 'string', 'min:2', 'max:150'],
            'project_type' => ['required', 'string', Rule::in(self::PROJECT_TYPES)],
            'project_details' => ['required', 'string', 'min:10', 'max:2500'],
            'estimated_timeline' => ['nullable', 'string', Rule::in(self::TIMELINES)],
            'budget_range' => ['nullable', 'string', Rule::in(self::BUDGET_RANGES)],
            'captcha' => ['required', 'string', 'min:4', 'max:12'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return array_merge($this->baseSubmissionMessages(), [
            'email.required' => 'Please enter your email address.',
            'organization.required' => 'Please enter your organization or company name.',
            'organization.min' => 'Please enter at least 2 characters for your organization.',
            'project_type.required' => 'Please select your project type or area of interest.',
            'project_type.in' => 'Please select a valid project type from the list.',
            'project_details.required' => 'Please briefly describe your project requirements.',
            'project_details.min' => 'Please provide at least 10 characters describing your project.',
            'estimated_timeline.in' => 'Please select a valid estimated timeline.',
            'budget_range.in' => 'Please select a valid budget range.',
        ]);
    }
}
