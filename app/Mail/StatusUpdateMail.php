<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Purchase;

class StatusUpdateMail extends Mailable
{
    use Queueable, SerializesModels;

    public $purchase;
    public $status;

    /**
     * Create a new message instance.
     *
     * @param \App\Models\Purchase $purchase
     * @param string $status
     * @return void
     */
    public function __construct(Purchase $purchase, string $status)
    {
        $this->purchase = $purchase;
        $this->status = $status;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Service Status Update Notification')
                    ->view('emails.status_update');
    }
}
