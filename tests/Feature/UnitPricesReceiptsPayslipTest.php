<?php

namespace Tests\Feature;

use App\Http\Controllers\BankController;
use App\Models\BankAccount;
use App\Models\ConsumerSurvey;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\Supermarket;
use App\Models\Transaction1;
use App\Models\User;
use App\Services\PriceRise;
use App\Services\ZedDirecto;
use App\Support\Level;
use App\Support\LevelFeatures;
use App\Support\UnitPrice;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * What students meet in their own money for PISA's prices, receipts and pay
 * (Daniel, 2026-11-15: "precio por kilo en las etiquetas del Supermarket,
 * tique después de comprar y nómina en el banco"): the shelf labels' price per
 * kilo, litre or unit, the receipt after paying - linked from the statement -,
 * and the bank's pay slip.
 */
class UnitPricesReceiptsPayslipTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function student(float $balance = 0, ?string $language = null): User
    {
        $student = User::factory()->create(['role' => 4, 'sid' => 1, 'grade' => null, 'preferred_language' => $language]);
        $account = BankAccount::create(['student_id' => $student->id, 'sid' => 1, 'student_name' => $student->name,
            'student_email' => $student->email, 'card_pin' => '1234', 'card_number' => '4000123412345678']);
        if ($balance > 0) {
            Transaction1::create(['user_id' => $student->id, 'sid' => 1, 'bank_account_id' => $account->id, 'transaction_date' => now(),
                'description' => 'Opening balance', 'type' => 'credit', 'category' => 'Income', 'amount' => $balance, 'balance' => $balance, 'is_penalty' => false]);
        }

        return $student;
    }

    private function product(string $name): Supermarket
    {
        return Supermarket::where('type', 'omnivore')->where('product_name', $name)->firstOrFail();
    }

    public function test_a_label_shows_the_price_per_kilo_litre_or_unit(): void
    {
        app()->setLocale('es');
        // loose: the price is per kilo, and the cart counts kilos
        $this->assertSame(['price' => "7,72\u{A0}Ƶ/kg", 'note' => 'Precio por kilo', 'qty' => 'kg'], UnitPrice::label('kg', null, 7.72));
        // a pack: its price, what it holds and its price per kilo
        $this->assertSame(['price' => "3,00\u{A0}Ƶ", 'note' => "250 g · 12,00\u{A0}Ƶ/kg", 'qty' => null], UnitPrice::label('kg', 0.25, 3.00));
        // "L", not "l": a lowercase l reads like a 1 on a receipt ("1 l")
        $this->assertSame("1 L · 1,06\u{A0}Ƶ/L", UnitPrice::label('l', 1, 1.06)['note']);
        $this->assertSame("6 unidades · 0,42\u{A0}Ƶ/ud.", UnitPrice::label('unit', 6, 2.50)['note']);
        $this->assertSame("1,50\u{A0}Ƶ/ud.", UnitPrice::label('unit', null, 1.50)['price']);
        $this->assertNull(UnitPrice::label(null, null, 5));

        app()->setLocale('en');
        $this->assertSame('500 g · Ƶ 7.60/kg', UnitPrice::label('kg', 0.5, 3.80)['note']);

        // Daniel's catalog got its units and packs
        $this->assertSame(['kg', '0.250'], [$this->product('Hamburger')->unit, $this->product('Hamburger')->pack_size]);
        $this->assertSame(['kg', null], [$this->product('Chicken')->unit, $this->product('Chicken')->pack_size]);
        $this->assertSame(0, Supermarket::whereNull('unit')->count());
    }

    public function test_the_supermarket_shelves_show_the_unit_prices(): void
    {
        $student = $this->student(0, 'es');
        ConsumerSurvey::create(['user_id' => $student->id, 'sid' => 1, 'diet' => 'omnivore', 'groceries' => [], 'basket_cost' => 0,
            'lunch' => 0, 'transport' => 0, 'activities' => 0, 'restaurants' => 0, 'total_cost' => 0]);

        app()->setLocale('es');
        $json = fn (string $text) => trim(json_encode($text), '"');
        $this->actingAs($student)->get(route('supermarket.supermarket', 'omnivore'))->assertOk()
            ->assertSee('Junto a cada precio verás el precio por kilo')
            ->assertSee($json("250 g · 12,00\u{A0}Ƶ/kg"), false)
            ->assertSee($json("7,72\u{A0}Ƶ/kg"), false)
            ->assertSee('zvReceiptLink', false);
    }

    public function test_after_paying_the_student_gets_a_receipt_also_from_the_statement(): void
    {
        $student = $this->student(200, 'es');
        $order = $this->actingAs($student)->postJson('/order/place', ['pin' => '1234', 'catalog' => 'supermarkets', 'cart' => [
            ['id' => $this->product('Chicken')->id, 'quantity' => 2],
            ['id' => $this->product('Hamburger')->id, 'quantity' => 3],
        ]])->assertOk()->assertJson(['status' => true]);
        $url = $order->json('receipt_url');
        $this->assertSame(route('order.receipt', $order->json('order_id')), $url);

        $this->actingAs($student)->get($url)->assertOk()
            ->assertSeeInOrder(['Tique de compra', 'Supermercado', 'Tique n.º ' . $order->json('order_id'),
                "2 kg × 7,72\u{A0}Ƶ/kg", "15,44\u{A0}Ƶ",
                "3 × 3,00\u{A0}Ƶ (250 g · 12,00\u{A0}Ƶ/kg)", "9,00\u{A0}Ƶ",
                'Total', "24,44\u{A0}Ƶ",
                // the VAT is inside the total: 24,44 × 10/110 = 2,22
                "IVA incluido (10\u{A0}%)", "2,22\u{A0}Ƶ", 'Base imponible', "22,22\u{A0}Ƶ",
                'Pagado con tarjeta de débito ···· 5678'])
            ->assertSee('Guarda el tique')
            ->assertSee('La tienda se lo paga a Hacienda');

        // only the buyer sees it
        $this->actingAs($this->student())->get($url)->assertNotFound();

        // the statement's line links it
        $this->actingAs($student)->get(route('bank.bank_statement_show'))->assertOk()->assertSee($url, false);
    }

    private function levelStudent(string $level): User
    {
        $grade = Grade::create(['sid' => '1', 'name' => 'Grade ' . uniqid(), 'grade_level_id' => GradeLevel::where('name', $level)->value('id')]);
        $class = SchoolClass::create(['sid' => '1', 'name' => 'Class ' . uniqid(), 'grade_id' => $grade->id]);
        $class->forceFill(['intermediate_started_on' => '2026-04-01'])->save();
        $user = User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $class->id, 'created_at' => Carbon::parse('2026-03-01')]);
        BankAccount::create(['student_id' => $user->id, 'sid' => '1', 'student_name' => $user->name, 'student_email' => $user->email,
            'card_pin' => '1234', 'card_number' => '4000123412345678']);

        return $user;
    }

    public function test_the_pay_slip_shows_the_gross_what_is_withheld_and_the_net(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-05-06 10:00:00', 'Europe/Berlin'));
        Level::flush();
        LevelFeatures::flush();
        PriceRise::flush();
        ZedDirecto::flush();
        $intermediate = $this->levelStudent('Intermediate');
        $rookie = $this->levelStudent('Rookie');
        foreach ([$intermediate, $rookie] as $user) {
            app(BankController::class)->creditMonthlySalary($user->id);
        }

        // the Intermediate: the youth tax withheld (App\Services\YouthTax)
        $this->actingAs($intermediate)->get(route('bank.payslip'))->assertOk()
            ->assertSee('href="' . route('bank.payslip') . '"', false)
            ->assertSeeInOrder(['Pay slip', 'Zedville City Hall', 'Monthly salary', 'Ƶ 3,952.40', 'Gross pay', 'Ƶ 3,952.40',
                'Youth tax withheld (2%)', '−Ƶ 79.05', 'Total deductions', 'Ƶ 79.05', 'Net pay', 'Ƶ 3,873.35'])
            ->assertSee('payment in advance');

        // the Rookie: nothing withheld, gross = net
        $this->actingAs($rookie)->get(route('bank.payslip'))->assertOk()
            ->assertSeeInOrder(['Ƶ 3,952.40', 'Nothing is withheld from your salary.', 'Net pay', 'Ƶ 3,952.40'])
            ->assertDontSee('payment in advance');

        // before the first salary
        $this->actingAs($this->student())->get(route('bank.payslip'))->assertOk()->assertSee('No salary has been paid into your account yet.');
    }

    public function test_admins_set_a_products_unit_and_pack(): void
    {
        $admin = User::factory()->create(['role' => 1]);
        $chicken = $this->product('Chicken');
        $fields = ['product_name' => 'Chicken', 'type' => 'omnivore', 'category' => 'Needs', 'price' => 7.72, 'quantity' => 3.5];

        $this->actingAs($admin)->post('/admin/education/supermarket-update/' . $chicken->id, $fields + ['unit' => 'kg', 'pack_size' => '0.5'])->assertOk();
        $this->assertSame(['kg', '0.500'], [$chicken->fresh()->unit, $chicken->fresh()->pack_size]);

        // without a unit, no label and no pack
        $this->actingAs($admin)->post('/admin/education/supermarket-update/' . $chicken->id, $fields + ['unit' => '', 'pack_size' => '0.5'])->assertOk();
        $this->assertSame([null, null], [$chicken->fresh()->unit, $chicken->fresh()->pack_size]);

        $this->actingAs($admin)->post('/admin/education/supermarket-update/' . $chicken->id, $fields + ['unit' => 'box'])->assertSessionHasErrors('unit');
    }
}
