<?php

namespace App\Http\Traits;


trait useResponse{

  public function errorResponse($message = null , $code = null , $status = null) {
    return \response()->json( [ "response" => $message , 'status' => $status ?: "error"] , $code ?: 400 );
  }

  public function successResponse($message = null , $code = null , $status = null) {
    return \response()->json( [ "response" => $message , 'status' => $status ?: "success" ] , $code ?: 200 );
  }

  public function dataResponse( $data , $code = 200 ) {
    return \response()->json( $data , $code );
  }

}