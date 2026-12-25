<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CustomPageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return auth('admin')->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'name' => [
                'required',
                'string',
                $this->page ? 'unique:pages,name,'.$this->page->id : 'unique:pages,name',
            ],
            'title' => 'required|array',
            'title.*' => 'string',
            'body' => 'required|array',
            'body.*' => 'string',
            // 'meta_keywords' => 'array',
            // 'meta_keywords.*' => 'nullable|array',
            'image' => 'image',
        ];
    }
}
