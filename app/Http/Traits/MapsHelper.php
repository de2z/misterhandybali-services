<?php

namespace App\Http\Traits;

trait MapsHelper {

  protected $distance;

  /**
   *  Find distnace using Hversine Formula
   *  @param from array latitude , longitude 
   *  @param to array latidute, longitude
   *  @return float distance 
   * 
   * */ 

  function findDistance(
    array $from,
    array $to
  ) {
    $long1 = deg2rad($from[1]);
    $long2 = deg2rad($to[1]);
    $lat1 = deg2rad($from[0]);
    $lat2 = deg2rad($to[0]);
  
    //Haversine Formula
    $dlong = $long2 - $long1;
    $dlati = $lat2 - $lat1;
  
    $val = pow(sin($dlati/2),2)+cos($lat1)*cos($lat2)*pow(sin($dlong/2),2);
  
    $res = 2 * asin(sqrt($val));
  
    $radius = 3958.756;
  
    $this->distance = ($res*$radius) ;
    
    return $this;

  }

  public function toKM() {
    $this->distance = $this->distance * 1.609344;
    return $this;
  }

  public function get($rounded = false) {
    if( $rounded ) {
      return number_format((float)$this->distance, $rounded, '.', '');
    }else{
      return $this->distance;
    }
  }


}