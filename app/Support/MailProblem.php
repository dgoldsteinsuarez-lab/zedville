<?php

namespace App\Support;

use App\Models\MailSender;
use Throwable;

/** Why a mailbox couldn't be connected, in words a person can act on (Admin > E-mails > The mailbox). */
class MailProblem
{
    public static function text(Throwable $e, string $provider): string
    {
        $answer = $e->getMessage();
        [$name, $host] = MailSender::PROVIDERS[$provider];

        // 535: name or password refused; 534: Google asks for an app password
        if (preg_match('/\b53[45]\b/', $answer)) {
            return $provider === 'gmail'
                ? 'Gmail does not accept this address and password. It has to be an app password, the 16 letters of the steps below, not the one you log in to Gmail with.'
                : $name . ' does not accept this address and password. Check both.';
        }
        if (stripos($answer, 'could not be established') !== false || stripos($answer, 'timed out') !== false || stripos($answer, 'getaddrinfo') !== false) {
            return 'Zedville could not reach ' . $host . '. Try again in a few minutes.';
        }

        return $name . ' did not send the test message. Its answer: ' . \Illuminate\Support\Str::limit(strip_tags($answer), 200);
    }
}
