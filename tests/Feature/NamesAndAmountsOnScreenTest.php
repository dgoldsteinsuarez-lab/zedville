<?php

namespace Tests\Feature;

use App\Models\BankAccount;
use App\Models\ConsumerSurvey;
use App\Models\Grade;
use App\Models\Mailbox;
use App\Models\SchoolClass;
use App\Models\Supermarket;
use App\Models\User;
use App\Services\CurrencyExchangeService;
use App\Support\Money;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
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

    /**
     * The till wrote "Ƶ 15.00" in Spanish, French and German too (2026-12-31): a page writes an amount with
     * App\Support\Money (zeds() in a view, Money::style() in its script), never the symbol and a number by itself.
     */
    public function test_a_page_never_writes_the_symbol_and_the_amount_by_itself(): void
    {
        $found = [];
        foreach (File::allFiles(resource_path('views')) as $file) {
            $path = str_replace('\\', '/', $file->getRelativePathname());
            if (preg_match('#^(admin/|tutor/|activity/|citizen-activation\.blade)#', $path)) {
                continue; // in English only, or not in use
            }
            $text = preg_replace(['#/\*.*?\*/#s', '#\{\{--.*?--\}\}#s', '#<!--.*?-->#s', '#^\s*//.*$#m'], '', $file->getContents());
            if (preg_match('/Ƶ(?: |&nbsp;|\x{00A0})?(?:\$\{|\{\{|\d)|[\'"]Ƶ ?[\'"] ?\+ ?Number/u', $text, $m)) {
                $found[] = "$path: {$m[0]}";
            }
        }
        $this->assertSame([], $found);

        // the same rules reach the script of the shops
        $student = User::factory()->create(['role' => 4, 'sid' => 1, 'preferred_language' => 'es']);
        BankAccount::create(['student_id' => $student->id, 'sid' => 1, 'student_name' => $student->name, 'student_email' => $student->email]);
        $this->actingAs($student)->get(route('education.spending-tracker', 'tech-hub'))->assertOk()
            ->assertSee('const MONEY = {"dec":",","thou":".","before":false};', false)
            ->assertSee("<span id=\"checkoutTotal\">0\u{00A0}Ƶ</span>", false);
    }

    /** "56%" stood on the pages in Spanish, French and German too: a page writes a percentage with Money::percent() or zvPct(). */
    public function test_a_page_never_writes_a_percentage_by_itself(): void
    {
        $found = [];
        foreach (File::allFiles(resource_path('views')) as $file) {
            $path = str_replace('\\', '/', $file->getRelativePathname());
            if (preg_match('#^(admin/|tutor/|activity/|citizen-activation\.blade)#', $path)) {
                continue; // in English only, or not in use
            }
            $text = preg_replace(['#<style.*?</style>#s', '#\{\{--.*?--\}\}#s', '#<!--.*?-->#s'], '', $file->getContents());
            // in the text of a tag (not in one of its attributes), or written by the script
            if (preg_match('/>[^<>"\']*(?:\{\{[^}]*\}\}|\$\{[^}]*\}|\d)%\s*</u', $text, $m) || preg_match('/(?:textContent|innerText)\s*=[^;\n]*%[`\'"]/', $text, $m)) {
                $found[] = "$path: {$m[0]}";
            }
        }
        $this->assertSame([], $found);
    }

    /**
     * «Evita los decimales en todo» (Daniel, 2026-12-29), and PISA writes them the same way ("22 zeds for a 10 kg box"):
     * a whole amount has no cents. Only a list of answers where another one has real cents keeps them in all of them, so
     * that the right one doesn't stand out by its form.
     */
    public function test_a_whole_amount_has_no_cents(): void
    {
        $whole = '/(?<![\d.,])(?!0\.00)\d[\d,]*\.00(?!\d)/';
        $found = [];
        foreach (File::files(lang_path('en')) as $file) {
            $texts = array_filter(Arr::dot(require $file->getPathname()), 'is_string');
            foreach ($texts as $key => $text) {
                if (!preg_match($whole, $text)) {
                    continue;
                }
                $list = preg_match('/^(.*\.options\.)\d+$/', $key, $m) ? array_filter($texts, fn ($one) => str_starts_with($one, $m[1]), ARRAY_FILTER_USE_KEY) : [];
                if (!preg_grep('/\d\.(?!00(?!\d))\d\d(?!\d)/', $list)) {
                    $found[] = $file->getFilename() . " $key: $text";
                }
            }
        }
        // the questions, explanations and lessons of the database, by their English text
        foreach (['library', 'daily_questions', 'curriculum'] as $group) {
            foreach (array_keys(require resource_path("content-translations/es/$group.php")) as $text) {
                if (preg_match('/[.?:]$/', $text) && preg_match($whole, $text)) {
                    $found[] = "$group: $text";
                }
            }
        }
        $this->assertSame([], $found);

        $this->assertSame(['65', '67.23', '3,950'], array_map([Money::class, 'bare'], [65, 67.23, '3950.00']));
        $this->assertSame("100\u{00A0}USD", CurrencyExchangeService::amount(100, 'USD'));
        $this->assertSame("94.96\u{00A0}USD", CurrencyExchangeService::amount(94.96, 'USD'));
    }

    /**
     * Until 2026-12-31 the same day was "12/06/2026", "December 6, 2026", "1 enero", "31 Dez" or "1 février", according to the
     * page. The macros of AppServiceProvider write it one way in each language: British in English, "1er" in French.
     */
    public function test_dates_are_written_the_way_of_each_language(): void
    {
        $say = [
            'en' => ['1 Feb', '1 Feb 2027', '1 February', '1 February 2027', '1 February 2027, 09:05', 'February 2027'],
            'es' => ['1 feb.', '1 feb. 2027', '1 de febrero', '1 de febrero de 2027', '1 de febrero de 2027, 09:05', 'febrero de 2027'],
            'fr' => ['1er févr.', '1er févr. 2027', '1er février', '1er février 2027', '1er février 2027, 09:05', 'février 2027'],
            'de' => ['1. Feb.', '1. Feb. 2027', '1. Februar', '1. Februar 2027', '1. Februar 2027, 09:05', 'Februar 2027'],
        ];
        foreach ($say as $language => $dates) {
            $day = \Carbon\Carbon::parse('2027-02-01 09:05')->locale($language);
            $this->assertSame($dates, [$day->shortDay(), $day->shortDate(), $day->dayMonth(), $day->longDate(), $day->longDateTime(), $day->monthYear()]);
        }

        $found = [];
        foreach ([resource_path('views'), app_path('Support'), app_path('Services'), app_path('Http/Controllers')] as $folder) {
            foreach (File::allFiles($folder) as $file) {
                $path = str_replace('\\', '/', $file->getRelativePathname());
                if (preg_match('#^(admin|tutor|Admin|Tutor)/#', $path)) {
                    continue; // in English only
                }
                // Carbon's own long dates are American in English ("L", "LL"), and translatedFormat() leaves out the "de" and the dots
                if (preg_match("/isoFormat\\('(?:LL+|ll+|D+ M+)[^']*'\\)|translatedFormat\\(|->format\\('(?:m\/d|M j|F j)/", $file->getContents(), $m)) {
                    $found[] = "$path: {$m[0]}";
                }
            }
        }
        $this->assertSame([], $found);
    }

    /** "Reste: 20 Ƶ" in French: a colon written by the page comes from colon(), with its space. */
    public function test_a_colon_after_a_text_has_its_space_in_french(): void
    {
        foreach (['en' => ':', 'es' => ':', 'fr' => "\u{00A0}:", 'de' => ':'] as $language => $colon) {
            app()->setLocale($language);
            $this->assertSame($colon, colon());
        }

        $found = [];
        foreach (File::allFiles(resource_path('views')) as $file) {
            $path = str_replace('\\', '/', $file->getRelativePathname());
            if (preg_match('#^(admin/|tutor/|activity/|citizen-activation\.blade|vendor/)#', $path)) {
                continue; // in English only, or not in use
            }
            if (preg_match("/\\{\\{ __\\('[^']+'\\) \\}\\}:(?=[\s<]|\\{\\{)/", $file->getContents(), $m)) {
                $found[] = "$path: {$m[0]}";
            }
        }
        $this->assertSame([], $found);
    }
}
