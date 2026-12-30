<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Daniel, 2026-12-30: "can I have, for example, 5 different superadmin, and each admin would handle about 20 school. If this
 * superadmin enters, he will only see his schools. Myself, I would be the super super admin". Role 1 is now the Owner (App\Models\User),
 * so the account that ran everything goes on running everything; a Super Admin is role 5, with the schools that say so here. When
 * they promised to keep the students' data secret is kept too: the contract with the schools asks it (clause 7.4 (b)).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_domains', function (Blueprint $table) {
            // null: the Owner looks after it
            $table->unsignedBigInteger('super_admin_id')->nullable()->index();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('promised_at')->nullable();
        });

        // an account made without a role was a 0, which opened the whole Admin: now it is a student's, and a 0 opens nothing
        DB::statement("ALTER TABLE users ALTER COLUMN role SET DEFAULT '4'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE users ALTER COLUMN role SET DEFAULT '0'");
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('promised_at');
        });
        Schema::table('school_domains', function (Blueprint $table) {
            $table->dropIndex(['super_admin_id']);
            $table->dropColumn('super_admin_id');
        });
    }
};
