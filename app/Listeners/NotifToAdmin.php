<?php

namespace App\Listeners;

use App\Events\JobCreated;
use App\Models\User;
use App\Notifications\OrderJobNotification;
use Illuminate\Support\Facades\Notification;

class NotifToAdmin
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  JobCreated  $event
     * @return void
     */
    public function handle(JobCreated $event)
    {

        $admins = User::where('role' , 'admin')->get();

        Notification::send($admins , new OrderJobNotification($event));

    }
}
