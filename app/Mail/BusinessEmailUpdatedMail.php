<?php

namespace App\Mail;

use App\Models\Customer;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BusinessEmailUpdatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $oldEmail;

    public function __construct(Customer $user, $oldEmail)
    {
        $this->user = $user;
        $this->oldEmail = $oldEmail;
    }

    public function build()
    {
        return $this->subject('Your Archipelago Business Account Email Has Been Updated')
                    ->view('emails.business.email_updated');
    }
}
