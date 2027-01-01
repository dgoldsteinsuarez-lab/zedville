<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * «Pasta (eggfree)», in the vegan shelf, had the picture of a whole supermarket («Vegan section») instead of the
 * pasta. It takes the picture of the other pasta, and only if it still has that one.
 */
return new class extends Migration
{
    public function up(): void
    {
        $pasta = DB::table('supermarkets')->where('product_name', 'Pasta')->whereNotNull('image')->orderBy('id')->value('image');

        if ($pasta) {
            DB::table('supermarkets')->where('product_name', 'Pasta (eggfree)')->where('image', '1769582020_55.png')->update(['image' => $pasta]);
        }
    }

    public function down(): void
    {
        // the right picture stays
    }
};
