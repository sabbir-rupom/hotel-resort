<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;

class LanguageUpdateRequest extends FormRequest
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
     * @return array
     */
    public function rules()
    {
        $languageParam = $this->route('language');
        $ignoreId = is_object($languageParam) ? $languageParam->id : $languageParam;

        return [
            'name' => 'required|string|min:3',
            'native' => 'required|string',
            'code' => 'required|alpha_dash|max:10|unique:languages,code,'.$ignoreId,
            'flag' => 'nullable|image|max:1024',
        ];
    }

    public function messages()
    {
        return [
            'native' => 'Please provide language name in Native',
            'code' => 'Language code must be unique with atmost 10 characters',
            'language' => 'Please provide a valid name',
            'flag.*' => 'Please provide an image file. Allowed max size 1MB',
        ];
    }
}
