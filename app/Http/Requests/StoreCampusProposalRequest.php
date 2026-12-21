<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\SanitizesSubmissionInput;
use Illuminate\Foundation\Http\FormRequest;

class StoreCampusProposalRequest extends FormRequest
{
    use SanitizesSubmissionInput;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $studentCount = $this->cleanString($this->input('student_count'));
        if ($studentCount === '') {
            $studentCount = null;
        }

        $this->merge([
            'full_name' => $this->cleanString($this->input('full_name')),
            'email' => $this->cleanString($this->input('email')),
            'mobile' => $this->cleanMobile($this->input('mobile')),
            'college' => $this->cleanString($this->input('college')),
            'current_status' => $this->cleanString($this->input('current_status')),
            'course' => $this->cleanString($this->input('program') ?? $this->input('course')),
            'student_count' => $studentCount,
            'captcha' => strtoupper((string) $this->cleanString($this->input('captcha'))),
        ]);
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return array_merge($this->baseSubmissionRules(), [
            'email' => ['required', 'string', 'email:rfc', 'max:150'],
            'college' => ['required', 'string', 'min:2', 'max:180'],
            'current_status' => ['required', 'string', 'in:Student,Fresher,Working Professional,Faculty / TPO'],
            'student_count' => ['nullable', 'string', 'max:60'],
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return array_merge($this->baseSubmissionMessages(), [
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'college.required' => 'Please enter your college or university name.',
            'current_status.required' => 'Please select your current status.',
        ]);
    }
}
