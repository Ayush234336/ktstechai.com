<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\SanitizesSubmissionInput;
use Illuminate\Foundation\Http\FormRequest;

class StoreEnquiryRequest extends FormRequest
{
    use SanitizesSubmissionInput;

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

        $qualification = $this->cleanString($this->input('qualification'));
        if ($qualification === '') {
            $qualification = null;
        }

        $message = $this->cleanString($this->input('message'));
        if ($message === '') {
            $message = null;
        }

        $this->merge([
            'full_name' => $this->cleanString($this->input('full_name')),
            'mobile' => $this->cleanMobile($this->input('mobile')),
            'email' => $email,
            'qualification' => $qualification,
            'course' => $this->cleanString($this->input('course')),
            'message' => $message,
            'captcha' => strtoupper((string) $this->cleanString($this->input('captcha'))),
            'source' => $this->cleanString($this->input('source')) ?: 'popup_modal',
        ]);
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return array_merge($this->baseSubmissionRules(), [
            'email' => ['nullable', 'string', 'email:rfc', 'max:150'],
            'qualification' => ['nullable', 'string', 'max:100'],
            'message' => ['nullable', 'string', 'max:1000'],
            'source' => ['required', 'string', 'in:popup_modal,contact_page'],
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return array_merge($this->baseSubmissionMessages(), [
            'email.email' => 'Please enter a valid email address.',
        ]);
    }
}
