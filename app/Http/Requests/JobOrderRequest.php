<?php

namespace App\Http\Requests;

use App\Exceptions\ApiValidationException;
use Illuminate\Foundation\Http\FormRequest;

class JobOrderRequest extends FormRequest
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
            'description' => 'nullable',
            'service_id'  => 'required|array',
            'service_id.*'=> 'exists:services,id',
            'customer_id' => 'exists:customers,id',
            'location'    => 'required',
        ];
    }

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        throw new ApiValidationException($validator);
    }
}
