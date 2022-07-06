<?php

namespace App\Http\Requests;

use App\Exceptions\ApiValidationException;
use App\Http\Config\ValidationMessage;
use Illuminate\Foundation\Http\FormRequest;
use Propaganistas\LaravelPhone\PhoneNumber;

class VendorUpdateRequest extends FormRequest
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
            'vendor_name' => 'required',
            'vendor_phone' => 'required|phone:ID',
            'vendor_email' => 'required',
            'vendor_services' => 'nullable|array',
            'vendor_address' => 'nullable'
        ];
    }

    public function messages()
    {
      return [
        'vendor_phone.phone' => ValidationMessage::PHONE_NOT_ID,
        'vendor_phone.unique' => ValidationMessage::PHONE_ALREADY_EXISTS,
      ];
    }

    protected function prepareForValidation()
    {
      $this->merge(['vendor_phone' => PhoneNumber::make( $this->vendor_phone , 'ID')->formatInternational() ]);
    }

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
      throw new ApiValidationException( $validator );
    }
}
