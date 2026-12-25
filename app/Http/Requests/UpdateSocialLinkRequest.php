<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\RequiredIf;

class UpdateSocialLinkRequest extends FormRequest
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
            'title' => 'required|string',
            'icon' => [
                new RequiredIf(! empty($this->icon)),
            ],
            'image' => [
                new RequiredIf(! empty($this->image)),
                'image',
            ],
            'url' => 'required|url',
            'serial' => 'integer',
        ];
    }
}
