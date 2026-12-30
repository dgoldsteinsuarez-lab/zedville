<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\HtmlString;

/**
 * «How do I…?»: the usual things of the Admin in two to four steps, for the page Help and for the search box (Daniel,
 * 2026-12-30, for «una persona que empieza»). In the steps, {register} is a link to that page of App\Support\AdminMap with its
 * name in the menu, {register|its words} the same with other words, and **…** what is written on a button.
 */
class AdminHelp
{
    /** key => [question, who (super, school, tutor), other words to find it by, steps]. Steps for one role: 'super' => [...]. */
    private const QUESTIONS = [
        'new-school' => ['Start with a new school', 'super', 'new school create colegio nuevo empezar', [
            'In {forms}, write the school\'s name and press **Make the link**. Send it the message that appears: the school answers by itself.',
            'When its answers arrive you see a notice on the Dashboard. Open them, check them and press **Create the school**: Zedville makes the school, its months, its grades and classes, and its tutors\' accounts.',
            'Choose the school at the top of the screen. The Dashboard tells you, step by step, what is still missing.',
            'Without the form: make the school in {schools}, its grades and classes in {grades}, and its tutors in {staff}.',
        ]],
        'choose-school' => ['Change from one school to another', 'super', 'switch change select school cambiar de colegio elegir', [
            'The name of the school you are in is always at the top of the screen. Press it and choose another one.',
            'From then on, the Dashboard, the students, the calendar and the classes you can choose in an activity are only that school\'s. What is under «The same for every school» changes for all of them.',
        ]],
        'register' => ['Register the students of a class', 'super school tutor', 'registration sign up new student account code registrar alumnos alta inscribir', [
            'Open {register} and choose the class.',
            'Copy the message and send it to the class. Each student opens the link and makes their own account.',
            'The names appear on the same page as they register.',
        ]],
        'year-of-activities' => ['Give a class the activities of the whole year at once', 'super', 'automation automatic plan year automatizar todo el curso', [
            'For the Junior and the Rookie. Open {automation} and choose the grade or the class.',
            'Choose the month it begins in and the minutes a month, and press **Turn it on**. From then on, every month the class gets its activities by itself.',
            'You can change any month, for the whole grade or for only one class: the plan of the others stays as it was.',
            'From the Intermediate on, give the activities by hand: the next question says how.',
        ]],
        'one-activity' => ['Give a class one activity', 'super', 'assign activity give task required optional asignar dar actividad obligatoria optativa', [
            'In the {calendar}, press **+ Add activity** and choose the class: you see everything its level can have, and each page opens with your class already chosen. Or open the level in the menu, which also says what each thing is for.',
            'There, say whether it is **Required** or **Optional**, check the first and the last day, and press **Give**. In the FinHero tasks and the Library you can choose the whole grade.',
            'The students find it on their calendar and in Education. Whoever doesn\'t do a Required one in time pays a fine.',
        ]],
        'change-activity' => ['Change the days of an activity, or take it away', 'super school tutor', 'delete remove edit activity date calendar borrar quitar cambiar fecha actividad', [
            'Open the {calendar} and press the activity.',
            'Next to the class, press **Edit** to change its days or **Delete** to take it away. It changes for the students too.',
        ]],
        'more-time' => ['Give one student more time', 'tutor', 'extension late deadline more time plazo prórroga más tiempo', [
            'Open {extensions} and choose the student and the activity. From the student\'s page, **Give more time** comes with both chosen.',
            'Write the new last day and the reason, and press **Give more time**. The student sees that day on the Dashboard and the calendar; the rest of the class keeps its own.',
        ]],
        'absence' => ['A student is ill, or a grade is on a trip', 'super school tutor', 'absent away sick trip autopilot no fine enfermo viaje ausente', [
            'Open {autopilot}, choose the student or the grade, the days and the reason, and press **Schedule Autopilot**.',
            'No Required activity of those days is fined. If you forgot it, you can still write it afterwards.',
        ]],
        'holidays' => ['Write the holidays of the school', 'super school', 'holidays vacation days off festivos vacaciones', [
            'Open {year} and write each holiday once, with its first and its last day: for the whole school, a grade or a class.',
            'On those days no activities are given and nobody is fined, and the students see them on their calendar.',
        ]],
        'password' => ['A student has forgotten the password', 'super school tutor', 'forgot password log in enter contraseña olvidada no puede entrar', [
            'On the login page the student presses **Forgot password?** and writes their e-mail. They get a link by e-mail, or a number on the screen.',
            'With the number, a box appears at the bottom of your screen, on any page of the Admin: if it is the number the student sees, press **Yes, let them in**.',
            'super school' => 'Or give the student a new one: look for them in {students}, press **Open** and then **Reset Password**.',
        ]],
        'how-is-it-going' => ['See how a class or a student is doing', 'super school tutor', 'progress marks mood follow results seguimiento progreso notas ánimo', [
            'tutor' => 'Open {mine}: each student\'s last visit, what they did this month, their badges and their PISA practice. **View** shows one student, with their mood.',
            'super school' => 'Look for the student in {students}, press **Open** and then **What this student has done**: the activities of the month, the badges, the PISA practice and the mood.',
            'super' => 'The tab **Bank**, on the page that **Open** shows, has every movement of their money.',
            'The marks of the exams are in {exams}.',
        ]],
        'badge' => ['A student has the wrong badge, or none', 'super school tutor', 'badge medal bronze silver gold platinum recalculate override correct insignia medalla corregir', [
            'Every month gives a badge to whoever does all the **Required** activities and takes part. The Optional ones raise it.',
            'super school' => 'An activity given late, or another mistake? Look for the student in {students}, press **Open** and then **What this student has done**. At the bottom, under the badges, **Put a badge right** counts the month again, or gives the badge you choose.',
            'tutor' => 'In {mine}, **View** shows what was missing each month. If it is a mistake, your school admin can put the badge right.',
        ]],
        'as-a-student' => ['See Zedville as a student sees it', 'super school tutor', 'view as student impersonate see ver como alumno', [
            'super' => 'Look for the student in {students} and press **View as**.',
            'school' => 'On the Dashboard, choose a student or a tutor in **See Zedville as a tutor or a student**. In {students} you can also press **View as**.',
            'tutor' => 'In {mine}, press **View** next to the student and then **See Zedville as** that student. To try things yourself, use your own account: **Student view**, at the top of the screen.',
            'You can look at everything, and nothing you do there is saved. The yellow bar brings you back.',
        ]],
        'exam' => ['Do the final exam', 'super school tutor', 'exam test password marks release examen final notas contraseña', [
            'In {exams}, press **Open for a class** next to the exam. Choose the day: the class gets a password. Or press **Print exam** and do it on paper.',
            'On the day, give the students the password. Zedville marks it and you see the marks at once.',
            'The students see theirs when you press **Release results**.',
        ]],
        'bonus' => ['Give a student extra money', 'super school tutor', 'bonus prize reward money salary premio dinero extra', [
            'Open {bonuses}, choose the student, the amount and whether it is once, every week or every month.',
            'Write the reason, which the student reads, and press **Grant bonus**.',
        ]],
        'undo' => ['Undo a payment or a fine', 'super', 'reverse refund fine mistake transaction deshacer devolver multa error', [
            'Open {ledger}, choose the student and press **See the account**.',
            'Next to the payment, write the reason and press **Undo**. The student gets the money back, and the account says why.',
        ]],
        'language' => ['Change the language of a class, or of one student', 'super school tutor', 'language simple words hybrid beginner idioma inglés español francés alemán nivel', [
            'tutor' => 'In {mine}, press **Change** next to the language of the class. For only one student, press **Choose** in «Students with their own language».',
            'super school' => 'In {grades}, open the grade: there you change its language, and the one of each class with **Edit**. For only one student, look for them in {students} and press **Open**.',
        ]],
        'move-class' => ['Move a student to another class', 'super school', 'change class student mover cambiar de clase alumno', [
            'Look for the student in {students}, press **Open** and then **Edit Profile**.',
            'Choose the new class and save. Their account and their money go with them.',
        ]],
        'tutor' => ['Add a tutor, or give a tutor another class', 'super school', 'teacher tutor new account classes profesor añadir clases', [
            'Open {staff}, write the name and the e-mail, tick their classes and press **Create the account**.',
            'The password appears only once: copy it and give it to them. They change it the first time.',
            'For somebody who has an account already, tick the classes in the list below and press **Save classes**.',
        ]],
        'new-class' => ['Add a grade or a class', 'super school', 'new class create grade add nueva clase grado crear', [
            'Open {grades} and press **+ Add a Grade**: write its name and choose its level and its language. The level decides its activities.',
            'Then press **+ Add Class** next to the grade. Each class begins with the language of its grade.',
            'Say who its tutor is in {staff}, and send the class its link from {register}.',
        ]],
        'new-year' => ['Begin a new school year', 'super school', 'new year move up promote next level nuevo curso pasar de curso', [
            'Open {grades} and, at the bottom, **Move up a year**. Tick the grades that move up and check next year\'s name and level.',
            'Classes, students and their money stay as they are. Then add a grade for the new students.',
            'Write the new holidays in {year}.',
        ]],
        'petitions' => ['Answer what the students ask for', 'super tutor', 'petition vote proposal petición propuesta responder', [
            'Open {petitions} and read the petition. Approve it or reject it, and write the answer the students will read.',
            'The names and quotes they propose for the city are in {proposals}.',
        ]],
        'referendum' => ['Ask the students a question of your own', 'super tutor', 'referendum vote own question votación pregunta propia', [
            'Zedville asks each class three questions a year by itself: see them in {referendums}.',
            'For yours, press **Ask your own question** there. Write it, and choose the classes and the days.',
        ]],
        'family' => ['A family asks for its child\'s data, or wants it deleted', 'super school', 'gdpr privacy data delete family datos familia borrar privacidad', [
            'Look for the student in {students}, press **Open** and then the tab **Privacy**.',
            '**Open the page** shows everything Zedville keeps about the student, ready to print or to save as a PDF. **Delete for good** deletes it all.',
            'super' => 'What to answer, and by when, is in {privacy}.',
        ]],
        'prices' => ['Change what the shops sell', 'super', 'product price shop supermarket add precio producto tienda', [
            'The shops of the City Mall are in {mall}, the supermarket in {supermarket}.',
            'What you change there is the same for every school.',
        ]],
        'mails' => ['Make the e-mails arrive', 'super', 'e-mail gmail connect mailbox correo conectar', [
            'Open {mailbox} and connect the address Zedville writes from. The page guides you, and it is only once for every school.',
            'Until then, a student who forgets the password is let in by the tutor.',
        ]],
    ];

