<?php

namespace App\Http\Requests\Settings;

use App\Traits\ResponseJSON;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class LanguageStoreRequest extends FormRequest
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
        return [
            'name' => 'required|string|min:3',
            'native' => 'required|string',
            'code' => 'required|max:10|unique:languages,code',
            'flag' => 'required|image|max:1024',
        ];
    }

    public function messages()
    {
        return [
            'native' => 'Please provide language name in Native',
            'code' => 'Language code must be unique with atmost 10 characters',
            'language' => 'Please provide a valid name',
            'flag' => 'Please provide an image file. Allowed max size 1MB',
        ];
    }

    // use ResponseJSON;

    // /**
    //  * Handle a failed validation attempt.
    //  *
    //  * @param  \Illuminate\Contracts\Validation\Validator  $validator
    //  * @return void
    //  *
    //  * @throws HttpResponseException
    //  */
    // public function failedValidation(Validator $validator)
    // {

    //     $response = $this->message(
    //         $validator->errors()->first()
    //     )->response();

    //     throw new HttpResponseException($response);
    // }
}
