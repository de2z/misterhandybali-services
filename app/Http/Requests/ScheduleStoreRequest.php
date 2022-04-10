<?php

namespace App\Http\Requests;

use App\Exceptions\ApiValidationException;
use Illuminate\Foundation\Http\FormRequest;

class ScheduleStoreRequest extends FormRequest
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
            "schedule_start_date" => "required",
            "schedule_description" => "required",
            "schedule_vendors" => "required|array",
            "schedule_for"  => 'exists:jobs,code'
        ];
    }

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        throw new ApiValidationException($validator);
    }
}
