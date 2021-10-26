<?php

namespace App\Http\Traits;

use Illuminate\Http\Request;

trait customModelHelper {

  public function searchable( Request $request , $value = 'search' ) {

    $searchvalue = '%'.$request->{$value}.'%';
    $tableName = $this->getTable();
    $column = constant('App\Http\Config\Searchable::'.strtoupper($tableName));

    if( $request->has($value) && $searchvalue !== null ){

      $q = $this->where(function ($mainQuery) use ( $column , $searchvalue ) {
        array_map(function ( $col ) use($mainQuery, $searchvalue) {

          if( count(explode('.' , $col)) > 1 ){
            
            $relation = explode('.' , $col);
            
            $mainQuery->orWhere( function ( $ow ) use ( $relation , $searchvalue ) {
              $ow->whereHas($relation[0] , function ($relQuery) use ($relation , $searchvalue) {
                $relQuery->where(function ( $wq ) use ( $relation, $searchvalue) {
                  $wq->orWhere($relation[1] , 'like' , $searchvalue);
                }); 
               });
            });

          }else{
            $mainQuery->orWhere($col , 'like' ,$searchvalue);
          }
  
        } , $column);
      });
      
      return $q;
    
    }
    
    return $this;

  } 

  public function orderSync( $updated_at_column = 'updated_at' , $created_at_column = 'created_at' ) {
    
    return $this
      ->orderBy($updated_at_column , 'DESC')
        ->orderBy($created_at_column , 'DESC');
        
  
  }

}