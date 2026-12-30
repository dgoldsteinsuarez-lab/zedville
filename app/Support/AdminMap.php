<?php

namespace App\Support;

use App\Http\Controllers\Admin\LearningActivityController;
use App\Models\CurriculumCategory;
use App\Models\CurriculumItem;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\SchoolDomain;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Every page of the Admin, once: its name, what it is for, who has it and the other words people look for it with
 * (Daniel, 2026-12-30: «se puede organizar todo mejor para una persona que empieza, que sea más intuitiva e informativa …
 * sin perder nada en el camino»). From here come the menu of each role, the line at the top of each page, the search box,
 * the page of each level and Help, so they always say the same: a new page is written here and is in all of them, and its
 * title is this name. Tests\Feature\Admin\AdminMapTest checks that none is missing. The levels are of 2026-11-02 (AdminLevel).
 */
class AdminMap
{
    /**
     * key => [name, address, who (owner, super, school, tutor), what it is for, other words to find it by]. What a Super Admin has,
     * the Owner has too; what is the same for every school is only the Owner's (Daniel, 2026-12-30; User::ROLE_OWNER, routes/admin.php).
     * `from` and `to` are the levels a page of the levels is for (`learning`: as LearningActivityController says); `later`, what
     * it is for from the Intermediate on, when that isn't the same; `on`, the addresses that belong to it instead of what hangs
     * from its own; `tabs`, those that are the page itself in another tab; `blank`, that it opens in a page of its own.
     */
    private const PAGES = [
        'dashboard' => ['Dashboard', 'admin/dashboard', 'super school tutor', 'What is still to do, your classes and the everyday tasks.', 'home start inicio portada Startseite accueil'],

        'supers' => ['Super Admins', 'admin/super-admins', 'owner', 'Each one looks after the schools you give them, and sees no others. Here you make their accounts, choose their schools, give them their password and enter their account.', 'super admin administrator owner give schools new account password colaborador repartir colegios contraseña dueño Verwalter administrateur'],

        // the school and its classes
        'forms' => ['School forms', 'admin/school-forms', 'super', 'A new school answers its form, and with one button you make the school, its classes and its tutors from it.', 'new school questionnaire link colegio nuevo formulario escuela Formular formulaire'],
        'schools' => ['Schools', 'admin/school-domain', 'super', 'The schools: the name and the code of each one, the ending of its students\' e-mails, its time zone, and whether it has the question about the mood and the investments.', 'school domain add school mood investments colegio escuela dominio zona horaria Schule école'],
        'year' => ['School year and holidays', 'admin/login-question/school-month-settings', 'super school', 'The first and the last month of the school year, and the days without class.', 'start month final exam tax return vacation school month settings calendario escolar vacaciones festivos meses Ferien vacances'],
        'grades' => ['Grades', 'admin/grades', 'super school', 'The grades, each with its level, its language and its classes. When a new school year starts, move them all up here.', 'general information level language new school year move up manage classes add class curso grado nivel idioma Klassenstufe niveau'],
        'classes' => ['Classes', 'admin/grade', 'super school', 'Every class with its code, its tutors and how many students it has.', 'class code clase grupo código Klasse classe'],
        'staff' => ['Tutors and staff', 'admin/staff', 'super school', 'The accounts of the tutors and the school admins. Here you also say which classes each tutor has.', 'school user teacher account password profesor tutor administrador cuenta Lehrer enseignant'],
        'privacy' => ['Privacy and contracts', 'admin/privacy', 'super', 'The contract each school signs about its students\' data, who runs Zedville, and what to do if a family asks.', 'data protection gdpr legal sign contract privacidad contrato datos firmar Datenschutz données'],
        'protection' => ['Data protection', 'admin/data-protection', 'school', 'The contract of your school, the letter for the families and the sheet for your records.', 'privacy gdpr contract sign privacidad contrato datos Datenschutz données', 'blank' => true],

        // the students
        'register' => ['Register students', 'admin/register-students', 'super school tutor', 'The students make their own accounts: all you do is send their class its link, in a message that is ready to copy.', 'registration sign-up sign up new students accounts code list registrar alumnos alta inscribir anmelden inscrire'],
        'students' => ['Students', 'admin/student', 'super school', 'Look for a student: their class, their password, their bank account and their privacy, or see Zedville as they do.', 'student details reset password change class delete view as alumno estudiante contraseña Schüler élève', 'on' => ['admin/student/*', 'admin/my-students/*', 'admin/badges/student/*']],
        'mine' => ['My students', 'admin/my-students', 'tutor', 'Your classes, student by student: their last visit, what they did this month, their badges, their PISA practice and their mood.', 'class language mood badge snapshot progress alumnos clase ánimo idioma progreso Schüler élèves', 'on' => ['admin/my-students/*', 'admin/badges/student/*']],
        'extensions' => ['More time (extensions)', 'admin/extensions', 'tutor', 'A later last day for one student: they see it on their Dashboard and calendar, and there is no fine before it.', 'extension more time due date late plazo prórroga más tiempo Verlängerung délai'],
        'exams' => ['Exam results', 'admin/exam-results', 'super school tutor', 'Open the exam for a class, print it, and see the marks. The students see theirs when you release them.', 'final exam marks grades print password release examen notas resultados Prüfung'],
        'autopilot' => ['Absences (Autopilot)', 'admin/autopilot', 'super school tutor', 'For a student who is ill or a grade on a trip: no fines for the days they are away.', 'autopilot ill sick trip away absent enfermo ausente viaje ausencia krank malade'],
        'calendar' => ['Calendar', 'admin/calendar', 'super school tutor', 'What each class has to do, day by day, and its holidays.', 'activities dates add activity notice calendario actividades fechas Kalender calendrier'],

        // City Hall
        'referendums' => ['Referendums', 'admin/referendum', 'super tutor', 'The votes of the city: when each one opens, whether it is Required, and what came out.', 'civic chamber vote question broken windows votación referéndum Abstimmung référendum'],
        'petitions' => ['Petitions', 'admin/petition', 'super tutor', 'What the students ask the City Hall for. Approve, reject or answer each one.', 'civic chamber signatures petición firmas Petition pétition'],
        'proposals' => ['City quote', 'admin/city-proposals', 'super tutor', 'The sentence the students of a grade read on their Dashboard, on the City Map and in City Hall. They propose it in the Civic Chamber and you choose.', 'city proposals city name and quote civic chamber motto frase cita lema propuesta citation Zitat'],

        // the bank
        'accounts' => ['Accounts', 'admin/accounts', 'super', 'The account number, the card and the balances of every student, and from there their movements.', 'city bank account balance money cuenta saldo banco Konto compte'],
        'bonuses' => ['Salary bonuses', 'admin/salary-bonuses', 'super school tutor', 'Extra money on top of the salary, once or every month, always with a reason.', 'bonus prize extra money salary premio extra sueldo paga prime'],
        'fines' => ['Activity fines', 'admin/activity-fines', 'super tutor', 'Who was fined for a Required activity not done in time, and how much a fine is.', 'fine penalty multa sanción Strafe amende'],
        'loans' => ['Loans', 'admin/loans', 'super tutor', 'Who has a loan, how much is paid and which payments came late.', 'loan borrow debt préstamo deuda Kredit prêt'],
        'insurance' => ['Health insurance', 'admin/health-insurance', 'super tutor', 'The two plans, and which one each student has.', 'insurance health premium deductible seguro médico Versicherung assurance'],
        'cards' => ['Credit cards', 'admin/credit-cards', 'super tutor', 'Who has a credit card, what they owe and how they pay it.', 'credit card statement tarjeta de crédito Kreditkarte carte de crédit'],
        'ledger' => ['Undo or correct a payment', 'admin/ledger', 'super', 'Undo a payment or put a balance right. Nothing is deleted: a new line in the account says why.', 'reverse adjust transaction reset balance refund fine deshacer corregir devolver saldo pago rückgängig annuler'],

        // a level: how it works
        'automation' => ['Automation', 'admin/spending/automation', 'super', 'Give a grade or a class its whole year at once: every month it gets its activities by itself.', 'plan automatic course year months turn on automatizar automatización plan curso Automatik automatisation', 'from' => 1, 'to' => 2],
        'intermediate' => ['Intermediate setup', 'admin/intermediate/setup', 'super', 'The month each class started the Intermediate: the price rise and the emergencies count from it.', 'scenario start month price rise escenario mes de inicio', 'from' => 3, 'to' => 3],
        'features' => ['Level features', 'admin/level-features', 'owner', 'What the bank and the city have for this level: loans, credit card, deposit, taxes, investments. Switch each one on or off.', 'switch on off loans card tax savings funciones activar desactivar'],
        // a level: money and shopping
        'spending' => ['Spending activities', 'admin/education/spending-activity', 'super', 'Give a class a shopping list to buy within a budget.', 'spending activity budget buy list position compra presupuesto gastar Einkauf achats'],
        'lists' => ['Shopping lists', 'admin/spending/shopping-lists', 'owner', 'Write or change the lists of the Spending activities: what to buy, where and with how much.', 'spending activity shopping list budget products lista de la compra'],
        'plans' => ['Spending 4', 'admin/spending/plans', 'super', 'The four plans of each month: every student chooses one after the question of the day.', 'plan of the month wants cinema concert plan del mes ocio'],
        'substitutes' => ['Substitute goods', 'admin/engagement/substitute-goods', 'super', 'Three products of each student\'s shopping basket run out, and they look for a substitute in the supermarket.', 'shopping basket supermarket out of stock bienes sustitutivos cesta'],
        'fund' => ['Emergency Fund', 'admin/education/emergency-fund-account', 'super', 'Ask a class to open its Emergency Fund, Required or Optional.', 'emergency fund account savings fondo de emergencia ahorro Notgroschen épargne'],
        'donation' => ['Monthly Donation', 'admin/education/donation', 'super', 'Ask a class to give 4 to 6% of the salary to a charity every month.', 'donate charity npo donación ong Spende don'],
        'emergencies' => ['Emergencies', 'admin/emergencies', 'super', 'The unexpected expenses and the frauds: in which months they come, and who had them.', 'unexpected expense fraud scam emergencia imprevisto fraude estafa Notfall Betrug urgence', 'from' => 3],
        // a level: lessons and tasks
        'finhero' => ['FinHero tasks', 'admin/finhero/activities', 'super', 'The finance exercises, task by task, and the Needs, Wants & Savings Match: give them to a class with their dates.', 'finhero task needs wants savings match budget ejercicios tareas presupuesto', 'on' => ['admin/finhero/activities/*'], 'tabs' => ['admin/education/monthly-budget-activity'],
            'later' => 'The finance exercises, task by task: give them to a class with their dates.'],
        'library' => ['Library', 'admin/finhero/task-activities', 'super', 'The lessons to read, with their questions: give them to a class with their dates.', 'finhero library module lesson read biblioteca lección leer Bibliothek bibliothèque', 'on' => ['admin/finhero/task-activities/*', 'admin/finhero/library-modules/*']],
        'questions' => ['Daily questions', 'admin/login-question', 'owner', 'The questions the students answer when they log in, month by month.', 'log in question of the day monthly question pregunta del día Frage', 'on' => []],
        'maths' => ['Maths', 'admin/learning/maths', 'super', 'Short lessons with exercises: the maths that the tasks and everyday money need.', 'mathematics percentages matemáticas porcentajes Mathe mathématiques', 'learning' => 'maths'],
        'pisa' => ['PISA practice', 'admin/learning/pisa', 'super', 'Cases like the ones in PISA, by topic, with what to teach first.', 'pisa financial literacy practice práctica', 'learning' => 'pisa'],
        'economics' => ['Economics (IB)', 'admin/learning/economics', 'super tutor', 'The IB course in order, from 1.1 to 4.10, with everything Zedville has on each topic.', 'ib economics graphs supply demand economía gráficos bachillerato Wirtschaft économie', 'learning' => 'economics'],
        'academy' => ['Academy (curriculum)', null, 'owner', 'The activities, the exams and the graphics written for this level, by category.', 'curriculum categories exam items questions academia currículo examen'],
        // a level: games and the city
        'games' => ['Holistonomy games', 'admin/learning/games', 'super', 'Games about how the economy is connected.', 'holistonomy play cards domino juegos Spiele jeux', 'learning' => 'games'],
        'talks' => ['Language School', 'admin/learning/talks', 'super', 'Illustrated conversations about money, in four languages and two levels.', 'language conversation escuela de idiomas conversaciones Sprachschule école de langues', 'learning' => 'talks'],
        'city' => ['Discover the city', 'admin/learning/city', 'super', 'Short visits to parts of Zedville that the students may not have seen.', 'visit street poster closet wellbeing descubrir la ciudad visitas', 'learning' => 'city'],
        'news' => ['Kiosk', 'admin/learning/news', 'super', 'Three invented newspapers, the activities about bias and the elections.', 'newspaper bias elections vote kiosco periódico sesgo elecciones Zeitung journal', 'learning' => 'news'],
        'invest' => ['Investments', 'admin/learning/invest', 'super', 'Six invented companies and gold: the first investment and the news of the market.', 'invest shares gold diversify inversiones acciones oro Aktien actions', 'learning' => 'invest'],
        // a level: missions
        'bank' => ['Bank activities', 'admin/engagement/easy-activities', 'super', 'Missions at the bank: send money to a friend, pay for a gift, find the wrong charges on a statement.', 'missions transfer friend gift statement misiones banco transferencia'],
        'factory' => ['Money Factory', 'admin/money-factory', 'super', 'Missions about money itself: change zeds for a trip, spot the fake banknote, run the Central Bank for a day.', 'missions exchange currency foreign money banknote misiones cambio de moneda divisas billete Wechselkurs change'],
        'language' => ['Language activities (hybrid)', 'admin/hybrid/activities', 'super', 'Missions for the classes that learn in two languages at once: match the words with their English meaning.', 'missions hybrid words match vocabulary híbrida palabras vocabulario'],

        // what the five levels share
        'curriculum' => ['Curriculum: every level', 'admin/curriculum', 'owner', 'The activities, the exams and the graphics of the five levels. Choose a level to change its own.', 'academy categories exam currículo'],
        'points' => ['FinHero points', 'admin/finhero/point-defaults', 'owner', 'How many points each activity gives, for every school.', 'finhero point defaults badge puntos insignia Punkte'],
        'pisa-levels' => ['PISA levels', 'admin/pisa', 'owner', 'PISA\'s own official levels, to look up what each one asks for.', 'pisa proficiency levels niveles'],

        // the city and its shops
        'salary' => ['Monthly salary', 'admin/salary', 'owner', 'What every student of every school is paid on the 6th. Before you change it, you see what a student would spend of it in a month.', 'salary pay wage income raise bank sueldo salario nómina subir cambiar banco Gehalt Lohn salaire paie'],
        'map' => ['City Map', 'admin/city-map', 'owner', 'The streets, with the economist each one is named after, and where each student lives.', 'streets addresses map calles direcciones mapa Karte carte'],
        'mall' => ['City Mall: products', 'admin/education/city-mall', 'owner', 'What the shops of the City Mall sell: add a product, or change its price and its picture.', 'product management prices shop productos tienda precios centro comercial Produkte produits'],
        'stores' => ['City Mall: stores', 'admin/education/city-mall-store', 'owner', 'The shops of the City Mall, with their picture.', 'store list shop tiendas Laden magasin'],
        'supermarket' => ['Supermarket: products', 'admin/education/supermarket', 'owner', 'What the supermarket sells: add a product, or change its price and its picture.', 'product management food prices supermercado comida productos Supermarkt supermarché'],
        'supermarket-stores' => ['Supermarket: stores', 'admin/education/supermarket-store-names', 'owner', 'The parts of the supermarket: one for each diet.', 'supermarket stores vegetarian vegan omnivore diet dieta secciones'],
        'npos' => ['Charities (NPOs)', 'admin/npos', 'owner', 'The charities the students can give money to.', 'npo donation charity ong donaciones Spenden associations', 'on' => ['admin/npo/*']],
        'wellbeing' => ['Wellbeing Room', 'admin/wellbeing', 'owner', 'The articles and the videos of the Wellbeing Room, in City Hall. Add your own.', 'city hall articles videos stress health bienestar salud artículos Wohlbefinden bien-être'],
        'posters' => ['Poster room', 'admin/education/poster', 'owner', 'The posters on the wall. Four change by themselves every month; you can add your own.', 'posters pictures carteles pósteres Plakate affiches'],

        // the e-mails
        'mailbox' => ['The mailbox', 'admin/mail-sender', 'owner', 'The address Zedville writes from. Connect it once, for every school.', 'mail box e-mails email gmail connect smtp forgotten password correo conectar buzón'],
        'templates' => ['E-mail templates', 'admin/email-templates', 'owner', 'The e-mails themselves: their subject and their text.', 'mail box email template plantilla correo Vorlage modèle'],
        'campaigns' => ['E-mail campaigns', 'admin/email-campaigns', 'super', 'Send a template to a group of students, now or on a date.', 'mail box email campaign send campaña enviar correo'],

        'help' => ['Help', 'admin/help', 'super school tutor', 'How to do the usual things, and every page of the Admin with what it is for.', 'guide how to manual ayuda guía cómo Hilfe aide'],
        'settings' => ['Settings', 'admin/profile', 'super school tutor', 'Your name, your e-mail and your password.', 'profile my account password perfil ajustes contraseña Einstellungen paramètres'],
        'roles' => ['Role names', 'admin/role', 'owner', 'A list of names that nothing in Zedville uses yet: what each person can do depends on their account in Tutors and staff.', 'role permission rol permisos'],
    ];

