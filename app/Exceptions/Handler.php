<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    public function render($request, Throwable $e)
    {
      
      if( ($e instanceof \Illuminate\Session\TokenMismatchException ) ) {
        return response([ 'session' => 'Session invalid' , $e->getCode() ] , 410);
      }

      return parent::render( $request , $e );

    }

    protected function unauthenticated($request, AuthenticationException $exception) {
      return response()->json(['error' => 'Unauthenticated.'], 401);
    }
    
}
