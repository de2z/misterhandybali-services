<?php

namespace App\Exceptions;

use App\Http\Traits\useResponse;
use Exception;
use Illuminate\Contracts\Validation\Validator;

class ApiValidationException extends Exception
{
  use useResponse;
  
    protected $validator;

    protected $code = 422;

    public function __construct(Validator $validator)
    {
      $this->validator = $validator;
    }

    public function render() {
      return $this->errorResponse( 
        $this->validator->errors()->first(), 
        $this->code,
        'FORM_REQUEST_INVALID' 
      );
    }

}
