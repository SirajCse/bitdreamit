<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BlogPostRequest extends FormRequest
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
     * @return array
     */
    public function rules()
    {
        $rules= [
            'slug' => 'nullable|string|max:191',
            'image' => 'nullable|string|max:191',
            'blog_categories_id' => 'required|numeric',
            'status' => 'nullable|string|max:191',
            'feature' => 'nullable|string|max:191',
            'excerpt' => 'required|string',
            'content' => 'required|string',
            'meta_tags' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'blog_tags' => 'nullable|string',
        ];

        switch($this->method()) {
            case 'PUT':
            case 'PATCH':
                $rules['id'] = 'required|numeric';
                $rules['title'] =  'required|string|max:191|unique:blogs,title,'.$this->blog->id;
                break;
            default:
                    $rules['title'] =  'required|string|max:191|unique:blogs';

        }


        return $rules;
    }
}
