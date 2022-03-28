<?php

namespace App\Http\Requests;

use App\Exceptions\ApiValidationException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CustomerLoginRequest extends FormRequest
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
            'user'      => 'required',
            'password'  => 'required',
            'device_name'=> 'required',
        ];
    }

    
    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
      throw new ApiValidationException( $validator );
    }
}
