<?php

namespace App\Http\Traits;

use App\Http\Config\ValidationMessage;
use App\Models\Contact;
use App\Models\User;
use Exception;
use Illuminate\Container\Container;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Contracts\Validation\Validator as Val;
use Illuminate\Database\Eloquent\Model;
use Propaganistas\LaravelPhone\PhoneNumber;
use Illuminate\Database\QueryException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;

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

  public function validphonenumber ( $phone ) {
    return preg_match("/^\s*(?:\+?(\d{1,3}))?[-. (]*(\d{3})[-. )]*(\d{3})[-. ]*(\d{4})(?: *x(\d+))?\s*$/" , $phone);
  }

  public function requestToken( $role, Request $request, Model $roleRelated ) {
    
    $typeLogin = 'username';
    $login = null;
    
    if( $this->validphonenumber($request->login) ){
      $typeLogin = 'phone';
    }else if( filter_var($request->login , FILTER_VALIDATE_EMAIL) ) {
      $typeLogin = 'email';
    }

    switch( $typeLogin ) {

      case 'username':
        
        $login = User::
          where('username' , $request->login)
          ->where('role', $role)
          ->first();

        break;
      
      case 'phone':
        
        $login = Contact::where('contactable_type' , get_class($roleRelated))
          ->where('contact' , PhoneNumber::make($request->login , 'ID')->formatInternational())
          ->first();

        $login = $roleRelated::find($login->contactable_id)->user;
        
        break;
      
      case 'email':

        $login = Contact::where('contactable_type' , get_class($roleRelated))
          ->where('contact' , $request->login)
          ->first();

        $login = $roleRelated::find($login->contactable_id)->user;

        break;

    }
    
    if( $login === null ) return $this->errorResponse(ValidationMessage::USERNAME_NOT_FOUND , 404 , 'FORM_REQUEST_INVALID');

    if( !Hash::check( $request->password, $login->password ) ) return $this->errorResponse(ValidationMessage::PASSWORD_NOT_MATCH , 422 , 'FORM_REQUEST_INVALID');

    if( $login->tokens()->exists() ) {
      return $this->errorResponse(ValidationMessage::USER_HAS_TOKEN , 409 , 'CONFILICT_TOKEN');
    }

    $token = $login->createToken($request->device, ["{$role}_Res"])->plainTextToken;

    return $this->dataResponse([
      'token' => $token,
      'type' => 'Bearer',
      'user' => $login->customer
    ]);

  }

  public function paginate(Collection $collection , $pageSize) {

    $page = Paginator::resolveCurrentPage('page');

    $total = $collection->count();

    return self::paginator($collection->forPage($page , $pageSize)->values() , $total, $pageSize, $page , [
      'path' => Paginator::resolveCurrentPage(),
      'pageName' => 'page',
    ]);

  }

  /**
     * Create a new length-aware paginator instance.
     *
     * @param  \Illuminate\Support\Collection  $items
     * @param  int  $total
     * @param  int  $perPage
     * @param  int  $currentPage
     * @param  array  $options
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    protected static function paginator($items, $total, $perPage, $currentPage, $options)
    {
        return Container::getInstance()->makeWith(LengthAwarePaginator::class, compact(
            'items', 'total', 'perPage', 'currentPage', 'options'
        ));
    }
  
}