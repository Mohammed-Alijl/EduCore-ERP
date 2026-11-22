<?php

namespace App\Http\Requests\Site;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContactInquiryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'inquiry_type' => ['required', Rule::in(['demo', 'general'])],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'school_name' => ['required', 'string', 'max:255'],
            'role' => ['required', Rule::in(['principal', 'administrator', 'teacher', 'finance', 'other'])],
            'message' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'inquiry_type' => __('site.contact.demo.inquiry_type'),
            'name' => __('site.contact.demo.full_name'),
            'email' => __('site.contact.demo.work_email'),
            'school_name' => __('site.contact.demo.school_name'),
            'role' => __('site.contact.demo.role'),
            'message' => __('site.contact.demo.message'),
        ];
    }
}