    /** The pages of a level, in parts: how the level works, and what a class can be given. */
    private const LEVEL = [
        'Start here' => ['automation', 'intermediate', 'features'],
        'Money and shopping' => ['spending', 'lists', 'plans', 'substitutes', 'fund', 'donation', 'emergencies'],
        'Lessons and tasks' => ['finhero', 'library', 'questions', 'maths', 'pisa', 'economics', 'academy'],
        'Games and the city' => ['games', 'talks', 'city', 'news', 'invest'],
        'Missions: the student chooses one' => ['bank', 'factory', 'language'],
    ];

    /** The pages of a level where a class is given something. The others set the level up, or what they have comes by itself. */
    private const GIVE = ['spending', 'substitutes', 'fund', 'donation', 'finhero', 'library', 'maths', 'pisa', 'economics', 'games', 'talks', 'city', 'news', 'invest', 'bank', 'factory', 'language'];

    /** The groups that the menus of the Owner and of a Super Admin have alike: key => [name, what it is for, icon, colour, pages]. */
    private const GROUPS = [
        'school' => ['Schools and classes', 'Make a school and get it ready.', 'school', '#8B5CF6', ['forms', 'schools', 'year', 'grades', 'classes', 'staff', 'privacy']],
        'bank' => ['Bank', 'The students\' money.', 'bank', '#059669', ['accounts', 'bonuses', 'fines', 'loans', 'insurance', 'cards', 'ledger']],
        'hall' => ['City Hall', 'What the students vote, ask for and propose.', 'hall', '#C026D3', ['referendums', 'petitions', 'proposals']],
    ];

