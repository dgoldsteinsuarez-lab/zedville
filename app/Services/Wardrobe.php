<?php

namespace App\Services;

use App\Models\LearningProgress;
use App\Models\Product;
use App\Models\User;
use App\Support\ContentTranslations;
use App\Support\ProductImage;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * The student's closet (Daniel, 2026-12-29: «añade el armario, para que vean si tienen un producto duradero y dales la
 * opción de comprar, para añadirlo, dale ejemplos»). What they buy in the shops of the City Mall appears in it by itself
 * if it lasts three years or more (products.lasts_years): a durable good. A present goes to the closet of the classmate
 * who receives it, and what is donated to an NPO to nobody's.
 *
 * The page is a drawing (images/closet/scene.webp, tools/pictures «closet») with free places, and each thing is put in
 * one: clothes on the hangers, shoes and bags below, big things on the floor beside it and the rest on the shelves.
 *
 * Every month four things of the shops ask which one costs the least per year: never the cheapest one to buy.
 */
class Wardrobe
{
    /** A durable good lasts these years or more (Daniel's own definition). */
    public const DURABLE = 3;

    /** The shop of each product (products.type) as its address says it (EFDController::spending_tracker). */
    private const SHOPS = [
        'Accessories' => 'accessories', 'BeSpirit - Sport Shop' => 'bespirit-sport-shop', 'Beats - Music Store' => 'beats-music-store',
        'Comfort Zone' => 'comfort-zone', 'BeU - BeLuxury' => 'beu-beLuxury', 'Tech Hub' => 'tech-hub', 'Daily Essentials' => 'daily-essentials',
        'Stationery Store' => 'stationery-store', 'The Basics Co.' => 'basicco',
    ];

    /** The four examples of each month of the year. */
    public const EXAMPLES = [
        1 => ['Phone Charger', 'Bedside Lamp', 'Basic Bicycle', 'Fashion t-shirt'],
        2 => ['Recreational Basketball', 'Nice Sweater', 'Storage Boxes', 'Bluetooth Headphones'],
        3 => ['Fashion Trousers', 'Quality Shoes', 'Eyeglasses', 'Quality Jacket'],
        4 => ['Desk Lamp', 'Casual Table Tennis Paddle', 'Watch', 'Fashion Backpack'],
        5 => ['Take it Easy Phone', 'Printer', 'Acoustic Guitar Pro', 'Tournament Volleyball'],
        6 => ['Standard Volleyball', 'Organization Supplies', 'Speed Roller Skates', 'Cushion'],
        7 => ['Sunglasses', 'Bean Bag', 'Take it Easy Phone', 'Trick Skateboard'],
        8 => ['Phone Charger', 'Fun Roller Skates', 'Handbag', 'Beginner Tennis Racket'],
        9 => ['School Backpack', 'Laptop Standard', 'Desk Lamp', 'Desk Chair'],
        10 => ['Fashion t-shirt', 'Violin Classic', 'Never give Up Phone', 'Championship Boxing Gloves'],
        11 => ['Practice Football', 'Rug', 'Hats', 'Bedside Lamp'],
        12 => ['Take it Easy Phone', 'Basic Bicycle', 'Rug', 'Tournament Volleyball'],
    ];

    /** Where a thing goes; what isn't here, on a hanger if it is clothing and on a shelf if not. */
    private const PLACES = [
        'low' => ['Shoes', 'Quality Shoes', 'Basic Soccer Shoes', 'Professional Soccer Shoes', 'Handbag', 'School Backpack', 'Fashion Backpack', 'Fun Roller Skates',
            'Speed Roller Skates', 'Storage Boxes'],
        'floor' => ['Acoustic Guitar', 'Acoustic Guitar Pro', 'Electric Guitar', 'Electric Guitar Pro', 'Bass Guitar', 'Bass Guitar Pro', 'Foam Surfboard', 'Fiberglass Surfboard',
            'Indoor Plant', 'Bedside Lamp', 'Desk Chair', 'Bean Bag', 'Keyboard Pro'],
        'wide' => ['Basic Bicycle', 'Mountain Bicycle', 'Drum Kit Beginner', 'Drum Kit Master', 'Rug'],
        'shelf' => ['Socks', 'Premium Socks'],
    ];

