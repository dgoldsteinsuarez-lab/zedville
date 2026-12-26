<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\StudentLanguage;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * The language and the level of single students (App\Support\StudentLanguage): a tutor, those of their own
 * classes, all in one list (My Students); an admin, one student at a time (the student's page).
 */
class StudentLanguageController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'students' => 'required|array',
            'students.*.language' => ['nullable', Rule::in(array_keys(config('zedville.languages')))],
            'students.*.level' => ['nullable', Rule::in(array_keys(StudentLanguage::LEVELS))],
        ]);

        $rows = $request->input('students');
        $mine = $request->user()->manageableStudentIds();   // null = every student
        $students = User::with('gradeRelation')->where('role', 4)->whereIn('id', array_keys($rows))
            ->when($mine !== null, fn ($query) => $query->whereIn('id', $mine))->orderBy('name')->get();
        abort_if($students->count() !== count($rows), 403);

        foreach ($students as $student) {
            StudentLanguage::give($student, $rows[$student->id]['language'] ?? null, $rows[$student->id]['level'] ?? null);
        }

        $own = $students->filter(fn ($student) => StudentLanguage::hasOwn($student))->map(function ($student) {
            ['language' => $language, 'level' => $level] = StudentLanguage::of($student);

            return $student->name . ' (' . StudentLanguage::label($language, $level) . ')';
        });

        return back()->with('success', 'Language saved. ' . ($own->isEmpty()
            ? ($students->count() === 1 ? $students->first()->name . ' has the language of the class.' : 'Every student has the language of the class.')
            : 'With their own: ' . $own->implode(', ') . '.'));
    }
}