    /**
     * The menu of each role: label => entries. An entry is a page, 'levels' (one group for each level) or a group as those above.
     * A Super Admin's is the Owner's without what is the same for every school. The School Admin's is flat and only what they can
     * change (Daniel, 2026-12-22: «Debe ser lo más fácil posible para él»).
     */
    private const MENUS = [
        'owner' => [
            '' => ['dashboard', 'supers',
                'school' => self::GROUPS['school'],
                'people' => ['Students', 'What you do for a student or a class during the year.', 'students', '#0EA5E9', ['register', 'students', 'exams', 'autopilot']],
                'calendar',
                'bank' => self::GROUPS['bank'],
                'hall' => self::GROUPS['hall']],
            'Activities by level' => ['levels',
                'every' => ['Every level', 'What the five levels share.', 'layers', '#EA580C', ['curriculum', 'points', 'pisa-levels']]],
            'The same for every school' => [
                'shops' => ['City and shops', 'What the students are paid, what there is in the city and what its shops sell.', 'city', '#0891B2', ['salary', 'map', 'mall', 'stores', 'supermarket', 'supermarket-stores', 'npos', 'wellbeing', 'posters']],
                'mails' => ['E-mails', 'What Zedville sends by e-mail.', 'mail', '#3B82F6', ['mailbox', 'templates', 'campaigns']]],
        ],
        'super' => [
            '' => ['dashboard',
                'school' => self::GROUPS['school'],
                'people' => ['Students', 'What you do for a student or a class during the year.', 'students', '#0EA5E9', ['register', 'students', 'exams', 'autopilot', 'campaigns']],
                'calendar',
                'bank' => self::GROUPS['bank'],
                'hall' => self::GROUPS['hall']],
            'Activities by level' => ['levels'],
        ],
        'school' => [
            '' => ['dashboard'],
            'Your school' => ['year', 'grades', 'classes', 'staff', 'protection'],
            'Your students' => ['register', 'students', 'calendar', 'bonuses', 'exams'],
        ],
        'tutor' => [
            '' => ['dashboard', 'mine', 'register', 'calendar', 'extensions', 'exams', 'economics',
                'bank' => ['Bank', 'The money of your students.', 'bank', '#059669', ['bonuses', 'fines', 'loans', 'insurance', 'cards']],
                'hall' => ['City Hall', 'What your students vote, ask for and propose.', 'hall', '#C026D3', ['referendums', 'petitions', 'proposals']]],
        ],
    ];

