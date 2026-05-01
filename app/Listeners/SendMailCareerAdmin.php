<?php

namespace App\Listeners;

use Mail;
use App\Events\ApplyCareer;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendMailCareerAdmin
{
    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle(ApplyCareer $event)
    {
    }
}