    /** The free places of the drawing, [left, top, width, height] in % of it: a page of the closet has all of them. */
    private const BOXES = [
        'hang' => [[24.7, 14.6, 10.7, 22.6], [36.1, 14.6, 10.7, 22.6], [24.7, 41.1, 10.7, 22.2], [36.1, 41.1, 10.7, 22.2]],
        'low' => [[24.9, 68.6, 10.5, 19.6], [36.0, 68.6, 10.5, 19.6]],
        'shelf' => [[48.5, 10.8, 8.7, 17.1], [57.7, 10.8, 8.7, 17.1], [66.9, 10.8, 8.7, 17.1], [48.5, 30.1, 8.7, 17.1], [57.7, 30.1, 8.7, 17.1], [66.9, 30.1, 8.7, 17.1],
            [48.5, 49.5, 8.7, 16.9], [57.7, 49.5, 8.7, 16.9], [66.9, 49.5, 8.7, 16.9]],
        'floor' => [[10.4, 53.4, 9.4, 41.8], [80.4, 47, 9.4, 48.2], [.8, 53.4, 9.4, 41.8], [90, 47, 9.4, 48.2]],
    ];

    /** Small things look small: how much of its place each fills. */
    private const SIZES = [
        'Watch' => .62, 'Phone Charger' => .62, 'Laptop Charger' => .72, 'Sunglasses' => .78, 'Eyeglasses' => .78, 'Take it Easy Phone' => .74, 'Never give Up Phone' => .74,
        'Only me Phone' => .74, 'Bluetooth Headphones' => .8, 'Tablet Premium' => .86, 'Math Tools' => .8, 'Organization Supplies' => .8, 'Recreational Basketball' => .82,
        'Competition Basketball' => .82, 'Standard Volleyball' => .8, 'Tournament Volleyball' => .8, 'Practice Football' => .8, 'Official Football' => .8, 'Indoor Plant' => .9,
    ];

    /** What the page of a closet shows (closet/_wardrobe): the things of its owner and, when it is their own, the month's question. */
    public static function page(User $owner, bool $asks = true): array
    {
        $things = self::things($owner);
        $examples = $asks ? self::examples($owner) : collect();

        return [
            'owner' => $owner,
            'things' => $things,
            'examples' => $examples,
            'pages' => self::pages($things, $examples->whereNotIn('id', $things->pluck('id')->all())),
            'poster' => self::poster($owner),
            'visit' => $asks ? app(LearningActivities::class)->state($owner, 'city-closet') : null,
        ];
    }

    /** What the student owns that lasts, the newest first: one for each product, with how many they have. */
    public static function things(User $user): Collection
    {
        $lines = DB::table('order_items as i')->join('orders as o', 'o.id', '=', 'i.order_id')
            ->where(fn ($q) => $q->where(fn ($own) => $own->where('o.user_id', $user->id)->where(fn ($to) => $to->whereNull('o.ship_to')->orWhereNotIn('o.ship_to', ['classmate', 'npo'])))
                ->orWhere(fn ($gift) => $gift->where('o.recipient_id', $user->id)->where('o.ship_to', 'classmate')))
            // the supermarket has its own catalogue (nothing in it lasts); the oldest orders don't say theirs
            ->where(fn ($q) => $q->whereNull('i.catalog')->orWhere('i.catalog', 'products'))
            ->orderByDesc('o.created_at')->orderByDesc('i.id')
            ->get(['i.product_id', 'i.catalog', 'i.name', 'i.price', 'i.qty', 'o.created_at', 'o.user_id']);
        if ($lines->isEmpty()) {
            return collect();
        }
        $products = Product::where('lasts_years', '>=', self::DURABLE)->where(fn ($q) => $q->whereIn('id', $lines->pluck('product_id')->filter())->orWhereIn('product_name', $lines->pluck('name')))->get();
        $givers = User::whereIn('id', $lines->pluck('user_id')->unique()->reject(fn ($id) => (int) $id === (int) $user->id))->get()->keyBy('id');

        return $lines->map(function ($line) use ($products) {
            $line->product = $line->catalog ? $products->firstWhere('id', $line->product_id) : null;
            $line->product ??= $products->firstWhere('product_name', $line->name);

            return $line;
        })->filter->product->groupBy(fn ($line) => $line->product->id)->map(function ($some) use ($user, $givers) {
            $last = $some->first();
            $bought = Carbon::parse($last->created_at);

            return self::thing($last->product, (float) $last->price) + [
                'bought' => $bought,
                'qty' => (int) $some->sum('qty'),
                'from' => (int) $last->user_id === (int) $user->id ? null : optional($givers->get($last->user_id))->display_name,
                // its value today: it loses the same every year of its useful life (straight-line depreciation)
                'worth' => round((float) $last->price * (1 - min(1, $bought->floatDiffInYears(now()) / $last->product->lasts_years)), 2),
            ];
        })->map(fn ($thing) => (object) $thing)->values();
    }