    /** At the foot of every menu. */
    private const FOOT = ['help', 'settings'];

    /** The other pages of a level that are about its classes. Without a class of the level, there is nobody to do them for (nobody()). */
    private const ABOUT_CLASSES = ['automation', 'intermediate', 'emergencies'];

    /** The lists of the classes and the students of a school: whoever has many schools chooses one first (App\Http\Middleware\WhichSchool). */
    private const OF_A_SCHOOL = ['year', 'classes', 'staff', 'students', 'autopilot', 'calendar', 'bonuses', 'ledger', 'automation', 'intermediate', 'emergencies', 'plans'];

    /** What a role has from the Dashboard and from Help, but not in the menu (Daniel, 2026-10-20, of Autopilot: «add it inside dashboard»). */
    private const ALSO = ['owner' => ['roles'], 'super' => [], 'school' => ['autopilot'], 'tutor' => ['autopilot']];

    /**
     * What a role opens but doesn't change, with what it is for them when it isn't the same. A School Admin's isn't in their menu
     * («solo lo que él puede cambiar», Daniel, 2026-12-22): they find it in Help and in the search box. A Super Admin's is about the
     * levels, and stays with the rest of each level.
     */
    private const LOOK = [
        'super' => [
            'features' => 'What the bank and the city have for this level: loans, credit card, deposit, taxes, investments. It is the same for every school, so only the Owner changes it.',
            'lists' => 'The lists of the Spending activities: what to buy, where and with how much. They are the same for every school, so only the Owner changes them.',
        ],
        'school' => [
            'accounts' => null, 'fines' => null, 'loans' => null, 'insurance' => null, 'cards' => null,
            'referendums' => 'The votes of the city: when each one opens and what came out. The tutors look after them.',
            'petitions' => 'What the students ask the City Hall for, and what they were answered. The tutors answer them.',
        ],
    ];

