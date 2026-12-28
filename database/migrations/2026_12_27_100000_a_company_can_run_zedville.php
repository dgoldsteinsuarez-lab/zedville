<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Who runs Zedville can be a company or an association, with its registration and who signs for it (Daniel, 2026-12-26: "no quiero poner mi nombre"). */
return new class extends Migration {
    public function up(): void
    {
        Schema::table('legal_details', function (Blueprint $table) {
            $table->string('kind', 10)->default('person')->after('id');   // person | company
            $table->string('registry')->nullable()->after('tax_id');
            $table->string('signer_name')->nullable()->after('registry'); // only in the contract of each school
            $table->string('signer_position')->nullable()->after('signer_name');
        });
    }

    public function down(): void
    {
        Schema::table('legal_details', fn (Blueprint $table) => $table->dropColumn(['kind', 'registry', 'signer_name', 'signer_position']));
    }
};
