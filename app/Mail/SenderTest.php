<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

/** The message a mailbox gets when it is connected (App\Models\MailSender::test). */
class SenderTest extends Mailable
{
    public function __construct(public string $address)
    {
    }

    public function build()
    {
        return $this->from($this->address, 'Zedville')->subject('Zedville can send e-mails now')
            ->view(['emails.sender-test', 'emails.sender-test-text']);
    }
}
