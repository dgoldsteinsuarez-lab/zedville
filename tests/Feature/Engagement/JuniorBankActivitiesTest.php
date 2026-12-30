<?php

namespace Tests\Feature\Engagement;

use App\Models\AutoDebitRequest;
use App\Models\BankAccount;
use App\Models\EasyActivity;
use App\Models\SchoolClass;
use App\Models\Transaction1;
use App\Models\User;
use App\Services\MoneyFactory\Activities;
use App\Services\MoneyFactory\WhoChargedMe;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * The Junior's bank activities (Daniel, 2026-11-16: "vale, haz las de Junior"): "Send the gift", a transfer to a
 * classmate whose steps teach the bank's name check, and the built-in "Who charged me this?", three wrong charges on
 * a statement, on the Money Factory's engine with its page in the bank.
 */
class JuniorBankActivitiesTest extends TestCase
{
    use RefreshDatabase;

    private function student(SchoolClass $class, array $attributes = []): array
    {
        $user = User::factory()->create(['role' => 4, 'sid' => $class->sid, 'grade' => $class->id] + $attributes);
        $account = BankAccount::create([
            'student_id' => $user->id, 'sid' => $class->sid, 'student_name' => $user->name, 'student_email' => $user->email,
            'primary_savings_account_number' => '123000-' . random_int(100000, 999999),
            'card_iban' => 'ZV' . random_int(1000000000, 9999999999), 'card_pin' => '1234', 'primary_savings_account_amount' => 5000,
        ]);
        AutoDebitRequest::create(['user_id' => $user->id, 'sid' => $class->sid, 'type' => 'Rent']);
        Transaction1::create(['user_id' => $user->id, 'sid' => $class->sid, 'bank_account_id' => $account->id, 'transaction_date' => now()->startOfMonth(),
            'description' => 'Opening balance', 'type' => 'credit', 'category' => 'Income', 'amount' => 5000, 'balance' => 5000, 'is_penalty' => false]);

        return [$user, $account];
    }

    private function assign(EasyActivity $activity, SchoolClass $class): void
    {
        $this->actingAs(User::factory()->create(['role' => 1]))->withSession(['selected_school' => $class->sid])
            ->post(route('admin.engagement.easy-activities.assign', $activity->id), [
                'cid' => $class->id, 'position' => 'required',
                'start_date' => now()->startOfMonth()->toDateString(), 'end_date' => now()->endOfMonth()->toDateString(),
            ])->assertSessionHasNoErrors();
    }

    private function done(User $user, EasyActivity $activity): bool
    {
        return DB::table('activity_completions')->where('student_id', $user->id)->where('activity_type', $activity->key())->exists();
    }

    public function test_the_gift_is_done_when_it_reaches_a_classmate_and_its_steps_explain_the_name_check(): void
    {
        $class = SchoolClass::create(['sid' => 1, 'name' => '7A']);
        [$ana] = $this->student($class, ['preferred_language' => 'es']);
        [$ben, $benAccount] = $this->student($class);
        $admin = User::factory()->create(['role' => 1]);
        // the admin chooses the type: a transfer to a friend or a gift
        $this->actingAs($admin)->withSession(['selected_school' => 1])->get(route('admin.engagement.easy-activities'))->assertOk()
            ->assertSee('<h1 class="zv-title">Bank activities', false)->assertSee('<option value="bank_gift" data-title="Send the gift"', false);
        $this->actingAs($admin)->withSession(['selected_school' => 1])->post(route('admin.engagement.easy-activities.store'), [
            'type' => 'bank_gift', 'title' => 'Send the gift', 'min_amount' => 5,
        ])->assertSessionHasNoErrors();
        $gift = EasyActivity::where('type', 'bank_gift')->firstOrFail();
        $this->assign($gift, $class);

        // what to do, in the bank, in Spanish
        $this->actingAs($ana)->get(route('bank.transfer', ['to' => 'friend']))->assertOk()
            ->assertSee('Envía el regalo')->assertSee('El banco comprueba que el nombre coincide con el número de cuenta', false);

        $send = fn (string $name, string $memo) => $this->actingAs($ana)->post(route('bank.transfer_store'), [
            'from_account' => 'Primary Savings Account', 'to' => 'friend', 'type' => 'now',
            'account_number' => $benAccount->primary_savings_account_number, 'beneficiary_name' => $name, 'amount' => 5, 'memo' => $memo,
        ]);
        // a name that isn't the account's: the bank keeps the money and says why
        $send('Benjamin Somebody', '¡Feliz cumpleaños!')->assertSessionHas('error', __('flash.no_beneficiary', [], 'es'));
        $this->assertFalse($this->done($ana, $gift));
        $send($ben->name, '¡Feliz cumpleaños!');
        $this->assertTrue($this->done($ana, $gift));
    }

