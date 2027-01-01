<?php

namespace Tests\Feature;

use App\Models\AppNotification;
use App\Models\BankAccount;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\Product;
use App\Models\SchoolClass;
use App\Models\Transaction1;
use App\Models\User;
use App\Services\Wardrobe;
use App\Support\Hybrid;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * The closet (Daniel, 2026-12-29: «añade el armario, para que vean si tienen un producto duradero y dales la opción de
 * comprar, para añadirlo, dale ejemplos»): what the student buys in the shops and lasts appears in it by itself, a present in
 * its classmate's, and each month four things ask which one costs the least per year.
 */
class WardrobeTest extends TestCase
{
    use RefreshDatabase;

    private const LOCALES = ['en', 'es', 'fr', 'de'];

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-10 10:00');
        Hybrid::enable(false);
    }

    protected function tearDown(): void
    {
        app()->setLocale('en');
        Hybrid::enable(false);
        parent::tearDown();
    }

    private function class(array $more = []): SchoolClass
    {
        $grade = Grade::create(['sid' => '1', 'name' => 'Grade ' . uniqid(), 'grade_level_id' => GradeLevel::where('name', 'Rookie')->value('id'), 'start_month' => 9]);

        return SchoolClass::create($more + ['sid' => '1', 'name' => 'C' . $grade->id, 'grade_id' => $grade->id]);
    }

    private function student(SchoolClass $class, float $balance = 5000): User
    {
        $user = User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $class->id, 'created_at' => '2026-10-01']);
        $account = BankAccount::create(['student_id' => $user->id, 'sid' => '1', 'student_name' => $user->name, 'student_email' => $user->email, 'card_pin' => '1234']);
        Transaction1::create(['user_id' => $user->id, 'sid' => '1', 'bank_account_id' => $account->id, 'transaction_date' => now(), 'description' => 'Opening balance',
            'type' => 'credit', 'category' => 'Income', 'amount' => $balance, 'balance' => $balance, 'is_penalty' => false]);
        $this->finishActivation($user);

        return $user;
    }

    /** In the shop: what, how many, and who for. */
    private function buy(User $user, array $names, array $more = [])
    {
        $cart = collect($names)->map(fn ($name) => ['id' => Product::where('product_name', $name)->value('id'), 'quantity' => 1])->values()->all();

        return $this->actingAs($user)->postJson('/order/place', $more + ['pin' => '1234', 'catalog' => 'products', 'cart' => $cart, 'ship_to' => 'self']);
    }

    private function names(User $user): array
    {
        return Wardrobe::things($user)->pluck('name')->all();
    }

    public function test_what_is_bought_and_lasts_is_in_the_closet(): void
    {
        $student = $this->student($this->class());
        $this->actingAs($student)->get('/closet')->assertOk()->assertSee(__('closet.empty'), false);

        // a bike lasts; the first soccer shoes, one year
        $this->buy($student, ['Basic Bicycle', 'Basic Soccer Shoes'])->assertOk()->assertJsonPath('closet.text', __('closet.in_closet'))->assertJsonPath('closet.url', route('closet.index'));
        $this->assertSame(['Basic Bicycle'], $this->names($student));

        // twice the same is one thing, two of it; the newest first
        Carbon::setTestNow('2026-12-11 10:00');
        $this->buy($student, ['Desk Lamp'])->assertOk();
        Carbon::setTestNow('2026-12-12 10:00');
        $this->buy($student, ['Basic Bicycle'])->assertOk();
        $things = Wardrobe::things($student);
        $this->assertSame([['Basic Bicycle', 2], ['Desk Lamp', 1]], $things->map(fn ($thing) => [$thing->name, $thing->qty])->all());
        $bike = $things->first();
        $this->assertSame([10, round($bike->price / 10, 2), 'wide', null], [$bike->years, $bike->year, $bike->place, $bike->from]);

        // nothing that lasts: the shop says nothing about the closet
        $this->buy($student, ['Basic Soccer Shoes'])->assertOk()->assertJsonPath('closet', null);
        $this->get('/closet')->assertOk()->assertDontSee(__('closet.empty'), false)->assertSee(trans_choice('closet.count', 2, ['n' => 2]));
    }

    public function test_it_loses_the_same_value_every_year_of_its_useful_life(): void
    {
        $student = $this->student($this->class());
        $this->buy($student, ['Basic Bicycle'])->assertOk();
        $worth = fn () => Wardrobe::things($student)->sole()->worth;
        $price = Wardrobe::things($student)->sole()->price;
        $this->assertEqualsWithDelta($price, $worth(), .01);
        // a bike has a useful life of ten years: half of it left after five, and nothing after ten, never less
        foreach ([['2031-12-10 10:00', $price / 2], ['2036-12-10 10:00', 0], ['2040-12-10 10:00', 0]] as [$day, $value]) {
            Carbon::setTestNow($day);
            $this->assertEqualsWithDelta($value, $worth(), $price / 1000, $day);
            // the same list as data: how much of its useful life has gone
            $this->actingAs($student)->getJson('/closet/mine')->assertOk()->assertJsonPath('items.0.lifeUsedPct', $value > 0 ? 50 : 100);
        }
        // the tutor reads the same terms beside the student's things
        Carbon::setTestNow('2026-12-10 10:00');
        $this->actingAs(User::factory()->create(['role' => 2, 'sid' => '1']))->get('/closet?student=' . $student->id)->assertOk()
            ->assertSeeInOrder([__('closet.durable'), __('closet.non_durable'), __('closet.depreciation')]);
    }

    public function test_the_supermarket_and_the_old_orders(): void
    {
        $student = $this->student($this->class());
        $order = fn () => DB::table('orders')->insertGetId(['user_id' => $student->id, 'total' => 10, 'status' => 'paid', 'created_at' => now(), 'updated_at' => now()]);
        $line = fn (array $line) => DB::table('order_items')->insert($line + ['order_id' => $order(), 'sid' => '1', 'price' => 10, 'qty' => 1, 'subtotal' => 10, 'type' => 'x', 'category' => 'x', 'created_at' => now(), 'updated_at' => now()]);
        $bike = Product::where('product_name', 'Basic Bicycle')->value('id');

        // the supermarket has numbers of its own: its product with the bike's number isn't a bike
        $line(['product_id' => $bike, 'catalog' => 'supermarkets', 'name' => 'Chicken']);
        $this->assertSame([], $this->names($student));
        // the oldest orders don't say which catalogue: by its name
        $line(['product_id' => 99999, 'catalog' => null, 'name' => 'Desk Lamp']);
        $this->assertSame(['Desk Lamp'], $this->names($student));
    }

    public function test_a_present_is_in_the_closet_of_who_receives_it(): void
    {
        $class = $this->class();
        [$giver, $mate, $other] = [$this->student($class), $this->student($class), $this->student($this->class())];

        // for whom has to be said, and it is somebody of the class
        foreach ([null, $giver->id, $other->id] as $who) {
            $this->buy($giver, ['Desk Lamp'], ['ship_to' => 'classmate', 'recipient_id' => $who])->assertStatus(422)->assertJsonPath('message', __('shop.select_classmate'));
        }
        $this->assertSame(0, DB::table('orders')->count());

        $this->buy($giver, ['Desk Lamp'], ['ship_to' => 'classmate', 'recipient_id' => $mate->id])->assertOk()
            ->assertJsonPath('closet.text', __('closet.gift_sent', ['name' => $mate->display_name]));
        $this->assertSame([], $this->names($giver));
        $present = Wardrobe::things($mate)->sole();
        $this->assertSame(['Desk Lamp', $giver->display_name], [$present->name, $present->from]);
        // what it cost isn't said
        $this->actingAs($mate)->get('/closet')->assertOk()->assertSee(__('closet.present', ['name' => $giver->display_name]))->assertDontSee(__('closet.price') . '</dt>', false);
        // and there is a notice, that doesn't keep the name
        $notice = AppNotification::where('user_id', $mate->id)->where('type', 'present_received')->sole();
        $this->assertStringNotContainsString($giver->display_name, $notice->title . $notice->body);

        // what is given away to an NPO is in nobody's
        $this->buy($giver, ['Basic Bicycle'], ['ship_to' => 'npo'])->assertOk()->assertJsonPath('closet', null);
        $this->assertSame([], $this->names($giver));
    }

    public function test_the_question_of_each_month(): void
    {
        $student = $this->student($this->class());
        $asked = [];
        foreach (range(1, 12) as $month) {
            $four = Wardrobe::examples($student, Carbon::create(2027, $month, 1));
            $this->assertSame(array_map(fn ($name) => ct('products', $name), Wardrobe::EXAMPLES[$month]), $four->pluck('name')->all(), "month $month");
            $this->assertCount(1, $four->where('best', true), "month $month: one answer");
            // what costs the least per year is never the cheapest to buy: that is what the question is for
            $this->assertNotSame($four->min('price'), $four->firstWhere('best', true)->price, "month $month");
            $this->assertCount(4, $four->pluck('year')->unique(), "month $month: two cost the same per year");
            foreach ($four as $thing) {
                $this->assertGreaterThanOrEqual(Wardrobe::DURABLE, $thing->years, $thing->name);
                $this->assertStringContainsString('product=' . $thing->id, $thing->shop);
            }
            $asked[] = $four->pluck('name')->sort()->implode(', ');
        }
        $this->assertCount(12, array_unique($asked), 'twelve different months');
    }

    public function test_everything_that_lasts_has_its_place_and_its_shop(): void
    {
        $student = $this->student($this->class());
        $lasting = Product::where('lasts_years', '>=', Wardrobe::DURABLE)->pluck('product_name')->unique();
        $this->assertGreaterThan(60, $lasting->count());
        DB::table('orders')->insert(['id' => 1, 'user_id' => $student->id, 'total' => 1, 'status' => 'paid', 'created_at' => now(), 'updated_at' => now()]);
        foreach ($lasting as $name) {
            DB::table('order_items')->insert(['order_id' => 1, 'product_id' => Product::where('product_name', $name)->value('id'), 'catalog' => 'products', 'sid' => '1', 'name' => $name, 'price' => 10, 'qty' => 1,
                'subtotal' => 10, 'type' => 'x', 'category' => 'x', 'created_at' => now(), 'updated_at' => now()]);
        }
        $things = Wardrobe::things($student);
        $this->assertCount($lasting->count(), $things);
        foreach ($things as $thing) {
            $this->assertNotSame('', $thing->picture, $thing->name);
            $this->assertStringContainsString('/education/spending-tracker/', $thing->shop, $thing->name);
        }

        // each one in one place, and no place with two things
        $pages = Wardrobe::pages($things);
        $placed = collect($pages)->flatMap(fn ($page) => array_map(fn ($put) => $put[0]->id, $page));
        $this->assertEqualsCanonicalizing($things->pluck('id')->all(), $placed->all());
        foreach ($pages as $n => $page) {
            foreach ($page as $i => [$one, [$left, $top, $width, $height]]) {
                foreach (array_slice($page, $i + 1) as [$other, [$l, $t, $w, $h]]) {
                    $this->assertFalse($left < $l + $w && $l < $left + $width && $top < $t + $h && $t < $top + $height, "page $n: {$one->name} over {$other->name}");
                }
            }
        }
        $this->actingAs($student)->get('/closet')->assertOk()->assertSee('1/' . count($pages));
    }

    public function test_its_picture_is_the_one_without_background(): void
    {
        $student = $this->student($this->class());
        $this->buy($student, ['Rug', 'Desk Chair', 'Printer'])->assertOk();
        // the photos are added in Admin: one of the shop's, one new
        Product::where('product_name', 'Desk Chair')->update(['image' => '1768129839_1.png']);
        Product::where('product_name', 'Printer')->update(['image' => 'new-photo.png']);
        $pictures = Wardrobe::things($student)->pluck('picture', 'name');
        $this->assertSame(asset('images/closet/things/1768129839_1.webp'), $pictures['Desk Chair']);
        $this->assertSame(asset('images/closet/things/rug.webp'), $pictures['Rug'], 'a product without a photo has the one we drew');
        $this->assertStringContainsString('new-photo.png', $pictures['Printer'], 'a new one has no other yet: the shop\'s');
    }

    public function test_the_page_in_every_language(): void
    {
        foreach (self::LOCALES as $locale) {
            foreach (['standard', 'beginner', 'hybrid'] as $level) {
                if ($locale === 'en' && $level === 'hybrid') {
                    continue; // English is what the others are mixed with
                }
                $student = $this->student($this->class(['language_mode' => 'locked', 'default_language' => $locale, 'language_level' => $level]));
                $this->buy($student, ['Basic Bicycle'])->assertOk();
                $html = $this->actingAs($student)->get('/closet')->assertOk()->getContent();
                $this->assertStringContainsString(e(trans('closet.ask', [], $locale)), $html, "$locale, $level");
                // the terms of economics are always in sight (Daniel, 2026-12-29: «use the terms used in economy»)
                foreach (['durable', 'non_durable', 'depreciation', 'lasts', 'per_year_label', 'worth'] as $term) {
                    $this->assertStringContainsString(e(trans('closet.' . $term, [], $locale)), $html, "$locale, $level: $term");
                }
                $this->assertDoesNotMatchRegularExpression('/closet\.[a-z_]+[<"]|:(n|price|name)\b/', $html, "$locale, $level: a text is missing");
                $this->get('/profile')->assertOk()->assertSee('id="wd"', false);
                Hybrid::enable(false);
                app()->setLocale('en');
            }
        }
    }

    public function test_the_tutor_and_the_school_see_it_too(): void
    {
        $class = $this->class();
        [$student, $mate] = [$this->student($class), $this->student($class)];
        $this->buy($student, ['Desk Lamp'])->assertOk();
        $tutor = User::factory()->create(['role' => 3, 'sid' => '1', 'grade' => null]);
        DB::table('class_tutor')->insert(['class_id' => $class->id, 'user_id' => $tutor->id]);
        $another = User::factory()->create(['role' => 3, 'sid' => '1', 'grade' => null]);
        $school = User::factory()->create(['role' => 2, 'sid' => '1']);

        foreach ([$tutor, $school] as $staff) {
            // the things, without the month's question
            $this->actingAs($staff)->get('/closet?student=' . $student->id)->assertOk()->assertSee('The closet of ' . $student->display_name)->assertSee('Desk Lamp')->assertDontSee(__('closet.ask'));
        }
        foreach ([$another, $mate] as $nobody) {
            $this->actingAs($nobody)->get('/closet?student=' . $student->id)->assertForbidden();
        }
        // and on the student's page, how many things there are
        $this->actingAs($tutor)->get('/admin/my-students/' . $student->id)->assertOk()->assertSee('1 durable good')->assertSee(route('closet.index', ['student' => $student->id]));
        $this->get('/admin/my-students/' . $mate->id)->assertOk()->assertSee('no durable goods yet');
    }
}
