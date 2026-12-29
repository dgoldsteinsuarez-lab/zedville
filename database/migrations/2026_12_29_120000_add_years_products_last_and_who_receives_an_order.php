<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The closet (Daniel, 2026-12-29: «añade el armario, para que vean si tienen un producto duradero»). It had always
 * been empty: it looked for products marked as durable and no product was.
 *
 * products.lasts_years: how many years a product lasts in normal use; 3 or more = a durable good, and it stays in the
 * closet (App\Services\Wardrobe). Taken from the tables insurers and governments use for household goods - Canada's
 * National Joint Council (directive 110, depreciation table), United Policyholders (depreciation schedule) - and, for
 * phones, tablets and computers, from the European Environment Agency (2023) and ECOS. A cheap version lasts less than
 * a good one of the same thing.
 *
 * orders.ship_to and recipient_id: who the order is for. The shop always asked it («Gift to a classmate», «Donate to
 * an NPO») and never sent the answer, so a present stayed with whoever paid for it.
 */
return new class extends Migration
{
    private const YEARS = [
        // The Basics Co. and BeU - BeLuxury
        'Shirt' => 2, 'Trousers' => 2, 'Shoes' => 1, 'Sweater' => 3, 'Jacket' => 4, 'Socks' => 2,
        'Fashion t-shirt' => 3, 'Fashion Trousers' => 3, 'Quality Shoes' => 3, 'Nice Sweater' => 5, 'Quality Jacket' => 10, 'Premium Socks' => 2,
        // Accessories
        'Sunglasses' => 10, 'Handbag' => 5, 'School Backpack' => 3, 'Fashion Backpack' => 5, 'Watch' => 10, 'Eyeglasses' => 3, 'Hats' => 5,
        // Tech Hub
        'Take it Easy Phone' => 3, 'Never give Up Phone' => 5, 'Only me Phone' => 5, 'Laptop Standard' => 5, 'Laptop Elite' => 7, 'Tablet Premium' => 6,
        'Printer' => 5, 'Desk Lamp' => 15, 'Phone Charger' => 3, 'Laptop Charger' => 5, 'Bluetooth Headphones' => 5,
        // BeSpirit - Sport Shop
        'Basic Soccer Shoes' => 1, 'Professional Soccer Shoes' => 2, 'Recreational Basketball' => 3, 'Competition Basketball' => 5, 'Standard Volleyball' => 3,
        'Tournament Volleyball' => 5, 'Practice Football' => 3, 'Official Football' => 5, 'Beginner Tennis Racket' => 5, 'Advanced Tennis Racket' => 10,
        'Casual Table Tennis Paddle' => 3, 'Pro Table Tennis Paddle' => 5, 'Basic Bicycle' => 10, 'Mountain Bicycle' => 10, 'Simple Skateboard' => 3,
        'Trick Skateboard' => 5, 'Fun Roller Skates' => 5, 'Speed Roller Skates' => 10, 'Foam Surfboard' => 5, 'Fiberglass Surfboard' => 10,
        'Training Boxing Gloves' => 3, 'Championship Boxing Gloves' => 5,
        // Beats - Music Store: up to 50 dollars five years, up to 250 ten, dearer ones 25 (the electronic keyboards, ten)
        'Acoustic Guitar' => 10, 'Acoustic Guitar Pro' => 25, 'Electric Guitar' => 10, 'Electric Guitar Pro' => 25, 'Bass Guitar' => 10, 'Bass Guitar Pro' => 25,
        'Violin Starter' => 10, 'Violin Classic' => 25, 'Ukelele' => 5, 'Ukelele Mahogany' => 10, 'Keyboard Beginner' => 10, 'Keyboard Pro' => 10,
        'Flute Beginner' => 10, 'Flute Concert' => 25, 'Trumpet Beginner' => 10, 'Trumpet Concert' => 25, 'Drum Kit Beginner' => 25, 'Drum Kit Master' => 25,
        // Comfort Zone
        'Cushion' => 5, 'Wall Poster' => 10, 'Indoor Plant' => 3, 'Bedside Lamp' => 15, 'Storage Boxes' => 10, 'Throw Blanket' => 5, 'Curtains' => 5,
        'Rug' => 5, 'Bean Bag' => 5, 'Desk Chair' => 10,
        // Daily Essentials and the Stationery Store: the rest is used up
        'Towels' => 4, 'Organization Supplies' => 10, 'Math Tools' => 5,
    ];

    public function up(): void
    {
        if (!Schema::hasColumn('products', 'lasts_years')) {
            Schema::table('products', fn (Blueprint $table) => $table->unsignedTinyInteger('lasts_years')->default(0)->after('goods_type'));
        }
        foreach (collect(self::YEARS)->keys()->groupBy(fn ($name) => self::YEARS[$name], true) as $years => $names) {
            DB::table('products')->whereIn('product_name', $names->all())->update(['lasts_years' => $years]);
        }
        if (!Schema::hasColumn('orders', 'ship_to')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('ship_to', 20)->nullable();
                $table->unsignedBigInteger('recipient_id')->nullable()->index();
            });
        }
    }

    public function down(): void
    {
        Schema::table('products', fn (Blueprint $table) => $table->dropColumn('lasts_years'));
        Schema::table('orders', fn (Blueprint $table) => $table->dropColumn(['ship_to', 'recipient_id']));
    }
};
