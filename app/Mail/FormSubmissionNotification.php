<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class FormSubmissionNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $service;
    public $rcic;

    /**
     * Create a new message instance.
     *
     * @param  array  $mailData
     * @return void
     */
    public function __construct($mailData)
    {
        $this->user = $mailData['user'] ?? null;
        $this->service = $mailData['service'] ?? null;
        $this->rcic = $mailData['rcic'] ?? null;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('New Form Submission Notification')
            ->view('emails.form_submission_admin')
            ->with([
                'user' => $this->user,
                'service' => $this->service,
                'rcic'=> $this->rcic
            ]);
    }
}
