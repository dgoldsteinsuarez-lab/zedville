<?php

namespace Tests\Feature;

use App\Models\Grade;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\User;
use App\Support\AdminCalendar;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * The Admin calendar and the activity screens say the same (Daniel, 2026-11-15:
 * "Soluciona lo del calendario, debe estar todo sincronizado"): changing an
 * activity's days or whether it is required on the calendar, or deleting it
 * there, changes its screen too - for a FinHero task set for a whole grade, in
 * every class of it. The calendar itself only adds notices, which nobody can
 * complete and which never count (a required one used to fine the whole class).
 */
class CalendarSyncTest extends TestCase
{
    use RefreshDatabase;

    private Grade $grade;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-11-10 10:00:00');
        $this->grade = Grade::create(['sid' => '1', 'name' => 'Grade 9', 'grade_level_id' => GradeLevel::where('name', 'Rookie')->firstOrFail()->id]);
        $this->actingAs(User::factory()->create(['role' => 2, 'sid' => '1']));
    }

    private function classNamed(string $name): SchoolClass
    {
        return SchoolClass::create(['sid' => '1', 'name' => $name, 'grade_id' => $this->grade->id]);
    }

    /** As the screens store it: the day after the last one. */
    private function event(SchoolClass $class, string $title, string $position = 'required'): int
    {
        return DB::table('calendar_events')->insertGetId(['sid' => '1', 'classId' => $class->id, 'title' => $title, 'position' => $position,
            'start' => '2026-11-01 00:00:00', 'end' => '2026-12-01 00:00:00', 'created_at' => now(), 'updated_at' => now()]);
    }

    /** What the calendar page sends: the new days, the last one plus a day. */
    private function change(int $eventId, string $title, SchoolClass $class, string $position): void
    {
        $this->putJson('/api/admin/calendar-events/' . $eventId, ['title' => $title, 'class' => (string) $class->id, 'position' => $position,
            'start' => '2026-11-16', 'end' => '2026-11-26', 'description' => null, 'repeat_activity' => false])->assertOk();
    }

    public function test_the_calendar_adds_only_notices_that_never_count(): void
    {
        $class = $this->classNamed('Class 9A');

        $this->postJson('/api/admin/calendar-events', ['title' => 'Bring a receipt', 'class' => (string) $class->id, 'position' => 'required',
            'start' => '2026-11-16', 'end' => '2026-11-21', 'repeat_activity' => false])->assertCreated();
        $id = DB::table('calendar_events')->where('title', 'Bring a receipt')->value('id');
        $this->assertNull(DB::table('calendar_events')->where('id', $id)->value('position'));

        // changing it doesn't make it an activity either
        $this->change($id, 'Bring a receipt', $class, 'required');
        $this->assertNull(DB::table('calendar_events')->where('id', $id)->value('position'));
        $this->assertTrue(collect(AdminCalendar::activities())->firstWhere('id', $id)['notice']);
    }

    public function test_changing_an_activity_on_the_calendar_changes_its_screen(): void
    {
        $class = $this->classNamed('Class 9A');
        DB::table('mba_position')->insert(['user_id' => 1, 'sid' => '1', 'cid' => $class->id, 'activity_key' => 'emeaccount', 'required' => 1, 'optional' => 0,
            'start_date' => '2026-11-01', 'end_date' => '2026-11-30', 'created_at' => now(), 'updated_at' => now()]);
        $id = $this->event($class, 'Emergency Fund');

        $this->change($id, 'Emergency Fund', $class, 'optional');

        $row = DB::table('mba_position')->where('cid', $class->id)->where('activity_key', 'emeaccount')->first();
        $this->assertSame([0, 1, '2026-11-16', '2026-11-25'], [(int) $row->required, (int) $row->optional, $row->start_date, $row->end_date]);
        $this->assertSame('optional', DB::table('calendar_events')->where('id', $id)->value('position'));
    }

    public function test_deleting_it_on_the_calendar_takes_it_off_its_screen(): void
    {
        $class = $this->classNamed('Class 9A');
        DB::table('mba_position')->insert(['user_id' => 1, 'sid' => '1', 'cid' => $class->id, 'activity_key' => 'donation', 'required' => 1, 'optional' => 0,
            'start_date' => '2026-11-01', 'end_date' => '2026-11-30', 'created_at' => now(), 'updated_at' => now()]);
        $id = $this->event($class, 'Monthly Donation');

        $this->deleteJson('/api/admin/calendar-events/' . $id)->assertOk();

        $this->assertFalse(DB::table('mba_position')->where('cid', $class->id)->where('activity_key', 'donation')->exists());
        $this->assertFalse(DB::table('calendar_events')->where('id', $id)->exists());
    }

    public function test_a_finhero_task_set_for_a_whole_grade_changes_in_every_class(): void
    {
        [$a, $b] = [$this->classNamed('Class 9A'), $this->classNamed('Class 9B')];
        $task = DB::table('finhero_activity_registry')->insertGetId(['sid' => 1, 'cid' => null, 'grade_id' => $this->grade->id, 'type' => 'task',
            'activity_key' => 'task_1', 'activity_name' => 'Classify Your Salary', 'position' => 'required', 'is_active' => 1,
            'start_date' => '2026-11-01', 'end_date' => '2026-11-30', 'created_at' => now(), 'updated_at' => now()]);
        $idA = $this->event($a, 'task-Classify Your Salary');
        $idB = $this->event($b, 'task-Classify Your Salary');
        $this->assertSame('Grade 9', collect(AdminCalendar::activities())->firstWhere('id', $idA)['grade']);

        $this->change($idA, 'task-Classify Your Salary', $a, 'optional');

        $row = DB::table('finhero_activity_registry')->where('id', $task)->first();
        $this->assertSame(['optional', '2026-11-16', '2026-11-25'], [$row->position, $row->start_date, $row->end_date]);
        $other = DB::table('calendar_events')->where('id', $idB)->first();
        $this->assertSame(['optional', '2026-11-16', '2026-11-26'], [$other->position, substr($other->start, 0, 10), substr($other->end, 0, 10)]);

        // deleting it takes it off the grade: the screen and both classes
        $this->deleteJson('/api/admin/calendar-events/' . $idA)->assertOk();
        $this->assertFalse(DB::table('finhero_activity_registry')->where('id', $task)->exists());
        $this->assertSame(0, DB::table('calendar_events')->whereIn('id', [$idA, $idB])->count());
    }

    public function test_a_library_module_of_one_class_is_left_to_that_class(): void
    {
        [$a, $b] = [$this->classNamed('Class 9A'), $this->classNamed('Class 9B')];
        DB::table('finhero_activity_registry')->insert(['sid' => 1, 'cid' => $a->id, 'grade_id' => null, 'type' => 'library', 'activity_key' => 'task_1',
            'activity_name' => 'Introduction to Budget', 'position' => 'required', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()]);
        $idA = $this->event($a, 'library-Introduction to Budget');
        $idB = $this->event($b, 'library-Introduction to Budget');
        $this->assertNull(collect(AdminCalendar::activities())->firstWhere('id', $idA)['grade']);

        $this->deleteJson('/api/admin/calendar-events/' . $idA)->assertOk();

        $this->assertFalse(DB::table('finhero_activity_registry')->where('cid', $a->id)->exists());
        $this->assertTrue(DB::table('calendar_events')->where('id', $idB)->exists(), 'another class keeps its own');
    }
}
