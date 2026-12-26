<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PasswordHelp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** The students who wait to be let in after forgetting the password: the notice of partials/password-help (App\Models\PasswordHelp). */
class PasswordHelpController extends Controller
{
    public function index()
    {
        return response()->json(self::list(Auth::user()));
    }

    public function answer(Request $request, PasswordHelp $help)
    {
        abort_unless($help->student && Auth::user()->canManageStudent($help->user_id), 403);
        $yes = $request->validate(['yes' => 'required|boolean'])['yes'];

        if (!$help->answer(Auth::user(), (bool) $yes)) {
            return response()->json(['done' => false, 'text' => 'That number is no longer in use. Look at the one on their screen now.']);
        }

        return response()->json(['done' => true, 'text' => $yes ? self::name($help->student) . ' can choose a new password now.' : 'Nobody has been let in.']);
    }

    /** What the notice shows. @return array<int, array{id: int, name: string, class: ?string, number: int, url: string}> */
    public static function list(User $staff): array
    {
        return PasswordHelp::waitingFor($staff)->map(fn (PasswordHelp $help) => [
            'id' => $help->id, 'name' => self::name($help->student), 'class' => optional($help->student->gradeRelation)->name,
            'number' => $help->number, 'url' => route('admin.password-help.answer', $help),
        ])->all();
    }

    private static function name(User $student): string
    {
        return $student->name ?: $student->nickname;
    }
}
