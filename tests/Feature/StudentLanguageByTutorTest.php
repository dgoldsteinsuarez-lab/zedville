<?php

namespace Tests\Feature;

use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\User;
use App\Support\StudentLanguage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The language and the level of one student (Daniel, 2026-12-25: "el tutor puede elegir entre qué idioma
 * ponerle al alumno, igual con que si le pone nivel básico o nivel nativo"): App\Support\StudentLanguage.
 */
class StudentLanguageByTutorTest extends TestCase
{
    use RefreshDatabase;

    private function schoolClass(array $language = [], string $sid = '1'): SchoolClass
    {
        $grade = Grade::create(['sid' => $sid, 'name' => 'Grade ' . uniqid(), 'grade_level_id' => GradeLevel::where('name', 'Rookie')->value('id')]);

        return SchoolClass::create($language + ['sid' => $sid, 'grade_id' => $grade->id, 'name' => 'Class ' . uniqid(),
            'language_mode' => 'free', 'default_language' => 'en', 'language_level' => 'standard']);
    }

    private function student(SchoolClass $class, array $with = []): User
    {
        return User::factory()->create($with + ['role' => 4, 'sid' => $class->sid, 'grade' => $class->id]);
    }

    private function tutorOf(SchoolClass $class): User
    {
        $tutor = User::factory()->create(['role' => 3, 'sid' => $class->sid]);
        $tutor->tutoredClasses()->attach($class->id);

        return $tutor;
    }

    private function save(User $by, array $students)
    {
        return $this->actingAs($by)->from(url('admin/my-students'))->put(route('admin.student-languages'), ['students' => $students]);
    }

    public function test_a_tutor_gives_one_student_another_language_and_level_and_the_rest_keep_the_class_s(): void
    {
        $class = $this->schoolClass(['language_mode' => 'locked', 'default_language' => 'es']);
        [$ana, $leo] = [$this->student($class, ['name' => 'Ana']), $this->student($class, ['name' => 'Leo'])];
        $tutor = $this->tutorOf($class);

        $this->actingAs($tutor)->get(route('admin.tutor.my-students'))->assertOk()
            ->assertSee('Students with their own language')->assertSee('As the class (Español)')->assertSee('Native level');

        $this->save($tutor, [$ana->id => ['language' => 'de', 'level' => 'beginner'], $leo->id => ['language' => '', 'level' => '']])
            ->assertRedirect()->assertSessionHas('success', 'Language saved. With their own: Ana (Deutsch · Beginner (A2/B1)).');

        // Ana sees German for beginners, although the class has only Spanish
        $this->actingAs($ana->fresh())->get(route('dashboard'))->assertOk()->assertSee('<html lang="de" translate="no">', false)
            ->assertSee('Dein Tutor gibt dir neue Aktivitäten.');
        $this->actingAs($ana->fresh())->post(route('language.switch'), ['language' => 'en'])->assertForbidden();
        $this->actingAs($leo->fresh())->get(route('dashboard'))->assertOk()->assertSee('<html lang="es" translate="no">', false)
            ->assertSee('Cuando tu tutor asigne una nueva actividad');

        // back to the class's
        $this->save($tutor, [$ana->id => ['language' => '', 'level' => '']])
            ->assertSessionHas('success', 'Language saved. Ana has the language of the class.');
        $this->assertSame(['es', 'standard'], array_slice(array_values(StudentLanguage::of($ana->fresh())), 0, 2));
    }

    public function test_only_the_level_can_be_another_one(): void
    {
        $class = $this->schoolClass(['default_language' => 'es']);
        $student = $this->student($class, ['name' => 'Ana', 'preferred_language' => 'fr']);

        $this->save($this->tutorOf($class), [$student->id => ['language' => '', 'level' => 'beginner']])->assertSessionHasNoErrors();

        // the language the student picked is kept: only the level was chosen
        $this->assertSame(['language' => 'fr', 'level' => 'beginner', 'locked' => false, 'picked' => true], StudentLanguage::of($student->fresh()));
    }

    public function test_in_a_class_that_lets_students_switch_the_tutor_s_language_is_where_they_start(): void
    {
        $class = $this->schoolClass();
        $student = $this->student($class, ['preferred_language' => 'fr']);
        $tutor = $this->tutorOf($class);

        $this->save($tutor, [$student->id => ['language' => 'es', 'level' => '']])->assertSessionHasNoErrors();
        $this->assertSame('es', StudentLanguage::of($student->fresh())['language']);

        // the student may still switch, and saving the list again starts them in the tutor's
        $this->actingAs($student->fresh())->post(route('language.switch'), ['language' => 'de'])->assertRedirect();
        $this->assertSame(['de', true], [StudentLanguage::of($student->fresh())['language'], StudentLanguage::of($student->fresh())['picked']]);
        $this->actingAs($tutor)->get(route('admin.tutor.my-students'))->assertSee('(own choice)');
        $this->save($tutor, [$student->id => ['language' => 'es', 'level' => '']]);
        $this->assertSame('es', StudentLanguage::of($student->fresh())['language']);
    }

    public function test_there_is_no_hybrid_english(): void
    {
        $class = $this->schoolClass(['default_language' => 'es', 'language_level' => 'hybrid']);
        [$english, $french] = [$this->student($class), $this->student($class)];

        $this->save($this->tutorOf($class), [$english->id => ['language' => 'en', 'level' => 'hybrid'], $french->id => ['language' => 'fr', 'level' => 'hybrid']])
            ->assertSessionHasNoErrors();

        $this->assertSame('beginner', $english->fresh()->tutor_language_level);
        $this->assertSame(['fr', 'hybrid'], array_slice(array_values(StudentLanguage::of($french->fresh())), 0, 2));
        // and as the class, in English: for beginners
        $this->save($this->tutorOf($class), [$english->id => ['language' => 'en', 'level' => '']]);
        $this->assertSame(['en', 'beginner'], array_slice(array_values(StudentLanguage::of($english->fresh())), 0, 2));
    }

    public function test_each_one_only_for_their_own_students(): void
    {
        [$mine, $other] = [$this->schoolClass(), $this->schoolClass([], '2')];
        [$student, $stranger] = [$this->student($mine), $this->student($other)];
        $german = ['language' => 'de', 'level' => ''];

        $this->save($this->tutorOf($mine), [$student->id => $german, $stranger->id => $german])->assertForbidden();
        $this->save($student, [$student->id => $german])->assertForbidden();
        $this->assertSame([null, null], [$student->fresh()->tutor_language, $stranger->fresh()->tutor_language]);

        // the admins, from the student's page
        $this->save(User::factory()->create(['role' => 2, 'sid' => '1']), [$stranger->id => $german])->assertForbidden();
        $this->save(User::factory()->create(['role' => 2, 'sid' => '1']), [$student->id => $german])->assertSessionHas('success');
        $this->save(User::factory()->create(['role' => 1]), [$stranger->id => $german])->assertSessionHas('success');
        $this->assertSame(['de', 'de'], [$student->fresh()->tutor_language, $stranger->fresh()->tutor_language]);
        $this->actingAs(User::factory()->create(['role' => 1]))->get(url('admin/my-students/' . $student->id))->assertOk()->assertSee('sees Zedville in Deutsch');

        $this->save($this->tutorOf($mine), [$student->id => ['language' => 'it', 'level' => 'expert']])
            ->assertSessionHasErrors(["students.{$student->id}.language", "students.{$student->id}.level"]);
    }
}
