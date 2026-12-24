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
        [$me, $two, $three] = User::factory()->count(3)->create(['role' => 4, 'sid' => 9704, 'grade' => 2]);
        $other = User::factory()->create(['role' => 4, 'sid' => 9704, 'grade' => 3]);
        $log = fn ($user, $mood) => MoodLog::create(['user_id' => $user->id, 'sid' => 9704, 'mood' => $mood, 'energy' => 5, 'pleasantness' => 5, 'created_at' => now()]);
        $log($me, 'nervous');
        $log($two, 'calm');
        $log($three, 'calm');
        $log($other, 'furious');   // another class: not in this city

        $this->actingAs($me);
        $month = app(\App\Services\CityMood::class)->thisMonth($me);
        $this->assertSame('calm', $month['dominantMood']);
        $this->assertSame(3, $month['students']);
        $this->assertSame(['HC' => 0, 'HU' => 33, 'LC' => 67, 'LU' => 0], $month['corners']);

        $page = $this->get('/city-mood')->assertOk()->viewData('cityMonths')[0];
        $this->assertSame($month, array_intersect_key($page, $month));

        $this->get('/education/main-hall')->assertOk()
            ->assertSee('City mood: Calm')->assertSee('3 check-ins · 3 students')->assertSee('67%')->assertSee('33%')->assertDontSee('41%');
        $this->get('/dashboard')->assertOk()->assertViewHas('mood', fn ($mood) => $mood['city_mood']['label'] === 'Calm' && $mood['my_mood']['label'] === 'Nervous');
    }

    public function test_old_check_ins_count_in_their_own_corner_of_the_mood_meter(): void
    {
        // "calm" used to be saved with energy 6 and "joyful" with 5 and 5
        $user = User::factory()->create(['role' => 4, 'sid' => 9705, 'grade' => 2]);
        MoodLog::create(['user_id' => $user->id, 'sid' => 9705, 'mood' => 'calm', 'energy' => 6, 'pleasantness' => 9, 'created_at' => now()]);

        $month = app(\App\Services\CityMood::class)->thisMonth($user);

        $this->assertSame('LC', $month['corner']);
        $this->assertSame(4.0, $month['avgEnergy']);
    }

    public function test_city_hall_says_when_nobody_has_checked_in(): void
    {
        $user = User::factory()->create(['role' => 4, 'sid' => 9706, 'grade' => 2]);

        $this->actingAs($user)->get('/education/main-hall')->assertOk()->assertSee('Nobody has logged their mood this month yet');
    }
}
