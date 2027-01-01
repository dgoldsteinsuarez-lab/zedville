<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Four instruments of the music shop had the photo of another one: the two basses, electric guitars; the beginner's
 * flute, a wooden recorder; and the concert flute, an oboe. Without that photo they show their own drawing
 * (App\Support\ProductImage::DRAWN). A photo uploaded later in Admin goes first, as always.
 */
return new class extends Migration
{
    private const PHOTOS = [
        'Bass Guitar' => '1768298859_6.png', 'Bass Guitar Pro' => '1768298859_7.png',
        'Flute Beginner' => '1768299817_0.png', 'Flute Concert' => '1768299817_2.png',
    ];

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
