<?php

namespace Tests\Feature;

use App\Models\CityProposal;
use App\Models\Grade;
use App\Models\SchoolClass;
use App\Models\SchoolDomain;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Daniel, 2026-12-30: «we should remove City Name, because that means that the system would need to exchange it. City Quote is ok, but
 * where do you put it? … several? like Dashboard and City Map».
 */
class CityQuoteTest extends TestCase
{
    use RefreshDatabase;

    /** Where a student reads it. */
    private const PLACES = ['/dashboard', '/education/city', '/education/main-hall'];

    private function student(string $grade = 'Grade 8', string $nickname = 'Riley'): User
    {
        $school = SchoolDomain::first() ?? SchoolDomain::create(['school_name' => 'Test School', 'school_code' => 'TS1', 'school_domain' => 'test.example']);
        $class = SchoolClass::create(['name' => '8A', 'sid' => (string) $school->id, 'grade_id' => Grade::firstOrCreate(['sid' => (string) $school->id, 'name' => $grade])->id]);

        return User::factory()->create(['role' => 4, 'sid' => $school->id, 'grade' => $class->id, 'nickname' => $nickname, 'name' => 'Realname']);
    }

    private function choose(User $by, string $text): CityProposal
    {
        return CityProposal::create(['sid' => $by->sid, 'grade_id' => $by->gradeRelation->grade_id, 'type' => 'quote', 'value' => $text, 'proposed_by' => $by->id, 'status' => 'approved', 'reviewed_at' => now()]);
    }

    public function test_zedvilles_own_quote_is_on_the_three_pages_until_the_grade_has_one(): void
    {
        $student = $this->student();
        foreach (['en' => '“A budget is telling your money where to go', 'es' => '«Un presupuesto es decirle a tu dinero', 'fr' => "«\u{00A0}Un budget, c&#039;est dire", 'de' => '„Ein Budget heißt, deinem Geld zu sagen'] as $language => $words) {
            $student->forceFill(['preferred_language' => $language])->save();
            foreach (self::PLACES as $place) {
                $this->actingAs($student)->get($place)->assertOk()->assertSee($words, false)->assertSee('John C. Maxwell');
            }
        }
    }

    public function test_the_one_the_tutor_chooses_is_read_by_the_whole_grade_with_a_nickname_and_by_nobody_else(): void
    {
        $riley = $this->student();
        [$classmate, $elsewhere] = [$this->student('Grade 8', 'Kim'), $this->student('Grade 9', 'Max')];
        $this->choose($riley, 'Save first, spend later');

        foreach (self::PLACES as $place) {
            $this->actingAs($classmate)->get($place)->assertOk()->assertSee('“Save first, spend later”')->assertSee('Proposed by Riley')->assertDontSee('Realname')->assertDontSee('A budget is telling your money');
            $this->actingAs($elsewhere)->get($place)->assertOk()->assertDontSee('Save first, spend later')->assertSee('A budget is telling your money');
        }
    }

    public function test_a_student_proposes_one_at_a_time_and_only_a_quote(): void
    {
        $riley = $this->student();
        $send = fn (string $text) => $this->actingAs($riley)->postJson(route('education.city-proposal.create'), ['value' => $text, 'type' => 'name']);

        $send(str_repeat('a', CityProposal::LONGEST + 1))->assertStatus(422);
        $send('  “” ')->assertStatus(422);
        $send("  «Save first,\n spend later» ")->assertOk()->assertJson(['success' => true]);
        $this->assertSame([['quote', 'Save first, spend later', 'pending']], CityProposal::all()->map(fn ($one) => [$one->type, $one->value, $one->status])->all());
        $send('Another one')->assertJson(['success' => false, 'message' => 'You already have a quote waiting for your Tutor.']);

        // it waits in the Civic Chamber, and the city still has the one it had
        $this->get('/education/civic-chamber?topic=city-quote')->assertOk()->assertSee('Your Tutor is looking at it: “Save first, spend later”')->assertDontSee('id="city-quote-form"', false);
        $this->get('/dashboard')->assertDontSee('Save first, spend later');
    }

    public function test_the_city_is_always_called_zedville(): void
    {
        $riley = $this->student();
        // one of the names proposed before this day: it changes nothing any more
        $this->actingAs($riley)->get('/education/main-hall')->assertOk()->assertSee('<div class="ch-city-name">Zedville</div>', false)->assertDontSee('city-name\'', false)->assertDontSee('topic=city-name', false);
        $this->get('/education/civic-chamber')->assertOk()->assertSee('City quote')->assertDontSee('City name')->assertSee('Propose a quote for Zedville');
        $this->get('/dashboard')->assertSee(route('education.city'), false);
    }
}
