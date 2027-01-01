<?php

namespace Tests\Feature;

use App\Support\ProductImage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** The products of the shops drawn by code: the two basses had the photo of a guitar, and the two flutes a recorder and an oboe (2027-01-01). */
class ProductPicturesTest extends TestCase
{
    use RefreshDatabase;

    private const INSTRUMENTS = ['Bass Guitar' => ['bass', '1768298859_6.png'], 'Bass Guitar Pro' => ['basspro', '1768298859_7.png'],
        'Flute Beginner' => ['flute', '1768299817_0.png'], 'Flute Concert' => ['concertflute', '1768299817_2.png']];

    public function test_every_drawn_product_is_in_a_shop_and_has_its_drawing_for_the_shop_and_for_the_closet(): void
    {
        $drawn = (new \ReflectionClassConstant(ProductImage::class, 'DRAWN'))->getValue();
        $this->assertArrayHasKey('Bass Guitar', $drawn);

        foreach ($drawn as $name => $file) {
            $this->assertTrue(DB::table('products')->where('product_name', $name)->exists(), "No shop sells «{$name}»");
            $this->assertFileExists(public_path("images/shop/{$file}.webp"));
            $this->assertFileExists(public_path("images/closet/things/{$file}.webp"));
        }
    }

    public function test_the_basses_and_the_flutes_leave_the_photo_of_another_instrument(): void
    {
        foreach (self::INSTRUMENTS as $name => [$file, $photo]) {
            DB::table('products')->where('product_name', $name)->update(['image' => $photo]);
        }
        $own = DB::table('products')->where('product_name', 'Violin Starter')->value('id');
        DB::table('products')->where('id', $own)->update(['image' => '1768298859_8.png']);

        (require database_path('migrations/2027_01_01_100000_give_the_basses_and_flutes_their_own_picture.php'))->up();

        foreach (self::INSTRUMENTS as $name => [$file]) {
            $this->assertStringEndsWith("images/shop/{$file}.webp", ProductImage::url(DB::table('products')->where('product_name', $name)->first()));
        }
        $this->assertSame('1768298859_8.png', DB::table('products')->where('id', $own)->value('image'));
    }

    public function test_a_photo_uploaded_in_admin_goes_first(): void
    {
        DB::table('products')->where('product_name', 'Bass Guitar')->update(['image' => 'a-new-photo.png']);
        (require database_path('migrations/2027_01_01_100000_give_the_basses_and_flutes_their_own_picture.php'))->up();

        $this->assertStringEndsWith('uploads/products/a-new-photo.png', ProductImage::url(DB::table('products')->where('product_name', 'Bass Guitar')->first()));
    }
}
