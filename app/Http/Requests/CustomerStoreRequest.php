<?php

namespace App\Http\Requests;

use App\Exceptions\ApiValidationException;
use App\Http\Config\ValidationMessage;
use Illuminate\Foundation\Http\FormRequest;
use Propaganistas\LaravelPhone\PhoneNumber;

class CustomerStoreRequest extends FormRequest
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
          'name'      => 'required',
          'email'     => 'required|email',
          'phone'     => 'required|phone:ID|unique:customers,phone',
          'password'  => 'required',
        ];
    }

    public function messages()
    {
      return [
        'phone.phone' => ValidationMessage::PHONE_NOT_ID,
        'phone.unique' => ValidationMessage::PHONE_ALREADY_EXISTS,
      ];
    }

    protected function prepareForValidation()
    {
      $this->merge(['phone' => PhoneNumber::make( $this->phone , 'ID')->formatInternational() ]);
    }
    
    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
      throw new ApiValidationException( $validator );
    }
}
