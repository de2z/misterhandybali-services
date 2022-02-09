<?php

namespace App\Http\Config;

abstract class StatusTimeline {

  // vendor
  public const VENDOR_REGISTER = [
    'status_id' => 1,
    'description' => 'Vendor is registred, to become part of company',
  ];
  public const VENDOR_ACTIVE = [
    'status_id' => 2,
    'description' => 'Vendor is ready for works', 
  ];
  public const VENDOR_DEACTIVE = [
    'status_id' => 3,
    'description' => 'Vendor is not active or deleted',
  ];

  // payment
  public const PAYMENT_PENDING = [
    'status_id' => 4,
    'description' => 'Waiting for payment',
  ];

  public const PAYMENT_CANCEL = [
    'status_id' => 5,
    'description' => 'Payment is canceled'
  ];
  public const PAYMENT_SUCCESS = [
    'status_id' => 6,
    'description' => 'Payment is successfully'
  ];
  public const PAYMENT_EXPIRED = [
    'status_id' => 7,
    'description' => 'Payment is past due'
  ];

  // job
  public const JOB_ANALYSIS = [
    'status_id' => 8,
    'description' => 'Job will be analayzed by admin'
  ];
  public const JOB_DENIED = [
    'status_id' => 9,
    'description' => 'Job is denied by admin'
  ];
  public const JOB_SCHEDULING = [
    'status' => 10,
    'description' => 'Admin create schedule for the job'
  ];
  public const JOB_PAYMENT = [
    'status_id' => 11,
    'description' => 'Job in payment status'
  ];
  public const JOB_PROGRESS = [
    'status_id' => 12,
    'description' => 'Job in progress'
  ];
  public const JOB_DONE = [
    'status_id' => 13,
    'description' => 'Job is done'
  ];
  
  

}