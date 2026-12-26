<?php

namespace Tests\Feature\Admin;

use App\Models\Avatar;
use App\Models\SchoolClass;
use App\Models\SchoolDomain;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * The student's page in Admin (Users > Students): the School Admin opens, edits and gives a new password to the
 * students of their own school only. Found on 2026-12-25, while answering who can change a forgotten password.
 */
class StudentOfAnotherSchoolTest extends TestCase
{
    use RefreshDatabase;

    private SchoolDomain $school;
    private SchoolDomain $other;
    private User $student;

    protected function setUp(): void
    {
        parent::setUp();
        [$this->school, $this->other] = collect(['one', 'two'])->map(fn ($name) => SchoolDomain::create([
            'school_name' => 'School ' . $name, 'school_code' => 'S-' . $name, 'school_domain' => $name . '.example',
        ]))->all();
        $class = SchoolClass::create(['sid' => (string) $this->school->id, 'name' => '9A']);
        $this->student = User::factory()->create([
            'role' => 4, 'sid' => $this->school->id, 'grade' => $class->id, 'name' => 'Lia Moon', 'email' => 'lia@one.example',
            'password' => Hash::make('first-password'), 'avatar' => Avatar::create(['name' => 'a.svg'])->id,
        ]);
    }

    private function admin(SchoolDomain $school): User
    {
        return User::factory()->create(['role' => 2, 'sid' => $school->id]);
    }

    private function edit(array $changes = []): array
    {
        return $changes + ['fullName' => 'Lia Moon', 'school' => $this->student->sid, 'grade' => $this->student->grade, 'email' => 'lia@one.example'];
    }

    public function test_another_schools_admin_cannot_open_edit_or_give_a_password(): void
    {
        $this->actingAs($this->admin($this->other));

        $this->get('/admin/student/details/' . $this->student->id)->assertForbidden();
        $this->post('/admin/student/update-details/' . $this->student->id, $this->edit(['fullName' => 'Changed']))->assertForbidden();
        $this->post(route('admin.admin.student.reset-password', $this->student->id), ['password' => 'another-password'])->assertForbidden();

        $student = $this->student->fresh();
        $this->assertSame('Lia Moon', $student->name);
        $this->assertTrue(Hash::check('first-password', $student->password));
    }

    public function test_the_schools_own_admin_can(): void
    {
        SchoolClass::create(['sid' => (string) $this->other->id, 'name' => 'Class of the other school']);
        $this->actingAs($this->admin($this->school));

        $this->get('/admin/student/details/' . $this->student->id)->assertOk()->assertSee('Lia Moon')
            ->assertDontSee('School two')->assertDontSee('Class of the other school');
        $this->post('/admin/student/update-details/' . $this->student->id, $this->edit(['fullName' => 'Lia Sun']))->assertSessionHasNoErrors();
        $this->post(route('admin.admin.student.reset-password', $this->student->id), ['password' => 'another-password'])->assertSessionHasNoErrors();

        $student = $this->student->fresh();
        $this->assertSame('Lia Sun', $student->name);
        $this->assertTrue(Hash::check('another-password', $student->password));
    }

    public function test_a_school_admin_cannot_move_a_student_to_another_school_or_its_classes(): void
    {
        $theirs = SchoolClass::create(['sid' => (string) $this->other->id, 'name' => '8B']);
        $this->actingAs($this->admin($this->school));

        $this->post('/admin/student/update-details/' . $this->student->id, $this->edit(['school' => $this->other->id]));
        $this->assertSame((int) $this->school->id, (int) $this->student->fresh()->sid);

        $this->post('/admin/student/update-details/' . $this->student->id, $this->edit(['grade' => $theirs->id]))->assertSessionHasErrors('grade');
        $this->assertSame((int) $this->student->grade, (int) $this->student->fresh()->grade);
    }

    public function test_the_super_admin_moves_a_student_to_a_class_of_the_new_school(): void
    {
        $theirs = SchoolClass::create(['sid' => (string) $this->other->id, 'name' => '8B']);
        $this->actingAs(User::factory()->create(['role' => 1]));

        // the class must be one of the school chosen
        $this->post('/admin/student/update-details/' . $this->student->id, $this->edit(['school' => $this->other->id]))->assertSessionHasErrors('grade');
        $this->post('/admin/student/update-details/' . $this->student->id, $this->edit(['school' => $this->other->id, 'grade' => $theirs->id]))->assertSessionHasNoErrors();

        $student = $this->student->fresh();
        $this->assertSame([(int) $this->other->id, (int) $theirs->id], [(int) $student->sid, (int) $student->grade]);
    }

    public function test_the_student_page_never_changes_an_account_that_is_not_a_students(): void
    {
        $boss = User::factory()->create(['role' => 1, 'email' => 'boss@one.example', 'password' => Hash::make('first-password')]);

        foreach ([$this->admin($this->school), User::factory()->create(['role' => 1])] as $viewer) {
            $this->actingAs($viewer);
            $this->assertContains($this->post('/admin/student/update-details/' . $boss->id, $this->edit(['email' => 'mine@one.example']))->status(), [403, 404]);
            $this->assertContains($this->post(route('admin.admin.student.reset-password', $boss->id), ['password' => 'another-password'])->status(), [403, 404]);
        }

        $this->assertSame('boss@one.example', $boss->fresh()->email);
        $this->assertTrue(Hash::check('first-password', $boss->fresh()->password));
    }
}
