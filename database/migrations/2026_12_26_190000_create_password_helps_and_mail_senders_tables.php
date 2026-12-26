<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A forgotten password without work for the school (Daniel, 2026-12-26): the mailbox Zedville sends the link from
 * (App\Models\MailSender), and the students who wait for their tutor to let them in (App\Models\PasswordHelp).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mail_senders', function (Blueprint $table) {
            $table->id();
            $table->string('provider', 20);
            $table->string('address');
            $table->text('password'); // encrypted
            $table->foreignId('updated_by')->nullable();
            $table->timestamps();
        });

        Schema::create('password_helps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->index();
            $table->unsignedTinyInteger('number');
            $table->char('secret', 64); // a hash: only the student's browser has the secret itself
            $table->foreignId('approved_by')->nullable();
            $table->dateTime('approved_at')->nullable();
            $table->dateTime('refused_at')->nullable();
            $table->dateTime('used_at')->nullable();
            $table->dateTime('expires_at')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('password_helps');
        Schema::dropIfExists('mail_senders');
    }
};
