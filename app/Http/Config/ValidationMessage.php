<?php

namespace App\Http\Config;

use ReflectionClass;

class ValidationMessage {

  // Validation message for phone
  public const PHONE_ALREADY_EXISTS = 'PHONE ALREADY EXISTS';
  public const PHONE_NOT_ID = 'PHONE NOT VALID COUNTRY (INDOENSIA)';
  
  // Validation message for authenthicated
  public const USERNAME_NOT_FOUND = 'USERNAME NOT FOUND';
  public const USER_NOT_ADMIN = 'USER IS NOT ADMIN';
  public const PASSWORD_NOT_MATCH = 'PASSWORD_NOT_MATCH';
  public const USER_NOT_CUSTOMER = 'USER IS NOT CUSTOMER';
  public const USER_NOT_VENDOR = 'USER IS NOT VENDOR';
  public const USER_HAS_TOKEN = 'USER IS ALREADY HAVE TOKEN';

  // more validations
  public const EMAIL_ALREADY_USED = 'EMAIL ALREADY USED BY ANOTHER USER';

  public static function load() {

    $reflection = new ReflectionClass(__CLASS__);

    return $reflection->getConstants();

  }

}