    public function test_who_charged_me_this_is_in_the_bank_and_done_with_every_answer_right(): void
    {
        $class = SchoolClass::create(['sid' => 1, 'name' => '7A']);
        [$ana] = $this->student($class, ['preferred_language' => 'es']);
        // made by the migration, assigned from Engagement > Bank activities
        $activity = EasyActivity::where('type', 'bank_charges')->firstOrFail();
        $this->assertSame(['Junior', 'Rookie'], \App\Models\GradeLevel::whereIn('id', $activity->levels)->orderBy('sort_order')->pluck('name')->all());
        $this->assign($activity, $class);
        $this->assertSame(route('bank.activity', 'who-charged-me'), $activity->studentUrl());

        // the statement and its four questions, in Spanish, with the way back to the bank
        $page = $this->actingAs($ana)->get(route('bank.activity', 'who-charged-me'))->assertOk();
        $page->assertSeeInOrder(['Volver al banco', '¿Quién me ha cobrado esto?', 'Supermercado Zedmart (tarjeta)', 'Supermercado Zedmart (tarjeta)',
            'Café da Praça, Lisboa (tarjeta)'], false);
        // the questions go to the page's script, which sends the answers to the bank
        // (inside @js's JSON.parse('...'), every slash comes as \\\/)
        $page->assertSee(str_replace('/', '\\\\\\/', route('bank.activity.answers', 'who-charged-me')), false);
        // and the bank's home page shows it, with the way in
        $this->actingAs($ana)->get(route('bank.index'))->assertOk()->assertSee('¿Quién me ha cobrado esto?')
            ->assertSee('href="' . route('bank.activity', 'who-charged-me') . '"', false);
        // it isn't a Money Factory page
        $this->actingAs($ana)->get(route('education.money-factory.activity', 'who-charged-me'))->assertNotFound();

        $questions = Activities::questions('bank_charges', $ana->id);
        $wrong = array_map(fn ($q) => ($q['answer'] + 1) % 4, $questions);
        $this->actingAs($ana)->postJson(route('bank.activity.answers', 'who-charged-me'), ['answers' => $wrong])->assertOk()
            ->assertJson(['done' => false]);
        $this->assertFalse($this->done($ana, $activity));

        $right = array_column($questions, 'answer');
        $this->actingAs($ana)->postJson(route('bank.activity.answers', 'who-charged-me'), ['answers' => $right])->assertOk()
            ->assertJson(['right' => [true, true, true, true], 'done' => true]);
        $this->assertTrue($this->done($ana, $activity));
    }

    /** The statement adds up, and the three wrong charges are the ones the questions ask about. */
    public function test_the_statement_adds_up(): void
    {
        $stage = WhoChargedMe::stage(1);
        $this->assertCount(count(WhoChargedMe::LINES), $stage['lines']);
        $this->assertEqualsWithDelta(WhoChargedMe::START + array_sum(array_column(WhoChargedMe::LINES, 2)), $stage['end'], 0.001);
        $this->assertSame(2, collect(WhoChargedMe::LINES)->where(1, 'zedmart')->count());
        foreach (['es', 'fr', 'de'] as $locale) {
            app()->setLocale($locale);
            foreach (array_unique(array_column(WhoChargedMe::LINES, 1)) as $key) {
                $this->assertNotSame('money_tasks.charges.lines.' . $key, __('money_tasks.charges.lines.' . $key), "$locale $key");
            }
            foreach (['title', 'task', 'task_go', 'intro', 'q_twice', 'q_subscription', 'q_card', 'q_first', 'why_first'] as $key) {
                $this->assertNotSame(__('money_tasks.charges.' . $key, [], 'en'), __('money_tasks.charges.' . $key), "$locale $key");
            }
        }
    }
}
