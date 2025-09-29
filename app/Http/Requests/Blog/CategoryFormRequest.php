<?php

namespace App\Http\Requests\Blog;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class CategoryFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        $categoryId = $this->route('category');

        return [
            'title' => [
                'required',
                'string',
                'max:255',
            ],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('blog_categories', 'slug')
                    ->ignore($this->isMethod('put') || $this->isMethod('patch') ? $categoryId : null),
            ],
            'parent_id' => [
                'nullable',
                'integer',
                'exists:blog_categories,id',
                function ($attribute, $value, $fail) use ($categoryId) {
                    if ($categoryId && $value == $categoryId) {
                        $fail('Category cannot be its own parent');
                    }
                },
            ],
            'description' => 'nullable|string',
        ];
    }
}
