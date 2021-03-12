<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ImageGalleryRequest extends FormRequest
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
            'title' => 'required|string|max:191',
            'image' => 'required|string',
            'status' => 'nullable|string|max:191',
            'cat_id' => 'required|numeric',
        ];

        switch($this->method()) {
            case 'PUT':
            case 'PATCH':
                $rules['id'] = 'required|numeric';
                break;
        }
        return $rules;
    }
}
