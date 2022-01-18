<?php

namespace App\Http\Traits;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Contracts\Validation\Validator as Val;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;

trait ControllerHelper {

  public function validationRequest( $request , $requestOptions = [] ): Val {
    
    $validation = Validator::make( 
      $request->all(), 
      ...$requestOptions
    );

    return $validation;

  }

  public function modelUpdateHasChanged( Model $model , $request ) {
    
    array_map( function ($key , $val) use ($model , $request) {
      if( in_array($key , array_keys($request->all())) ){
        $model->{$key}  = $val;
      }
    } , array_keys($request->all()) ,$request->all() );

    $model->save();
    
    if( $model->wasChanged() ) {
      return response('Update Successfully !' , 200);
    }else{
      return response('Nothing Changed' , 202);
    }

    return response('Server Error !' , 500);

  }

  public function couldDeleteWithForeign( Model $model , $success ,$error = null ) {

    try {

      $model->delete();

      return $success();

    }catch(QueryException $qE){
      
      if( in_array( $qE->getCode() , [23000 , 23503]) ) return \response(['message' => $qE->getMessage() ] , 502);
      
      return $error($qE);

    }

  }

  public function wrapperForeignTableValid( $query , $success , $error = null ) {
    
    DB::beginTransaction();

    try {

      $query();

      return $success();

    }catch( QueryException $qE ) {
      
      DB::rollBack();

      if( in_array( $qE->getCode() , [23000 , 23503]) ) return \response(['message' => $qE->getMessage() ] , 502);
      
      return $error($qE);

    }

  }

  public function wrapperTransaction(
    Request $request, 
    $validationsRequest,
    $query = [ 'success' , 'error' , 'query' ]
  ){

    if( $validationsRequest !== null ){
      $validation = Validator::make( 
        $request->all(), 
        ...$validationsRequest
      );
  
      if( $validation->fails() ) {
        return \response([
          'message' => 'Validation errors !',
          'errors' => $validation->getMessageBag(),
        ] , 400);
      }
    }
    

    DB::beginTransaction();

    try {

      $query['query']();

      DB::commit();

      return $query['success']( $request );

    }catch ( Exception $e ) {

      DB::rollBack();

      return $query['error']($e) ?? \response($e->getMessage());

    }

  }

  public function validphonenumber ( $phone ) {
    return preg_match("/^\s*(?:\+?(\d{1,3}))?[-. (]*(\d{3})[-. )]*(\d{3})[-. ]*(\d{4})(?: *x(\d+))?\s*$/" , $phone);
  }


}