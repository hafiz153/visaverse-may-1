<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Storage;

class PurchaseMail extends Mailable
{
    use Queueable, SerializesModels;

    public $emailData;
    public $recipientType;

    public function __construct($emailData, $recipientType)
    {
        $this->emailData = $emailData;
        $this->recipientType = $recipientType;
    }

    public function build()
    {
        $subject = $this->recipientType === 'user'
            ? 'Your Service Purchase Confirmation'
            : 'New Service Purchase Notification';

        $mail = $this->subject($subject)
            ->view('emails.purchase')
            ->with(['data' => $this->emailData]);

        // Attach documents and remove after sending
        if (!empty($this->emailData['documents'])) {
            foreach ($this->emailData['documents'] as $filePath) {
                $publicPath = public_path($filePath);
                if (file_exists($publicPath)) {
                    $mail->attach($publicPath);
                }
            }
        }

        return $mail;
    }
}
