<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactForm extends Mailable
{
    use Queueable, SerializesModels;

    public $name;
    public $email;
    public $phone;
    public $user_message;
    public $type;
    public $purpose;

    

    /**
     * Create a new user_message instance.
     *
     * @param string $name
     * @param string $email
     * @param string|null $phone
     * @param string $user_message
     * @param string $type
     * @param string $purpose
     * @return void
     */
    public function __construct($name, $email, $phone, $user_message, $type, $purpose)
    {
        $this->name = $name;
        $this->email = $email;
        $this->phone = $phone;
        $this->user_message = $user_message;
        $this->type = $type;
        $this->purpose = $purpose ?? null;
    }

    /**
     * Build the user_message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.contact')
            ->subject('Contact Form Submission')
            ->with([
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone,
                'user_message' => $this->user_message,
                'type' => $this->type,
                'purpose' => $this->purpose ?? null,

            ]);
    }
}
