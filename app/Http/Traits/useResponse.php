<?php

namespace App\Http\Traits;


trait useResponse{

  public function errorResponse($message , $status = 400) {
    return \response( [ $message , 'status' => 'error'] , $status );
  }

  public function successResponse($message , $status = 202) {
    return \response( [ $message , 'status' => 'success'] , $status );
  }

  public function dataResponse( $data , $status = 200 ) {
    return \response( $data , $status );
  }

}