<?php

namespace App\Http\Config;

class Searchable {

  public const CUSTOMERS = ['name' , 'address' , 'contacts.contact' , 'user.username'];

  public const VENDORS = ['name' , 'address' , 'contacts.contact'];

  public const JOBS = ['job_code' , 'client.name' , 'job' , 'status'];

  public const SCHEDULES = ['job.job' , 'description'];

  public const JOB_SERVICES = ['name'];

}