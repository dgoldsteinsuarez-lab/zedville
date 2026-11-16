<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The Supermarket's shelf labels show the price per kilo, litre or unit
 * (Daniel, 2026-11-15: "precio por kilo en las etiquetas del Supermarket", for
 * PISA's unit prices; in the EU every shop must show it, Directive 98/6/EC).
 * supermarkets.price stays what one press of + buys:
 *  - unit: what the unit price is per - kg, l or unit;
 *  - pack_size: how much of it one pack holds (0.25 = 250 g); null when the
 *    product is sold loose, so its price already is per kilo or per unit.
 * Daniel's catalog (2026_10_18_000005) has prices and monthly quantities but
 * no packs: these are usual shelf formats that fit each price, and Admin >
 * Supermarket can change them (App\Support\UnitPrice writes the labels).
 */
return new class extends Migration {
    private const UNITS = [
        // loose, priced per kilo: the counter, fruit and vegetables, nuts
        'Beef' => ['kg', null], 'Chicken' => ['kg', null], 'Fish' => ['kg', null], 'Seafood' => ['kg', null],
        'Cheese' => ['kg', null], 'Plant-based Cheese' => ['kg', null], 'Mixed Nuts' => ['kg', null],
        'Mixed National Fruits' => ['kg', null], 'Mixed International Fruits' => ['kg', null],
        'Seasonal Vegetables' => ['kg', null], 'Potato' => ['kg', null], 'Potatoes' => ['kg', null],
        'Spinach' => ['kg', null], 'Tomato' => ['kg', null], 'Tomatoes' => ['kg', null],
        // loose, priced per unit
        'Lettuce' => ['unit', null],
        // packs
        'Rice' => ['kg', 1], 'Lentils' => ['kg', 1], 'Chickpeas' => ['kg', 1], 'Pasta' => ['kg', 1], 'Pasta (eggfree)' => ['kg', 1],
        'Frozen Vegetables' => ['kg', 1], 'Mixed Vegetables (frozen)' => ['kg', 1],
        'Bread' => ['kg', 0.5], 'Bread and Toasts' => ['kg', 0.5], 'Bread and Toasts (vegan)' => ['kg', 0.5], 'Cereals' => ['kg', 0.5],
        'Yogurt' => ['kg', 0.5], 'Plant-based Yogurt' => ['kg', 0.5],
        'Hamburger' => ['kg', 0.25], 'Vegetarian Hamburger' => ['kg', 0.25], 'Plant-based Hamburger Patties' => ['kg', 0.25],
        'Fish Burger' => ['kg', 0.4], 'Tofu' => ['kg', 0.4],
        'Milk' => ['l', 1], 'Plant-based Milk' => ['l', 1], 'Cooking Oil' => ['l', 1],
        'Eggs' => ['unit', 6],
    ];

    public function up()
    {
        Schema::table('supermarkets', function (Blueprint $table) {
            if (!Schema::hasColumn('supermarkets', 'unit')) {
                $table->string('unit', 8)->nullable()->after('quantity');
            }
            if (!Schema::hasColumn('supermarkets', 'pack_size')) {
                $table->decimal('pack_size', 8, 3)->nullable()->after('unit');
            }
        });

        foreach (self::UNITS as $name => [$unit, $pack]) {
            DB::table('supermarkets')->where('product_name', $name)->whereNull('unit')
                ->update(['unit' => $unit, 'pack_size' => $pack]);
        }
    }

    public function down()
    {
        Schema::table('supermarkets', function (Blueprint $table) {
            $table->dropColumn(['unit', 'pack_size']);
        });
    }
};
