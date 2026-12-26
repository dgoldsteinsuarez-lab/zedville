<?php

namespace Tests\Feature;

use App\Models\MoodLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Baseline coverage for MoodController - written while extracting it
 * (saveMode/getMoodCoordinates/city_mood/getMoodData) out of
 * ProfileController (planning.md Phase 3 #4). Previously uncovered.
 * getMoodData() and city_mood() were byte-for-byte identical except for
 * the final return (a view vs. the raw array) - consolidated into one
 * method as part of the move.
 */
class MoodTest extends TestCase
{
    use RefreshDatabase;

    public function test_save_mode_records_the_correct_energy_and_pleasantness(): void
    {
        $user = User::factory()->create(['role' => 4, 'sid' => 9701]);

        $response = $this->actingAs($user)->postJson('/profile/save-mood', ['mood' => 'happy']);

        $response->assertOk();
        $this->assertDatabaseHas('mood_logs', [
            'user_id' => $user->id,
            'mood' => 'happy',
            'energy' => 8,
            'pleasantness' => 9,
        ]);
    }

    public function test_save_mode_rejects_a_second_submission_the_same_day(): void
    {
        $user = User::factory()->create(['role' => 4, 'sid' => 9702]);
        MoodLog::create(['user_id' => $user->id, 'sid' => 9702, 'mood' => 'calm', 'energy' => 6, 'pleasantness' => 9, 'created_at' => now()]);

        $response = $this->actingAs($user)->postJson('/profile/save-mood', ['mood' => 'happy']);

        $response->assertOk();
        $response->assertJson(['message' => 'Mood already submitted today']);
        $this->assertEquals(1, MoodLog::where('user_id', $user->id)->count());
    }

    public function test_city_mood_page_renders_with_todays_log(): void
    {
        $user = User::factory()->create(['role' => 4, 'sid' => 9703, 'grade' => 1]);
        MoodLog::create(['user_id' => $user->id, 'sid' => 9703, 'mood' => 'happy', 'energy' => 8, 'pleasantness' => 9, 'created_at' => now()]);

        $response = $this->actingAs($user)->get('/city-mood');

        $response->assertOk();
        $response->assertViewHas('todayMyLog', fn ($log) => $log['mood'] === 'happy');
    }

    /** Daniel, 2026-12-24: City Hall showed made-up shares that didn't match the City Mood page. */
    public function test_city_hall_city_mood_and_the_dashboard_say_the_same(): void
    {
        [$me, $two, $three, $four, $five] = User::factory()->count(5)->create(['role' => 4, 'sid' => 9704, 'grade' => 2]);
        $other = User::factory()->create(['role' => 4, 'sid' => 9704, 'grade' => 3]);
        $log = fn ($user, $mood) => MoodLog::create(['user_id' => $user->id, 'sid' => 9704, 'mood' => $mood, 'energy' => 5, 'pleasantness' => 5, 'created_at' => now()]);
        $log($me, 'nervous');
        $log($two, 'calm');
        $log($three, 'calm');
        $log($four, 'calm');
        $log($other, 'furious');   // another class: not in this city
        $this->actingAs($me);
        $this->assertNull(app(\App\Services\CityMood::class)->thisMonth($me), 'with four, a percentage would tell how one of them feels');
        $log($five, 'happy');

        $month = app(\App\Services\CityMood::class)->thisMonth($me);
        $this->assertSame('calm', $month['dominantMood']);
        $this->assertSame(5, $month['students']);
        $this->assertSame(['HC' => 20, 'HU' => 20, 'LC' => 60, 'LU' => 0], $month['corners']);

        $page = $this->get('/city-mood')->assertOk()->viewData('cityMonths')[0];
        $this->assertSame($month, array_intersect_key($page, $month));

        $this->get('/education/main-hall')->assertOk()
            ->assertSee('City mood: Calm')->assertSee('5 check-ins · 5 students')->assertSee('60%')->assertSee('20%')->assertDontSee('41%');
        $this->get('/dashboard')->assertOk()->assertViewHas('mood', fn ($mood) => $mood['city_mood']['label'] === 'Calm' && $mood['my_mood']['label'] === 'Nervous');
    }

    public function test_old_check_ins_count_in_their_own_corner_of_the_mood_meter(): void
    {
        // "calm" used to be saved with energy 6 and "joyful" with 5 and 5
        $students = User::factory()->count(5)->create(['role' => 4, 'sid' => 9705, 'grade' => 2]);
        $user = $students[0];
        $students->each(fn ($student) => MoodLog::create(['user_id' => $student->id, 'sid' => 9705, 'mood' => 'calm', 'energy' => 6, 'pleasantness' => 9, 'created_at' => now()]));

        $month = app(\App\Services\CityMood::class)->thisMonth($user);

        $this->assertSame('LC', $month['corner']);
        $this->assertSame(4.0, $month['avgEnergy']);
    }

    public function test_city_hall_says_from_how_many_students_the_mood_appears(): void
    {
        $user = User::factory()->create(['role' => 4, 'sid' => 9706, 'grade' => 2]);

        $this->actingAs($user)->get('/education/main-hall')->assertOk()->assertSee(__('cityhall.mood_none'));
    }

    /** The mood is the student's own (Daniel, 2026-12-26, privacy): nobody has to answer, and each school decides about it. */
    public function test_the_question_can_be_skipped_and_the_school_can_switch_it_off(): void
    {
        $school = \App\Models\SchoolDomain::create(['school_name' => 'Moon School', 'school_code' => 'MOON', 'school_phone' => '', 'school_domain' => 'moon.example']);
        $user = User::factory()->create(['role' => 4, 'sid' => $school->id, 'grade' => 2]);
        $this->actingAs($user);
        $asks = fn () => str_contains($this->get('/dashboard')->assertOk()->getContent(), 'name="modeemoji"');

        $this->assertTrue($asks());
        $this->postJson('/profile/skip-mood')->assertOk();
        $this->assertFalse($asks(), 'not again today');
        $this->assertSame(0, MoodLog::count());

        // every mood of the window is one that can be saved, and nothing else is
        $page = $this->withSession(['mood_skipped' => null])->get('/dashboard')->getContent();
        preg_match_all('/name="modeemoji"[^>]*value="([^"]+)"|value="([^"]+)"[^>]*name="modeemoji"/', $page, $found);
        $offered = array_unique(array_filter(array_merge($found[1], $found[2])));
        $this->assertNotEmpty($offered);
        $this->assertSame([], array_values(array_diff(array_map([\App\Services\CityMood::class, 'key'], $offered), array_keys(\App\Services\CityMood::MOODS))));
        $this->postJson('/profile/save-mood', ['mood' => 'My telephone is 600'])->assertStatus(422);

        $school->update(['mood' => 'off']);
        cache()->store('array')->flush();
        $this->assertFalse($asks());
        $this->postJson('/profile/save-mood', ['mood' => 'happy'])->assertForbidden();
        $this->get('/city-mood')->assertRedirect(route('dashboard'));
    }

    public function test_tutors_see_moods_only_if_the_school_has_chosen_it(): void
    {
        $school = \App\Models\SchoolDomain::create(['school_name' => 'Moon School', 'school_code' => 'MOON', 'school_phone' => '', 'school_domain' => 'moon.example']);
        $class = \App\Models\SchoolClass::create(['name' => 'A', 'sid' => $school->id, 'status' => 1, 'classCode' => '123456']);
        $student = User::factory()->create(['role' => 4, 'sid' => $school->id, 'grade' => $class->id]);
        $tutor = User::factory()->create(['role' => 3, 'sid' => $school->id]);
        \Illuminate\Support\Facades\DB::table('class_tutor')->insert(['class_id' => $class->id, 'user_id' => $tutor->id]);
        MoodLog::create(['user_id' => $student->id, 'sid' => $school->id, 'mood' => 'hopeless', 'energy' => 2, 'pleasantness' => 1, 'created_at' => now()]);

        $page = fn () => $this->actingAs($tutor)->get('/admin/my-students/' . $student->id)->assertOk()->getContent();
        $this->assertStringNotContainsStringIgnoringCase('hopeless', $page());
        $this->assertStringNotContainsStringIgnoringCase('hopeless', $this->get('/admin/my-students')->assertOk()->getContent());

        $school->update(['mood' => 'tutor']);
        cache()->store('array')->flush();
        $this->assertStringContainsStringIgnoringCase('hopeless', $page());
        $this->assertStringContainsStringIgnoringCase('hopeless', $this->get('/admin/my-students')->assertOk()->getContent());
    }

    /** The first three places are for the classmates: a tutor sees each student's best result. */
    public function test_a_tutor_sees_the_pisa_practice_of_each_student(): void
    {
        $class = \App\Models\SchoolClass::create(['name' => 'B', 'sid' => 9706, 'status' => 1, 'classCode' => '223456']);
        $student = User::factory()->create(['role' => 4, 'sid' => 9706, 'grade' => $class->id]);
        $tutor = User::factory()->create(['role' => 3, 'sid' => 9706]);
        $db = fn ($table) => \Illuminate\Support\Facades\DB::table($table);
        $db('class_tutor')->insert(['class_id' => $class->id, 'user_id' => $tutor->id]);
        $category = \App\Models\CurriculumCategory::create(['name' => 'PISA trial', 'is_pisa_practice' => true]);
        $item = \App\Models\CurriculumItem::create(['category_id' => $category->id, 'title' => 'The trial receipt', 'type' => 'quiz', 'is_active' => true]);
        foreach ([1, 3] as $score) {
            $db('curriculum_attempts')->insert(['item_id' => $item->id, 'student_id' => $student->id, 'score' => $score, 'total_questions' => 4, 'completed_at' => now()]);
        }

        $this->actingAs($tutor)->get('/admin/my-students')->assertOk()->assertSee('75% right');
        $this->get('/admin/my-students/' . $student->id)->assertOk()->assertSee('The trial receipt')->assertSee('3/4');
    }
}
