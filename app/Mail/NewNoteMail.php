<?php

namespace App\Mail;

use App\Models\Note;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewNoteMail extends Mailable
{
    use Queueable, SerializesModels;

    public $note;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Note $note)
    {
        $this->note = $note;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $mail = $this->subject($this->note->user->name . ' - A new note has been added to your case')
                     ->view('emails.new_note');

        // Attach any files associated with the note
        if ($this->note->attachments) {
            foreach ($this->note->attachments as $attachment) {
                $mail->attach(storage_path('app/private/notes_attachments/' . basename($attachment['path'])), [
                    'as' => $attachment['name']
                ]);
            }
        }

        return $mail;
    }
}
