<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The automation of the monthly spending (App\Services\SpendingAutomation;
 * Daniel, 2026-12-22: "en Admin crearas una automatización, incluyendo para
 * cada mes un Spending, Spending 4 y Donación, diferentes ... visible para el
 * admin, y podría cambiarlo"): what a class gets each month, one row a month.
 * transfers.donation_moved_at: the last time a monthly donation went to another
 * charity, so nobody is asked twice in a month to look at another cause.
 */
return new class extends Migration {
    public function up()
    {
        if (!Schema::hasTable('class_spending_months')) {
            Schema::create('class_spending_months', function (Blueprint $table) {
                $table->id();
                $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
                $table->string('month', 7);                          // 2027-01
                $table->unsignedTinyInteger('plan');                 // which of the three plans it comes from
                $table->unsignedBigInteger('activity_id')->nullable(); // the Spending activity (High or Low), or none
                $table->string('spending4', 4)->default('low');      // low | high | none
                $table->unsignedBigInteger('npo_id')->nullable();    // a donation month: the charity it's about
                $table->dateTime('applied_at')->nullable();          // when the class got it
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
                $table->unique(['class_id', 'month']);
            });
        }
        if (!Schema::hasColumn('transfers', 'donation_moved_at')) {
            Schema::table('transfers', fn (Blueprint $table) => $table->dateTime('donation_moved_at')->nullable());
        }
    }

    public function down()
    {
        Schema::dropIfExists('class_spending_months');
        if (Schema::hasColumn('transfers', 'donation_moved_at')) {
            Schema::table('transfers', fn (Blueprint $table) => $table->dropColumn('donation_moved_at'));
        }
    }
};