    /** @return Collection<int, object> {key, question, words, steps} of whoever asks; the steps, ready to show */
    public static function for(User $user): Collection
    {
        $role = AdminMap::role($user);

        return collect(self::QUESTIONS)->filter(fn ($row) => in_array($role, explode(' ', $row[1]), true))->map(fn ($row, $key) => (object) [
            'key' => $key, 'question' => $row[0], 'words' => $row[2],
            'steps' => collect($row[3])->filter(fn ($step, $who) => is_int($who) || in_array($role, explode(' ', $who), true))->map(fn ($step) => self::html($step, $user))->values()->all(),
        ])->values();
    }

    /** A step with its links and its buttons. */
    private static function html(string $step, User $user): HtmlString
    {
        $step = preg_replace('/\*\*(.+?)\*\*/', '<b>$1</b>', e($step, false));

        return new HtmlString(preg_replace_callback('/\{([a-z-]+)(?:\|([^}]+))?\}/', function ($found) use ($user) {
            $page = AdminMap::isOfALevel($found[1]) ? AdminMap::ofTheLevels($user)->firstWhere('key', $found[1]) : AdminMap::page($found[1], $user);
            $words = $found[2] ?? e(AdminMap::name($found[1]));

            return $page ? '<a href="' . e($page->url) . '">' . $words . '</a>' : $words;
        }, $step));
    }
}
