<?php

namespace App\Http\Config;

use ReflectionClass;

class ValidationMessage {

  public const PHONE_ALREADY_EXISTS = 'PHONE ALREADY EXISTS';
  public const PHONE_NOT_ID = 'PHONE NOT VALID COUNTRY (INDOENSIA)';

  public static function load() {

    $reflection = new ReflectionClass(__CLASS__);

    return $reflection->getConstants();

  }

}