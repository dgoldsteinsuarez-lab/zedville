<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Privacy, done well (Daniel, 2026-12-26): what Zedville doesn't need, it doesn't keep; the school decides who sees the
 * moods; the contract each school accepts and every "delete" or "show me everything" leave a trace.
 */
return new class extends Migration {
    public function up(): void
    {
        // off | class | tutor: App\Models\SchoolDomain::MOOD
        Schema::table('school_domains', fn (Blueprint $table) => $table->string('mood', 10)->default('class')->after('school_domain'));
        // the schools of before are Daniel's own, with invented students: "el tutor cuida de ellos y debe saber cómo se sienten"
        DB::table('school_domains')->update(['mood' => 'tutor']);

        // never asked for and always empty
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('age'));
        Schema::table('bank_accounts', fn (Blueprint $table) => $table->dropColumn(['student_dob', 'student_phone']));

        // a second copy of each mood, in the bell
        DB::table('app_notifications')->where('type', 'mood_logged')->delete();

        Schema::create('privacy_actions', function (Blueprint $table) {
            $table->id();
            $table->string('action', 20);                    // shown | deleted | expired | school | clean (its last night, one row)
            $table->unsignedBigInteger('person')->nullable(); // the account's number, which means nothing once it is deleted
            $table->unsignedBigInteger('sid')->nullable();
            $table->unsignedBigInteger('done_by')->nullable();
            $table->timestamp('created_at')->nullable();
        });

        // the contract each school signs, behind a private link: empty until then
        Schema::create('school_contracts', function (Blueprint $table) {
            $table->id();
            $table->string('token', 40)->unique();
            $table->unsignedBigInteger('school_id')->nullable()->index();
            $table->unsignedBigInteger('school_form_id')->nullable()->index();
            $table->string('language', 5);
            $table->string('school_name');
            $table->string('school_address')->nullable();
            $table->string('signer_name')->nullable();
            $table->string('signer_position')->nullable();
            $table->string('signer_email')->nullable();
            $table->string('dpo')->nullable();               // how to reach the school's data protection officer
            $table->string('version', 20)->nullable();
            $table->longText('document')->nullable();        // the text exactly as it was accepted
            $table->char('document_hash', 64)->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('ended_at')->nullable();       // the school left: it goes 3 years later
            $table->timestamps();
        });

        // who runs Zedville, for the legal pages: one row
        Schema::create('legal_details', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('address')->nullable();
            $table->string('country')->nullable();
            $table->string('tax_id')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('legal_details');
        Schema::dropIfExists('school_contracts');
        Schema::dropIfExists('privacy_actions');
        Schema::table('bank_accounts', function (Blueprint $table) {
            $table->date('student_dob')->nullable();
            $table->string('student_phone')->nullable();
        });
        Schema::table('users', fn (Blueprint $table) => $table->string('age')->nullable());
        Schema::table('school_domains', fn (Blueprint $table) => $table->dropColumn('mood'));
    }
};
