<?php

namespace Tests\Feature;

use App\Models\BankAccount;
use App\Models\ConsumerSurvey;
use App\Models\Grade;
use App\Models\Mailbox;
use App\Models\SchoolClass;
use App\Models\Supermarket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Small things found while filming the first video (2026-12-28):
 * a tutor without a nickname was shown as "None assigned", and every
 * student had the same invented address and a real person's name as the
 * example at the till.
 */
class NamesAndAmountsOnScreenTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_tutor_without_a_nickname_is_shown_by_name(): void
    {
        $grade = Grade::create(['name' => 'Grade 9']);
        $class = SchoolClass::create(['name' => '9A', 'grade_id' => $grade->id, 'sid' => 1]);
        $tutor = User::factory()->create(['role' => 3, 'sid' => 1, 'name' => 'Robin Example', 'nickname' => null]);
        $tutor->tutoredClasses()->attach($class->id);
        User::factory()->create(['role' => 4, 'sid' => 1, 'grade' => $class->id]);
        $admin = User::factory()->create(['role' => 1]);

        foreach (['/admin/student', '/admin/grade', "/admin/grades/{$grade->id}/general-information"] as $page) {
            $this->actingAs($admin)->get($page)->assertOk()->assertSee('Robin Example');
        }

        $this->actingAs($tutor)->get('/admin/my-students')->assertOk()->assertDontSee('None assigned');
    }

    public function test_the_till_shows_the_students_own_address_and_no_real_persons_name(): void
    {
        $student = User::factory()->create(['role' => 4, 'sid' => 1, 'grade' => null, 'address' => '7 Test Avenue, Zedville']);
        BankAccount::create([
            'student_id' => $student->id, 'sid' => 1,
            'student_name' => $student->name, 'student_email' => $student->email,
        ]);
        $chicken = Supermarket::create(['product_name' => 'Chicken', 'type' => 'omnivore', 'category' => 'Needs', 'price' => 10, 'quantity' => 1]);
        ConsumerSurvey::create([
            'user_id' => $student->id, 'sid' => 1, 'diet' => 'omnivore',
            'groceries' => [['id' => $chicken->id, 'name' => 'Chicken', 'unit_price' => 10, 'quantity' => 1, 'total_price' => 10]],
            'basket_cost' => 10, 'lunch' => 0, 'transport' => 0, 'activities' => 0, 'restaurants' => 0, 'total_cost' => 10,
        ]);

        $pages = [
            route('supermarket.supermarket', 'omnivore'),
            route('education.spending-tracker', 'tech-hub'),
            route('spendingactivities.spending-tracker', 'tech-hub') . '?activity_id=1',
        ];
        foreach ($pages as $page) {
            $this->actingAs($student)->get($page)->assertOk()
                ->assertSee('7 Test Avenue, Zedville')
                ->assertDontSee('Goldstein')
                ->assertDontSee('Discretionary');
        }
    }

    public function test_the_preview_of_a_letter_is_plain_text(): void
    {
        $student = User::factory()->create(['role' => 4, 'sid' => 1]);
        Mailbox::create([
            'student_id' => $student->id, 'subject' => 'Welcome', 'type' => 'primary', 'read' => 0,
            'content' => '<p>You&#039;re officially a citizen &amp; a saver</p>',
        ]);

        $html = $this->actingAs($student)->get(route('profile.mailbox'))->assertOk()->getContent();

        $this->assertStringNotContainsString('&amp;#039;', $html); // a reader would see the code &#039;
        $this->assertStringNotContainsString('&amp;amp;', $html);
    }
}