    /** The icon and the colour of the pages that are an entry of a menu (layouts/partials/admin-icon). */
    private const ICONS = [
        'dashboard' => ['home', '#3B82F6'], 'supers' => ['people', '#B45309'], 'calendar' => ['calendar', '#DC2626'], 'help' => ['help', '#0F766E'], 'settings' => ['settings', '#64748B'],
        'year' => ['sun', '#D97706'], 'grades' => ['cap', '#8B5CF6'], 'classes' => ['board', '#6366F1'], 'staff' => ['people', '#0D9488'], 'protection' => ['shield', '#475569'],
        'register' => ['add', '#00805F'], 'students' => ['students', '#0EA5E9'], 'mine' => ['students', '#0EA5E9'], 'bonuses' => ['zed', '#059669'], 'exams' => ['marks', '#DB2777'],
        'extensions' => ['clock', '#EA580C'], 'economics' => ['graph', '#7C3AED'],
        // not in a menu by themselves, but in the Dashboard's list of what people come to do (App\Services\AdminHome)
        'autopilot' => ['away', '#0891B2'], 'ledger' => ['undo', '#475569'], 'petitions' => ['hall', '#C026D3'], 'fines' => ['fine', '#B45309'],
    ];

    /** The levels' colours, by their order. */
    public const COLOURS = [1 => '#0D9488', 2 => '#16A34A', 3 => '#2563EB', 4 => '#7C3AED', 5 => '#334155'];

    /** The role a person has in the Admin. */
    public static function role(User $user): string
    {
        return match (true) {
            $user->isOwner() => 'owner',
            $user->isSuperAdmin() => 'super',
            $user->isSchoolAdmin() => 'school',
            default => 'tutor',
        };
    }

    /** Whether something said to be for some roles («super school») is for this one: what a Super Admin has, the Owner has too. */
    public static function isFor(string $who, string $role): bool
    {
        $who = explode(' ', $who);

        return in_array($role, $who, true) || ($role === 'owner' && in_array('super', $who, true));
    }

    /** The Owner and a Super Admin see the levels one by one; the school's own people don't. */
    private static function byLevel(string $role): bool
    {
        return in_array($role, ['owner', 'super'], true);
    }

