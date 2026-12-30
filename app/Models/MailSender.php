<?php

namespace App\Models;

use App\Mail\SenderTest;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

/**
 * The mailbox Zedville's own e-mails go out from: so far only the link to choose a new password (Daniel, 2026-12-26).
 * The Super Admin connects it in Admin > E-mails > The mailbox; its password is kept encrypted and never shown. Until then
 * Zedville sends no e-mails, and a student who has forgotten the password asks the tutor (App\Models\PasswordHelp).
 */
class MailSender extends Model
{
    /** provider => [name, server, port] */
    public const PROVIDERS = [
        'gmail' => ['Gmail', 'smtp.gmail.com', 587],
        'hostinger' => ['Hostinger', 'smtp.hostinger.com', 465],
    ];

    /** Addresses nobody can write to: the ones Zedville makes up for a school without its own (App\Services\SchoolSetup), and test ones. */
    private const NO_MAILBOX = ['.zedville.com', '.example', '.test', '.invalid', '.localhost'];

    protected $fillable = ['provider', 'address', 'password', 'updated_by'];

    protected $hidden = ['password'];

    protected $casts = ['password' => 'encrypted'];

    /** The mailbox that is connected, or null. */
    public static function connected(): ?self
    {
        $sender = self::first();
        try {
            return $sender && $sender->password ? $sender : null;
        } catch (DecryptException $e) {
            return null; // saved with another APP_KEY: to be connected again
        }
    }

    /**
     * Whether an e-mail can get to this address - and may. Google gives no data processing contract for a personal Gmail,
     * so from one Zedville only writes to schools that have signed none, which are tests (Daniel, 2026-12-26).
     */
    public static function reaches(string $address, ?User $person = null): bool
    {
        $sender = self::connected();

        return $sender && !Str::endsWith(Str::lower($address), self::NO_MAILBOX)
            && !($sender->isPersonal() && $person && SchoolContract::signedBy((int) $person->sid));
    }

    /** An address at Gmail itself, not at one's own domain. */
    public static function personal(string $address): bool
    {
        return Str::endsWith(Str::lower($address), ['@gmail.com', '@googlemail.com']);
    }

    public function isPersonal(): bool
    {
        return self::personal($this->address);
    }

    /** The name of its mailer, ready to be used in this request. */
    public function mailer(): string
    {
        [, $host, $port] = self::PROVIDERS[$this->provider];
        config(['mail.mailers.zedville' => [
            'transport' => 'smtp', 'host' => $host, 'port' => $port, 'encryption' => 'tls',
            'username' => $this->address, 'password' => $this->password, 'timeout' => 12,
        ]]);

        return 'zedville';
    }

    /** Sends a message to the mailbox itself; throws what the server answers when it refuses. */
    public function test(): void
    {
        Mail::mailer($this->mailer())->to($this->address)->send(new SenderTest($this->address));
    }
}
