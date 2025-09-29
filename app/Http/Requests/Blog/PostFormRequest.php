<?php

namespace App\Http\Requests\Blog;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PostFormRequest extends FormRequest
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
        $postId = $this->route('post');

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
                Rule::unique('blog_posts', 'slug')
                    ->ignore($this->isMethod('put') || $this->isMethod('patch') ? $postId : null),
            ],
            'category_id' => 'required|integer|exists:blog_categories,id',
            'is_published' => 'required|boolean',
            'excerpt' => 'nullable|string',
            'content_row' => 'required|string',
        ];
    }
}