    /** One page, for whoever has it; null when it isn't theirs. The pages of a level take the level. */
    public static function page(string $key, ?User $user = null, ?GradeLevel $level = null): ?object
    {
        $row = self::PAGES[$key] ?? null;
        $user ??= auth()->user();
        if (!$row || !$user || (!self::isFor($row[2], $role = self::role($user)) && !self::onlyLooks($key, $role))) {
            return null;
        }
        // the economics is for the tutors who have classes of the IB levels
        if ($role === 'tutor' && $key === 'economics' && !self::once('economics-' . $user->id, fn () => LearningActivityController::forTutor($user))) {
            return null;
        }
        if (self::byLevel($role) && $level && self::isOfALevel($key) && !self::covers($key, (int) $level->sort_order)) {
            return null;
        }

        return self::make($key, $role, $level);
    }

    /** Whether somebody of this role can open a page but not change anything in it. */
    private static function onlyLooks(string $key, string $role): bool
    {
        return array_key_exists($key, self::LOOK[$role] ?? []);
    }

    /** A page as the menu, the titles and Help take it. */
    private static function make(string $key, string $role, ?GradeLevel $level = null): object
    {
        $row = self::PAGES[$key];
        $byLevel = self::byLevel($role) && self::isOfALevel($key);
        $look = self::onlyLooks($key, $role);
        $address = $row[1] ?? ($level ? 'admin/curriculum/levels/' . $level->id . '/categories' : 'admin/curriculum');
        $later = $level && (int) $level->sort_order >= Level::INTERMEDIATE ? $row['later'] ?? null : null;

        return (object) [
            'key' => $key, 'name' => $row[0], 'what' => ($look ? self::LOOK[$role][$key] : null) ?? $later ?? $row[3], 'words' => $row[4], 'look' => $look,
            'url' => url($address) . ($byLevel && $level && $row[1] ? '?level=' . $level->id : ''),
            'icon' => self::ICONS[$key][0] ?? null, 'colour' => self::ICONS[$key][1] ?? '#475569',
            'level' => $byLevel ? $level : null, 'blank' => $row['blank'] ?? false,
        ];
    }

    /** What a page is called, for a text that names it: always as the menu says. */
    public static function name(string $key): string
    {
        return self::PAGES[$key][0];
    }

    /** What a page is for, under its title. */
    public static function what(string $key): string
    {
        return self::PAGES[$key][3];
    }

    /** Where a page is in the menu of whoever looks, for a text that sends there: «Bank > Loans». */
    public static function path(string $key, ?User $user = null): string
    {
        $group = ($user ??= auth()->user()) ? self::group($key, $user) : null;

        return ($group ? $group->name . ' > ' : '') . self::name($key);
    }

    /**
     * The menu of a person: [label => [entry, …]]. An entry is a page or a group; a group has `parts`, label => pages, and is
     * open when the page being seen is in it.
     */
    public static function menu(User $user, ?object $here = null): array
    {
        $menu = [];
        foreach (self::MENUS[self::role($user)] as $label => $entries) {
            foreach ($entries as $key => $entry) {
                if ($entry === 'levels') {
                    foreach (self::levels() as $level) {
                        $menu[$label][] = self::level($level, $user, $here);
                    }
                } elseif (is_array($entry)) {
                    [$name, $what, $icon, $colour, $keys] = $entry;
                    $pages = self::pages($keys, $user);
                    $menu[$label][] = (object) ['key' => $key, 'name' => $name, 'what' => $what, 'icon' => $icon, 'colour' => $colour, 'level' => null, 'url' => null,
                        'parts' => ['' => $pages], 'open' => $here && !$here->level && $pages->contains('key', $here->key)];
                } elseif ($page = self::page($entry, $user)) {
                    $menu[$label][] = $page;
                }
            }
        }

        return $menu;
    }

    /** The entries at the foot of the menu. */
    public static function foot(User $user): Collection
    {
        return self::pages(self::FOOT, $user);
    }

    /** What a person has that isn't in their menu. */
    public static function also(User $user): Collection
    {
        return self::pages(self::ALSO[self::role($user)], $user);
    }

    /** The group of a level: its own page, and the pages of what it has in their parts. */
    public static function level(GradeLevel $level, User $user, ?object $here = null): object
    {
        $parts = collect(self::LEVEL)->map(fn ($keys) => collect($keys)->map(fn ($key) => self::page($key, $user, $level))->filter()->values())->filter->isNotEmpty();

        return (object) ['key' => 'level-' . $level->id, 'name' => $level->name, 'what' => 'What a class of the ' . $level->name . ' can be given.',
            'icon' => self::initials($level), 'colour' => self::COLOURS[(int) $level->sort_order] ?? '#334155', 'level' => $level,
            'url' => route('admin.levels.show', $level->id), 'parts' => $parts->all(),
            'open' => $here && $here->level && (int) $here->level->id === (int) $level->id];
    }

    /**
     * What a class of each level can be given, for «+ Add activity» in the Calendar.
     *
     * @return array<int, array<int, array{0: string, 1: array<int, array{0: string, 1: string, 2: string}>}>> level => [part, [[name, address, what it is for], …]]
     */
    public static function toGive(User $user): array
    {
        $row = fn ($page) => [$page->name, $page->url, $page->what];
        $votes = self::pages(['referendums'], $user)->map($row)->all();

        return self::levels()->mapWithKeys(fn ($level) => [(int) $level->id => collect(self::level($level, $user)->parts)
            ->map(fn ($pages, $part) => [$part, $pages->whereIn('key', self::GIVE)->map($row)->values()->all()])
            ->push(['City Hall', $votes])->filter(fn ($part) => $part[1])->values()->all()])->all();
    }

