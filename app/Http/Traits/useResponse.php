<?php

namespace App\Http\Traits;


trait useResponse{

  public function errorResponse($message = null , $status = 400) {
    return \response( [ "response" => $message , 'status' => 'error'] , $status );
  }

  public function successResponse($message = null , $status = 200) {
    return \response( [ "response" => $message , 'status' => 'success'] , $status );
  }

  public function dataResponse( $data , $status = 200 ) {
    return \response( $data , $status );
  }

}