<?php

namespace App\Http\Controllers;

use App\Http\Traits\ControllerHelper;
use App\Http\Traits\useResponse;
use App\Models\Status;
use Illuminate\Http\Request;

class StatusController extends Controller
{
  use useResponse, ControllerHelper;

    public function store (Request $request) {

      $request->validate([
        'status' => 'required',
        'description' => 'nullable',
        'belongs_to' => 'required',
        'step' => 'required',
      ]);

      $created = Status::create($request->all());

      return $created ? $this->successResponse(null) : $this->errorResponse(null);

    }

    public function update(Request $request , Status $status) {
      return $this->modelUpdateHasChanged($status , $request);
    }
}