    /** «AE» for the Advance Economist. */
    public static function initials(GradeLevel $level): string
    {
        return collect(explode(' ', $level->name))->map(fn ($word) => mb_substr($word, 0, 1))->implode('');
    }

    /**
     * The page being seen, or null for one that isn't in the map: with the level it is seen for, and `own` when it is the page
     * itself and not something inside it.
     */
    public static function here(User $user): ?object
    {
        $request = request();
        if ($request->is('admin/levels/*')) {
            $level = GradeLevel::find((int) $request->segment(3));

            return $level ? (object) ['key' => 'level', 'name' => $level->name, 'what' => null, 'url' => $request->url(), 'level' => $level, 'own' => true] : null;
        }
        // the Academy is a level's too, down to the questions of an exam
        $of = match (true) {
            $request->is('admin/curriculum/levels/*') => (int) $request->segment(4),
            $request->is('admin/curriculum/categories/*') => (int) CurriculumCategory::whereKey((int) $request->segment(4))->value('grade_level_id'),
            $request->is('admin/curriculum/items/*') => (int) CurriculumCategory::whereKey(CurriculumItem::whereKey((int) $request->segment(4))->value('category_id'))->value('grade_level_id'),
            default => 0,
        };
        if ($of && ($level = GradeLevel::find($of)) && ($page = self::page('academy', $user, $level))) {
            $page->own = $request->is('admin/curriculum/levels/*');

            return $page;
        }
        $others = null;
        foreach (self::PAGES as $key => $row) {
            // what hangs from a page is its own too, unless the page says which addresses are
            $own = $row[1] && $request->is($row[1], ...($row['tabs'] ?? []));
            if ($own || ($row[1] && $request->is(...($row['on'] ?? [$row[1] . '/*'])))) {
                // a level without the page (the Automation of the Intermediate): the page, of no level
                $page = self::page($key, $user, self::isOfALevel($key) ? AdminLevel::current() : null) ?? self::page($key, $user);
                if ($page) {
                    $page->own = $own;

                    return $page;
                }
                $others ??= [$key, $own];
            }
        }
        // a page that isn't in the menu of whoever looks, but opens (its address is the only way), has its name all the same
        if ($others) {
            $page = self::make($others[0], self::role($user));
            $page->own = $others[1];

            return $page;
        }

        return null;
    }

    /**
     * A page where something is given to the classes of a level, when the school being managed has none of that level: said under
     * the title, instead of a list that is empty without a reason. Null when there is somebody.
     *
     * @return object{school: ?string, any: bool, levels: Collection}|null with the levels that do have classes: [level, address]
     */
    public static function nobody(User $user, object $page): ?object
    {
        if (!$user->isSuperAdmin() || !$page->level || !($page->own ?? false) || !in_array($page->key, [...self::GIVE, ...self::ABOUT_CLASSES], true)) {
            return null;
        }
        $school = SchoolDomain::find(session('selected_school'));
        $has = SchoolClass::with('grade')->when($school, fn ($q) => $q->where('sid', $school->id))->get();
        if ($has->contains(fn ($class) => (int) $class->grade?->grade_level_id === (int) $page->level->id)) {
            return null;
        }

        return (object) ['school' => $school?->school_name, 'any' => $has->isNotEmpty(),
            'levels' => self::levels()->whereIn('id', $has->pluck('grade.grade_level_id')->filter())->map(fn ($level) => [$level, optional(self::page($page->key, $user, $level))->url])->values()];
    }

    /**
     * Whether a page needs to know the school first: 'always' (the grades are made in one); 'many', only when there are many; 'give', the
     * same, but what it gives can be given in all of them at once. Null for the rest.
     */
    public static function needsSchool(string $key): ?string
    {
        return match (true) {
            $key === 'grades' => 'always',
            in_array($key, self::OF_A_SCHOOL, true) => 'many',
            in_array($key, self::GIVE, true) => 'give',
            default => null,
        };
    }

    /**
     * Where a page is, from the Dashboard to the page itself: [[name, address], …].
     *
     * @return array<int, array{0: string, 1: ?string}>
     */
    public static function trail(User $user, ?object $here): array
    {
        if (!$here || $here->key === 'dashboard') {
            return [];
        }
        $trail = [['Dashboard', url('admin/dashboard')]];
        if ($here->key !== 'level') {
            if ($here->level) {
                $trail[] = [$here->level->name, route('admin.levels.show', $here->level->id)];
            } elseif (($group = self::group($here->key, $user)) && $group->name !== $here->name) {
                $trail[] = [$group->name, null];
            }
        }
        $trail[] = [$here->name, $here->own ? null : $here->url];

        return $trail;
    }

    /** The group of the menu a page is in, or null for one that is an entry of its own. */
    public static function group(string $key, User $user): ?object
    {
        foreach (self::MENUS[self::role($user)] as $entries) {
            foreach ($entries as $group => $entry) {
                if (is_array($entry) && in_array($key, $entry[4], true)) {
                    return (object) ['key' => $group, 'name' => $entry[0]];
                }
            }
        }

        return null;
    }