    /** This month's four examples, with the prices this student pays; 'best' = it costs the least per year. */
    public static function examples(User $user, ?Carbon $month = null): Collection
    {
        $names = self::EXAMPLES[($month ?? now())->month];
        $products = Product::whereIn('product_name', $names)->where('lasts_years', '>=', self::DURABLE)->orderBy('id')->get()->unique('product_name')
            ->sortBy(fn ($product) => array_search($product->product_name, $names, true));
        $all = $products->map(fn ($product) => (object) self::thing($product, PriceRise::productPrice($user, $product, 'products')))->values();
        $best = $all->min('year');

        // not each(fn ...): a false ends each() at the first one
        return $all->map(function ($one) use ($best) {
            $one->best = $one->year === $best;

            return $one;
        });
    }

    private static function thing(Product $product, float $price): array
    {
        return [
            'id' => (int) $product->id,
            'name' => ContentTranslations::get('products', $product->product_name),
            'picture' => self::picture($product),
            'place' => self::place($product),
            'size' => self::SIZES[$product->product_name] ?? 1,
            'price' => $price,
            'years' => (int) $product->lasts_years,
            'year' => round($price / $product->lasts_years, 2),
            'shop' => isset(self::SHOPS[$product->type]) ? route('education.spending-tracker', ['type' => self::SHOPS[$product->type], 'product' => $product->id]) : route('education.city-mall'),
        ];
    }

    /** Its picture without background (tools/pictures/closet-things.py); of a product added later, the shop's own. */
    private static function picture(Product $product): string
    {
        $own = 'images/closet/things/' . pathinfo((string) ($product->image ?: ProductImage::drawn($product)), PATHINFO_FILENAME) . '.webp';

        return is_file(public_path($own)) ? asset($own) : ProductImage::url($product);
    }

    private static function place(Product $product): string
    {
        foreach (self::PLACES as $place => $names) {
            if (in_array($product->product_name, $names, true)) {
                return $place;
            }
        }

        return in_array($product->category, ['Clothing', 'Luxury'], true) ? 'hang' : 'shelf';
    }

    /**
     * The things in the places of the drawing: page => [[thing, box], ...]. The newest are on the first page; the
     * examples ($also) only take what is left free on it.
     */
    public static function pages(Collection $things, ?Collection $also = null): array
    {
        $free = $pages = [];
        // the first free box of a kind (or a given one), that stops being free
        $take = function (int $page, string $kind, ?int $which = null) use (&$free) {
            $which ??= array_key_first($free[$page][$kind]);
            $box = $free[$page][$kind][$which];
            unset($free[$page][$kind][$which]);

            return $box;
        };
        $put = function ($thing, bool $newPage) use (&$free, &$pages, $take) {
            for ($page = 0; $newPage || isset($pages[$page]); $page++) {
                $free[$page] ??= self::BOXES;
                $pages[$page] ??= [];
                foreach ($thing->place === 'low' ? ['low', 'shelf'] : [$thing->place] as $place) {
                    if ($place === 'wide') {
                        // a side of the closet: the two floor places next to each other
                        foreach ([[0, 2], [1, 3]] as [$near, $far]) {
                            if (isset($free[$page]['floor'][$near], $free[$page]['floor'][$far])) {
                                [$a, $b] = [$take($page, 'floor', $near), $take($page, 'floor', $far)];
                                $pages[$page][] = [$thing, [min($a[0], $b[0]), $a[1], $a[2] + $b[2] + .2, $a[3]]];

                                return;
                            }
                        }
                    } elseif ($free[$page][$place]) {
                        $pages[$page][] = [$thing, $take($page, $place)];

                        return;
                    }
                }
                if (!$newPage) {
                    return;
                }
            }
        };
        $things->each(fn ($thing) => $put($thing, true));
        $pages[0] ??= [];
        optional($also)->each(fn ($thing) => $put((object) (['example' => true] + (array) $thing), false));

        return $pages;
    }

    /** The poster the student likes best, for the frame beside the closet (App\Http\Controllers\Student\CityVisitController). */
    public static function poster(User $user): ?array
    {
        $chosen = LearningProgress::where('student_id', $user->id)->where('activity', 'city-posters')->value('pieces');

        return collect($chosen)->sortByDesc(fn ($piece) => $piece[0])->keys()->map(fn ($ref) => PosterWall::find((string) $ref))->filter()->first();
    }
}
