<?php

namespace Tests\Feature;

use App\Models\ConsumerSurvey;
use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\CityBasket;
use App\Services\Finhero\Inflation\MyBasket;
use App\Services\PriceRise;
use App\Support\Level;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The city basket is a whole month of one citizen (Daniel, 2026-12-24: "the
 * city basket price must be a mistake": it was the groceries only): the bills
 * and the class's average shopping, before and after the price rise.
 */
class CityBasketTest extends TestCase
{
    use RefreshDatabase;

    /** The bills of a month: rent 580, school 1000, electricity 75, water 45, internet 20. */
    private const BILLS = 1720.0;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::create(2026, 5, 10, 10, 0, 0, 'Europe/Berlin'));
        Level::flush();
        PriceRise::flush();
    }

    private function schoolClass(string $level): SchoolClass
    {
        $grade = Grade::create(['sid' => '1', 'name' => $level . uniqid(), 'grade_level_id' => GradeLevel::where('name', $level)->value('id')]);

        return SchoolClass::create(['sid' => '1', 'name' => 'Class ' . uniqid(), 'grade_id' => $grade->id]);
    }

    private function student(SchoolClass $class): User
    {
        return User::factory()->create(['role' => 4, 'sid' => '1', 'grade' => $class->id, 'created_at' => '2026-03-01']);
    }

    private function survey(User $user, float $groceries, float $transport, string $month = 'Apr-2026'): ConsumerSurvey
    {
        return ConsumerSurvey::create(['user_id' => $user->id, 'sid' => '1', 'diet' => 'omnivore', 'survey_month' => $month, 'groceries' => [],
            'basket_cost' => $groceries, 'lunch' => 20, 'transport' => $transport, 'activities' => 50, 'restaurants' => 30, 'total_cost' => $groceries + $transport + 100]);
    }

    public function test_the_basket_is_the_bills_and_the_classes_average_shopping(): void
    {
        $class = $this->schoolClass('Rookie');
        $viewer = $this->student($class);
        $this->survey($viewer, 100, 80);
        $this->survey($this->student($class), 140, 40);
        $this->survey($viewer, 900, 900, 'Jun-2026');                              // next month's survey doesn't count yet
        $this->survey($this->student($this->schoolClass('Rookie')), 999, 999);     // another class
        ConsumerSurvey::create(['user_id' => $this->student($class)->id, 'sid' => '1', 'survey_month' => 'Apr-2026']);   // skipped

        $basket = CityBasket::for($viewer);

        $this->assertSame(2, $basket['students']);
        $this->assertSame(self::BILLS + 120 + 60 + 100, $basket['now']);
        $this->assertSame(['school' => 1020.0, 'home' => 720.0, 'food' => 120.0, 'fun' => 80.0, 'transport' => 60.0], $basket['parts']);
        $this->assertFalse($basket['risen']);
        $this->assertSame(0.0, $basket['pct']);
    }

    public function test_without_surveys_it_is_a_typical_students_month(): void
    {
        $basket = CityBasket::for($this->student($this->schoolClass('Rookie')));

        $this->assertSame(0, $basket['students']);
        $this->assertSame(self::BILLS + array_sum(MyBasket::TYPICAL), $basket['now']);
    }

    public function test_the_same_basket_costs_about_5_percent_more_after_the_price_rise(): void
    {
        // the school year starts on 1 April: May is the Intermediate's second month
        $basket = CityBasket::for($this->student($this->schoolClass('Intermediate')));

        $this->assertTrue($basket['risen']);
        $this->assertSame(self::BILLS + array_sum(MyBasket::TYPICAL), $basket['before']);
        $this->assertEqualsWithDelta(PriceRise::INDEX, $basket['pct'], 0.5);
        $this->assertEqualsWithDelta($basket['now'], array_sum($basket['parts']), 0.02);
    }

    public function test_the_city_page_shows_the_whole_month(): void
    {
        $student = $this->student($this->schoolClass('Rookie'));

        $this->actingAs($student)->get('/education/city')->assertOk()
            ->assertSee('What one citizen pays in a month')
            ->assertSee(zeds(self::BILLS + array_sum(MyBasket::TYPICAL)))
            ->assertSee('a month, for a typical student')
            ->assertSee('0% inflation');
    }
}