    /** The levels that have the page being seen, to go from one to another: [level, address, whether it is this one]. */
    public static function levelsOf(User $user, ?object $here): Collection
    {
        if (!$here || !self::byLevel(self::role($user)) || !($here->key === 'level' || self::isOfALevel($here->key))) {
            return collect();
        }

        return self::levels()->map(fn ($level) => [$level, $here->key === 'level' ? route('admin.levels.show', $level->id) : optional(self::page($here->key, $user, $level))->url,
            $here->level && (int) $level->id === (int) $here->level->id])->filter(fn ($one) => $one[1])->values();
    }

    /**
     * Every page of a person in the groups of their menu, for Help: each group {key, name, what, pages}. The pages of the levels
     * are once, each with the levels that have it.
     */
    public static function everything(User $user): Collection
    {
        $groups = collect();
        $alone = collect();
        foreach (self::menu($user) as $entries) {
            foreach ($entries as $entry) {
                if (!isset($entry->parts)) {
                    $alone->push($entry);
                } elseif (!$entry->level) {
                    $groups->push((object) ['key' => $entry->key, 'name' => $entry->name, 'what' => $entry->what, 'pages' => $entry->parts['']]);
                } elseif (!$groups->contains('key', 'levels')) {
                    $groups->push((object) ['key' => 'levels', 'name' => 'Activities by level', 'what' => 'What a class can be given. Choose the level of the class.', 'pages' => self::ofTheLevels($user)]);
                }
            }
        }
        if ($look = self::role($user) === 'school' ? self::pages(array_keys(self::LOOK['school']), $user) : null) {
            $groups->push((object) ['key' => 'look', 'name' => 'Only to look at', 'what' => 'The bank and the City Hall of your students.', 'pages' => $look]);
        }
        $alone = $alone->merge(self::also($user))->merge(self::foot($user))->reject(fn ($page) => in_array($page->key, ['dashboard', 'help'], true));

        return $groups->prepend((object) ['key' => 'main', 'name' => $groups->isEmpty() || $look ? 'Your pages' : 'On their own in the menu', 'what' => null, 'pages' => $alone->values()]);
    }

    /** The pages of the levels, once each, with the part they are in and `levels`: [level, address]. */
    public static function ofTheLevels(User $user): Collection
    {
        return collect(self::LEVEL)->flatMap(fn ($keys, $part) => collect($keys)->map(function ($key) use ($user, $part) {
            $page = self::page($key, $user);
            if ($page) {
                $page->part = $part;
                $page->levels = self::levels()->map(fn ($level) => [$level, optional(self::page($key, $user, $level))->url])->filter(fn ($one) => $one[1])->values();
                $page->url = $page->levels->first()[1] ?? $page->url;
            }

            return $page;
        }))->filter()->values();
    }

    /** What the search box looks through: every page and every question of Help, in few letters. @return array<int, array<string, mixed>> */
    public static function index(User $user): array
    {
        $row = fn ($page, $group = null) => array_filter([
            'n' => $page->name, 'g' => $group, 'l' => $page->what, 'w' => $page->words, 'u' => $page->url, 'b' => $page->blank,
            'v' => isset($page->levels) ? $page->levels->map(fn ($one) => [$one[0]->name, $one[1]])->all() : null,
        ]);

        return collect([$row(self::page('dashboard', $user))])
            ->concat(self::everything($user)->flatMap(fn ($group) => $group->pages->map(fn ($page) => $row($page, $group->key === 'main' ? null : $group->name))))
            ->push($row(self::page('help', $user)))
            ->concat(AdminHelp::for($user)->map(fn ($one) => ['n' => $one->question, 'g' => 'How do I…?', 'w' => $one->words, 'u' => route('admin.help') . '#' . $one->key]))
            ->values()->all();
    }

    /** Whether a page belongs to the levels. */
    public static function isOfALevel(string $key): bool
    {
        return in_array($key, array_merge(...array_values(self::LEVEL)), true);
    }

    /** @return array<string, string> key => address, for the test that looks for pages the map forgets */
    public static function addresses(): array
    {
        return array_filter(array_map(fn ($row) => $row[1], self::PAGES));
    }

    /** Whether a level has a page. */
    private static function covers(string $key, int $order): bool
    {
        $row = self::PAGES[$key];
        [$from, $to] = isset($row['learning']) ? LearningActivityController::SECTIONS[$row['learning']] : [$row['from'] ?? 1, $row['to'] ?? 5];

        return $order >= $from && $order <= $to;
    }

    /** @return Collection<int, object> the pages of a list that a person has */
    private static function pages(array $keys, User $user): Collection
    {
        return collect($keys)->map(fn ($key) => self::page($key, $user))->filter()->values();
    }

    /** The levels in their order. */
    private static function levels(): Collection
    {
        return self::once('levels', fn () => AdminLevel::all());
    }

    /** What the menu, the line at the top and the search ask for several times on one page, asked once. */
    private static function once(string $what, callable $ask)
    {
        $kept = request()->attributes;
        if (!$kept->has('admin-map-' . $what)) {
            $kept->set('admin-map-' . $what, $ask());
        }

        return $kept->get('admin-map-' . $what);
    }
}
