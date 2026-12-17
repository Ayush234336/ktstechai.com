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
        $this->merge([
            'full_name' => $this->cleanString($this->input('full_name')),
            'mobile' => $this->cleanMobile($this->input('mobile')),
            'course' => $this->cleanString($this->input('course')),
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
            'source' => ['required', 'string', 'in:popup_modal,contact_page'],
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return $this->baseSubmissionMessages();
    }
}
