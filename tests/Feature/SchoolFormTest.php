<?php

namespace Tests\Feature;

use App\Models\ClassSpendingMonth;
use App\Models\Grade;
use App\Models\SchoolClass;
use App\Models\SchoolDomain;
use App\Models\SchoolForm;
use App\Models\SchoolHoliday;
use App\Models\SchoolMonthSetting;
use App\Models\User;
use App\Services\SchoolSetup;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The form a school fills in before it starts, and the school created from its answers (Daniel, 2026-12-25:
 * "cuando hable con escuelas, necesito que rellenen un formulario, por ejemplo, con cuántos minutos al mes
 * dispondrán, el idioma o si los alumnos pueden cambiar de idioma, para cada clase").
 */
class SchoolFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-25 10:00');
    }

    private function answers(array $school = [], ?array $classes = null): array
    {
        $class = ['name' => '9A', 'level' => 'rookie', 'students' => 25, 'first' => '2027-01', 'minutes' => '45', 'years' => 'one', 'language' => 'es',
            'language_level' => 'beginner', 'switch' => 'no', 'tutor_name' => 'Marta Prueba', 'tutor_email' => 'marta@colegio.example'];

        return [
            'school' => $school + ['name' => 'Colegio San José', 'city' => 'Bogotá', 'country' => 'Colombia', 'timezone' => 'America/Bogota', 'start_month' => 2,
                'end_month' => 11, 'domain' => 'https://www.Colegio.example/inicio', 'contact_name' => 'Ana', 'contact_email' => 'ana@colegio.example', 'mood' => 'class'],
            'classes' => array_map(fn ($own) => $own + $class, $classes ?? [[]]),
            'notes' => 'Vacaciones en junio.',
        ];
    }

    private function answered(array $school = [], ?array $classes = null): SchoolForm
    {
        $form = SchoolForm::start('San José', 'es');
        $this->post(route('school-form.store', $form->token), $this->answers($school, $classes))->assertSessionHasNoErrors()->assertRedirect($form->link());

        return $form->fresh();
    }

    public function test_a_school_answers_in_its_language_and_can_change_its_answers(): void
    {
        $form = SchoolForm::start('San José', 'es');

        $this->get($form->link())->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('Zedville en su centro')->assertSee('45 minutos: dos sesiones')->assertSee('¿Puede el alumnado cambiar de idioma?')->assertSee('Rookie (de 14 a 15 años)');

        // what is missing or wrong, in the form's language, and nothing kept
        $this->post(route('school-form.store', $form->token), $this->answers(['domain' => 'gmail.com', 'name' => ''], [['minutes' => 'more', 'years' => ''], []]))
            ->assertSessionHasErrors(['school.name' => 'Nombre del centro: falta la respuesta.', 'classes.0.years' => 'Clase 1, ¿Cuántos cursos en el Rookie?: falta la respuesta.',
                'classes.0.minutes_more', 'school.domain', 'classes.1.name' => 'Hay dos clases con el mismo nombre.']);
        $this->assertNull($form->fresh()->sent_at);
        $this->get($form->link())->assertSee('Revise estas respuestas:');

        $form = $this->answered([], [[], ['name' => '10B', 'level' => 'intermediate', 'minutes' => 'more', 'minutes_more' => 90, 'language' => 'en', 'language_level' => 'hybrid', 'switch' => 'yes']]);
        [$a, $b] = $form->classes();
        $this->assertSame('colegio.example', $form->answers['school']['domain']);
        $this->assertSame([45, 'one', 'beginner'], [$a['minutes'], $a['years'], $a['language_level']]);
        $this->assertSame([90, null, 'beginner'], [$b['minutes'], $b['years'], $b['language_level']]); // no years outside the Rookie, no hybrid English
        $this->assertArrayNotHasKey('minutes_more', $b);

        $this->get($form->link())->assertOk()->assertSee('Ya tenemos sus respuestas')->assertSee('10B')->assertSee('90 minutos')->assertSee('No, solo este idioma')->assertDontSee('data-pattern', false);
        $this->get($form->link() . '?edit=1')->assertOk()->assertSee('value="Colegio San José"', false)->assertSee('value="90"', false);

        $this->post(route('school-form.store', $form->token), $this->answers([], [['minutes' => '60']]))->assertSessionHasNoErrors();
        $this->assertSame([60], array_column($form->fresh()->classes(), 'minutes'));
    }

    public function test_another_language_keeps_what_was_written(): void
    {
        $form = SchoolForm::start('San José', 'es');

        $this->post(route('school-form.language', $form->token), ['lang' => 'de'] + $this->answers(['name' => 'A medias']))->assertRedirect($form->link());

        $this->get($form->link())->assertOk()->assertSee('Zedville an Ihrer Schule')->assertSee('value="A medias"', false)->assertSee('value="Marta Prueba"', false);
        $this->assertNull($form->fresh()->sent_at);
    }

    public function test_only_the_private_link_opens_it_and_a_closed_one_is_not_sent(): void
    {
        $this->get(route('school-form.show', 'guess'))->assertNotFound();

        $form = $this->answered();
        $this->actingAs(User::factory()->create(['role' => 1]))->put(route('admin.school-forms.toggle', $form))->assertRedirect();
        $this->post('/logout');
        $this->get($form->link())->assertOk()->assertSee('Este formulario está cerrado')->assertDontSee('Colegio San José');
        $this->post(route('school-form.store', $form->token), $this->answers(['name' => 'Otro']))->assertRedirect();
        $this->assertSame('Colegio San José', $form->fresh()->answers['school']['name']);
    }

    public function test_the_super_admin_creates_the_school_from_the_answers(): void
    {
        $admin = User::factory()->create(['role' => 1]);
        $this->actingAs($admin)->post(route('admin.school-forms.store'), ['name' => 'San José', 'language' => 'es'])->assertSessionHasNoErrors();
        $form = SchoolForm::sole();
        $this->get(route('admin.school-forms.index'))->assertOk()->assertSee('Para preparar Zedville en su centro')->assertSee($form->link());

        $this->post(route('school-form.store', $form->token), $this->answers([], [
            [],
            ['name' => '7A', 'level' => 'junior', 'minutes' => '30', 'years' => null, 'first' => '2027-02', 'language_level' => 'standard', 'switch' => 'yes', 'tutor_name' => null, 'tutor_email' => null],
            ['name' => '11A', 'level' => 'advance', 'minutes' => 'more', 'minutes_more' => 120, 'years' => null, 'first' => '2027-02', 'language' => 'en'],
        ]))->assertSessionHasNoErrors();
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('has answered the school form');
        $this->get(route('admin.school-forms.show', $form))->assertOk()->assertSee('CSJ001')->assertSee('Create the school')->assertSee('The school has 120 minutes a month');

        $this->post(route('admin.school-forms.create', $form), SchoolSetup::draft($form->fresh()))->assertSessionHasNoErrors()->assertRedirect(route('admin.school-forms.show', $form));

        $school = SchoolDomain::where('school_domain', 'colegio.example')->sole();
        $this->assertSame([$school->id, $school->id], [(int) $form->fresh()->school_id, (int) session('selected_school')]);
        $this->assertSame(['Bogotá, Colombia', 'America/Bogota'], [$school->country_region, $school->timezone]);
        $this->assertSame([2, 11], [SchoolMonthSetting::schoolStartMonth($school->id), SchoolMonthSetting::schoolEndMonth($school->id)]);

        // each class with its language and its automation: 9A asked for January, which is before the school year, so both begin with it
        $class = SchoolClass::where('sid', $school->id)->get()->keyBy('name');
        $this->assertSame(['es', 'locked', 'beginner'], [$class['9A']->default_language, $class['9A']->language_mode, $class['9A']->language_level]);
        $this->assertSame(['Grade 9', null, null], [$class['9A']->grade->name, $class['9A']->grade->start_month, $class['9A']->first_month]);
        $this->assertSame(['Grade 7', null, null], [$class['7A']->grade->name, $class['7A']->grade->start_month, $class['7A']->first_month]);
        $months = fn ($name) => ClassSpendingMonth::where('class_id', $class[$name]->id)->orderBy('month')->get();
        $this->assertSame(['2027-02', 'only', 45, 1], [$months('9A')[0]->month, $months('9A')[0]->course, $months('9A')[0]->minutes, $months('9A')[0]->plan]);
        $this->assertSame(['2027-02', 'first', 30, 2], [$months('7A')[0]->month, $months('7A')[0]->course, $months('7A')[0]->minutes, $months('7A')[0]->plan]);
        $this->assertCount(0, $months('11A'));

        // one account for a tutor with two classes, its password shown once
        $tutor = User::where('email', 'marta@colegio.example')->sole();
        $this->assertSame([3, 'Marta', true], [(int) $tutor->role, $tutor->nickname, (bool) $tutor->must_change_password]);
        $this->assertEqualsCanonicalizing(['9A', '11A'], $tutor->tutoredClasses->pluck('name')->all());
        $password = session('passwords')[0]['password'];
        $page = $this->get(route('admin.school-forms.show', $form))->assertOk()->assertSee($password)->assertSee($class['9A']->classCode)
            ->assertSee('No tutor yet: 7A')->assertSee('11A: the automation is for the Junior and the Rookie')->assertSee('11A (120 minutes a month)')->assertSee("The school hasn't written its holidays.");
        $this->get(route('admin.school-forms.show', $form))->assertDontSee($password);
        $this->get(route('admin.dashboard'))->assertDontSee('has answered the school form');

        // the form can't be changed or used twice, and the students and the tutor can come in
        $this->post(route('admin.school-forms.create', $form), SchoolSetup::draft($form->fresh()))->assertNotFound();
        $this->post('/logout');
        $this->get($form->link())->assertSee('Zedville ya está preparado en su centro')->assertDontSee('Cambiar las respuestas');
        $this->post('/register', ['name' => 'Leo Prueba', 'nickname' => 'Leo', 'email' => 'leo@colegio.example', 'classCode' => $class['9A']->classCode,
            'password' => 'my-own-password', 'password_confirmation' => 'my-own-password'])->assertRedirect(route('login'));
        $this->post('/login', ['email' => 'marta@colegio.example', 'password' => $password])->assertRedirect();
        $this->assertAuthenticatedAs($tutor);
    }

    public function test_what_is_wrong_is_said_before_anything_is_created(): void
    {
        $admin = User::factory()->create(['role' => 1, 'email' => 'taken@colegio.example']);
        SchoolDomain::create(['school_name' => 'Here', 'school_code' => 'CSJ001', 'school_domain' => 'here.example']);
        $form = $this->answered([], [[], ['name' => '9B', 'level' => 'advise', 'years' => null, 'tutor_email' => null]]);
        $draft = SchoolSetup::draft($form);
        $this->assertSame(['CSJ002', null], [$draft['school']['code'], $draft['classes'][1]['level']]);
        $create = fn (array $change) => $this->actingAs($admin)->post(route('admin.school-forms.create', $form), array_replace_recursive($draft, $change));

        $create([])->assertSessionHasErrors('classes.1.level');
        $create(['classes' => [1 => ['level' => 1]]])->assertSessionHasErrors(['classes' => '9A and 9B are both in "Grade 9" but at different levels. A grade has one level: give them two grades.']);
        $create(['school' => ['domain' => 'here.example'], 'classes' => [1 => ['level' => 2]]])->assertSessionHasErrors('school.domain');
        $create(['classes' => [['tutor_email' => 'taken@colegio.example'], ['level' => 2]]])->assertSessionHasErrors('classes.0.tutor_email');
        $this->assertSame([0, 0, null], [Grade::where('name', 'Grade 9')->count(), SchoolClass::whereIn('name', ['9A', '9B'])->count(), $form->fresh()->school_id]);

        $create(['classes' => [1 => ['level' => 2, 'minutes' => 0]]])->assertSessionHasNoErrors();
        $this->assertSame(1, Grade::where('sid', $form->fresh()->school_id)->count()); // 9A and 9B, the same grade
        $this->get(route('admin.school-forms.show', $form))->assertSee('9B: the automation is off');
    }

    /** "¿Dónde puedo poner las pausas por vacaciones? ... Si empiezo a partir de febrero, solo el segundo semestre, ¿cómo podríamos hacerlo?" (Daniel, 2026-12-26) */
    public function test_the_holidays_of_the_form_and_a_class_that_begins_in_the_second_semester(): void
    {
        $holidays = [['name' => 'Navidad', 'start_date' => '2026-12-23', 'end_date' => '2027-01-07'], ['name' => '', 'start_date' => '', 'end_date' => ''],
            ['name' => 'Semana Santa', 'start_date' => '2027-03-22', 'end_date' => '2027-04-04']];
        $form = SchoolForm::start('San José', 'es');
        $this->get($form->link())->assertOk()->assertSee('Añadir vacaciones');

        // what is missing or the wrong way round, in the form's language
        $wrong = [['name' => 'Navidad', 'start_date' => '2027-01-07', 'end_date' => '2026-12-23'], ['name' => '', 'start_date' => '2027-03-22', 'end_date' => '2027-04-04']];
        $this->post(route('school-form.store', $form->token), $this->answers(['holidays' => $wrong]))->assertSessionHasErrors(['school.holidays.0.end_date', 'school.holidays.1.name']);
        $this->get($form->link())->assertSee('value="2027-03-22"', false); // and nothing lost

        $form = $this->answered(['start_month' => 9, 'end_month' => 6, 'holidays' => $holidays], [
            ['first' => '2027-02', 'years' => 'one'],
            ['name' => '9B', 'first' => '2027-02', 'years' => 'second'],
            ['name' => '8A', 'level' => 'junior', 'first' => '2027-02', 'years' => null, 'minutes' => '30'],
        ]);
        $this->assertSame(['Navidad', 'Semana Santa'], array_column($form->answers['school']['holidays'], 'name'));
        $this->get($form->link())->assertOk()->assertSee('Semana Santa')->assertSee('Navidad');

        // five months are left: half a year's course, but not for the second year of two
        $draft = SchoolSetup::draft($form);
        $this->assertSame(['semester', 'pisa', 'semester'], array_column($draft['classes'], 'course'));
        $this->actingAs(User::factory()->create(['role' => 1]))->get(route('admin.school-forms.show', $form))->assertOk()->assertSee('Half a school year, with PISA');
        $this->post(route('admin.school-forms.create', $form), $draft)->assertSessionHasNoErrors();

        $school = (int) $form->fresh()->school_id;
        $this->assertSame(['2026-12-23', '2027-01-07'], SchoolHoliday::where('school_id', $school)->where('name', 'Navidad')->get()->flatMap(fn ($h) => [$h->start_date->toDateString(), $h->end_date->toDateString()])->all());
        $this->assertSame(2, SchoolHoliday::count());
        $class = SchoolClass::with('grade')->where('sid', $school)->get()->keyBy('name');
        foreach (['9A', '8A'] as $name) {
            $months = ClassSpendingMonth::where('class_id', $class[$name]->id)->orderBy('month')->get();
            $this->assertSame([['2027-02', '2027-03', '2027-04', '2027-05', '2027-06'], ['semester']], [$months->pluck('month')->all(), $months->pluck('course')->unique()->all()], $name);
            $this->assertSame(['2027-02', null], [$class[$name]->first_month, $class[$name]->grade->start_month], $name); // the school year's labels stay
        }
        $this->get(route('admin.school-forms.show', $form))->assertDontSee("The school hasn't written its holidays.");
    }

    public function test_a_school_without_addresses_gets_made_up_ones(): void
    {
        $form = $this->answered(['domain' => '', 'no_domain' => 1]);
        $this->assertNull($form->answers['school']['domain']);
        $this->assertSame('colegio-san-jose.zedville.com', SchoolSetup::draft($form)['school']['domain']);

        $this->actingAs(User::factory()->create(['role' => 1]))->post(route('admin.school-forms.create', $form), SchoolSetup::draft($form))->assertSessionHasNoErrors();
        $this->get(route('admin.school-forms.show', $form))->assertSee('@colegio-san-jose.zedville.com');
    }

    public function test_two_levels_in_the_same_grade_are_two_grades(): void
    {
        $form = $this->answered([], [[], ['name' => '9B', 'level' => 'junior', 'years' => null]]);

        $this->assertSame(['Grade 9 Rookie', 'Grade 9 Junior'], array_column(SchoolSetup::draft($form)['classes'], 'grade'));
        $this->assertSame(['Grade 10', '3.º ESO', 'Klasse 9', 'Year 9', 'Economics'], array_map([SchoolSetup::class, 'gradeOf'], ['10 b', '3.º ESO B', 'Klasse 9b', 'Year 9 Blue', 'Economics']));
    }

    public function test_only_the_super_admin_sees_the_forms(): void
    {
        $form = $this->answered();
        foreach ([2, 3, 4] as $role) {
            $this->actingAs(User::factory()->create(['role' => $role, 'sid' => '1']));
            foreach ([$this->get(route('admin.school-forms.index')), $this->get(route('admin.school-forms.show', $form)), $this->delete(route('admin.school-forms.destroy', $form))] as $response) {
                $this->assertContains($response->status(), [302, 403]);
                $response->assertDontSee('Colegio San José');
            }
        }
        $this->actingAs(User::factory()->create(['role' => 1]))->delete(route('admin.school-forms.destroy', $form))->assertRedirect(route('admin.school-forms.index'));
        $this->assertSame(0, SchoolForm::count());
    }

    /** Daniel, 2026-12-25: "si una clase solo tendrá un año de Rookie, pide a la escuela al menos 45 minutos al mes". */
    public function test_the_form_asks_for_the_time_that_one_rookie_year_needs(): void
    {
        $form = SchoolForm::start('San José', 'es');
        $this->get($form->link())->assertOk()->assertSee('¿Solo un curso de Rookie?')->assertSee('Elija al menos 45 minutos al mes.')
            ->assertSee('Después del día 7 del mes')->assertSee('El mínimo son 30 minutos al mes.')->assertSee('Cambiar a 45 minutos');

        $short = 'Con un solo curso de Rookie, recomendamos al menos 45 minutos al mes';
        $form = $this->answered([], [['minutes' => '30']]);
        $this->get($form->link())->assertOk()->assertSee($short);
        $boss = User::factory()->create(['role' => 1]);
        $this->actingAs($boss)->get(route('admin.school-forms.show', $form))->assertOk()->assertSee('ask the school for at least 45');

        // enough time, two years, or a level that doesn't prepare for PISA
        foreach ([['minutes' => '45'], ['minutes' => '30', 'years' => 'two'], ['minutes' => '30', 'years' => 'second'], ['minutes' => '30', 'level' => 'junior']] as $class) {
            $form = $this->answered([], [$class]);
            $this->get($form->link())->assertOk()->assertDontSee($short);
            $this->get(route('admin.school-forms.show', $form))->assertOk()->assertDontSee('ask the school for at least 45');
        }
    }
}
