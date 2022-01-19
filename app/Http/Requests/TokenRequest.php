<?php

namespace App\Http\Requests;

use App\Exceptions\ApiValidationException;
use App\Http\Config\ValidationMessage;
use Illuminate\Foundation\Http\FormRequest;

class TokenRequest extends FormRequest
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
        return [
            'username' => 'required|exists:users,username',
            'password' => 'required'
        ];
    }

    public function messages()
    {
        return [
            'username.exists' => ValidationMessage::USERNAME_NOT_FOUND,
        ];
    }

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
      throw new ApiValidationException( $validator );
    }
}
