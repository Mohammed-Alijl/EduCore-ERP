<?php

namespace App\Http\Requests\Admin\Cms;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCmsSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        $rules = [
            'title' => ['sometimes', 'array'],
            'title.en' => ['sometimes', 'nullable', 'string', 'max:255'],
            'title.ar' => ['sometimes', 'nullable', 'string', 'max:255'],
            'subtitle' => ['sometimes', 'array'],
            'subtitle.en' => ['sometimes', 'nullable', 'string', 'max:500'],
            'subtitle.ar' => ['sometimes', 'nullable', 'string', 'max:500'],
            'content' => ['sometimes', 'array'],
            'content.items' => ['sometimes', 'nullable', 'array'],
            'content.items.*' => ['sometimes', 'array'],
            'settings' => ['sometimes', 'array'],
            'is_visible' => ['sometimes', 'boolean'],
            'images' => ['sometimes', 'array'],
            'image_uploads' => ['sometimes', 'array'],
            'image_uploads.*' => ['sometimes', 'nullable', 'image', 'max:5120'],
        ];

        foreach (['title_en', 'title_ar', 'desc_en', 'desc_ar', 'chain_en', 'chain_ar', 'icon', 'question_en', 'question_ar', 'answer_en', 'answer_ar'] as $field) {
            $rules['content.items.*.'.$field] = ['sometimes', 'nullable', 'string'];
        }

        return $rules;
    }
}
