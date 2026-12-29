<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * «Practice Football» and «Official Football» are footballs to play with one's feet, as their translations say, and
 * they had the photo of an American football (Daniel, 2026-12-29). Without that photo they show their own drawing
 * (App\Support\ProductImage::DRAWN). A photo uploaded later in Admin goes first, as always.
 */
return new class extends Migration
{
    private const PHOTOS = ['Practice Football' => '1768294363_0.png', 'Official Football' => '1768294363_1.png'];

    public function up(): void
    {
        foreach (self::PHOTOS as $name => $photo) {
            DB::table('products')->where(['product_name' => $name, 'image' => $photo])->update(['image' => null]);
        }
    }

    public function down(): void
    {
        foreach (self::PHOTOS as $name => $photo) {
            DB::table('products')->where('product_name', $name)->whereNull('image')->update(['image' => $photo]);
        }
    }
};
