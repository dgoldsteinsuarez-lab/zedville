<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * In the pescatarian part of the Supermarket a litre of milk cost 3.53 and a kilo of nuts 7.00; in the other diets the
 * same milk costs 1.06 and the same nuts 17.64. Everything else the diets share already has one price, so these two
 * take the price of the others (Daniel said yes on 2027-01-01). A price changed by hand in Admin stays.
 */
return new class extends Migration
{
    /** name => [the old price in the pescatarian part, the price in the other diets] */
    private const PRICES = ['Milk' => [3.53, 1.06], 'Mixed Nuts' => [7.00, 17.64]];

    public function up(): void
    {
        foreach (self::PRICES as $name => [$old, $new]) {
            DB::table('supermarkets')->where(['type' => 'pescatarian', 'product_name' => $name, 'price' => $old])->update(['price' => $new]);
        }
    }

    public function down(): void
    {
        foreach (self::PRICES as $name => [$old, $new]) {
            DB::table('supermarkets')->where(['type' => 'pescatarian', 'product_name' => $name, 'price' => $new])->update(['price' => $old]);
        }
    }
};
