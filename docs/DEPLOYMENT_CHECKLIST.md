# Zedville - Deployment checklist (branch `fix/admin-access-control` -> live)

Written for the product owner and whoever helps with Hostinger. Do these steps IN ORDER.
Do not skip the backup. Nothing here has been deployed yet.

## 0. Before you start
- [ ] You have reviewed the branch on GitHub (Pull Request diff) and are happy with it.
- [ ] Pick a quiet time (no students online).
- [ ] You have Hostinger hPanel access (Files + Databases).

## 1. Back up (cannot be skipped)
- [ ] hPanel -> Databases -> phpMyAdmin -> Export -> **Custom**, structure **and data** -> download the .sql.
      (Keep this file private: it contains real student data. Store it somewhere safe, NOT in GitHub.)
- [ ] hPanel -> Files -> compress `public_html` to a zip and download it (excluding `vendor` is fine).
- [ ] Check hPanel -> Backups to see whether Hostinger also has an automatic backup. Do not assume it.

## 2. Upload the new code
- [ ] Upload the changed files (or pull the branch) into `public_html`.
- [ ] Do NOT overwrite `.env` on the server. Do NOT upload your local `.env`.
- [ ] If `composer.json`/`composer.lock` changed (they did not in this branch), run `composer install --no-dev` on the server.
- [ ] `public/asset` already exists on the server; it was only copied into the repo as a backup.

## 3. Run the database migrations
Run on the server (SSH or hPanel terminal) from the project folder:

    php artisan migrate --status        # shows what is pending
    php artisan migrate --force

Expected pending migrations are all in `database/migrations` named `2026_09_30_*`, `2026_10_01_*`,
`2026_10_02_*`, `2026_10_03_*`. They were tested against a copy of the real live structure and are safe to
run on tables that already exist (they only add what is missing). They ADD: `class_tutor`, `grade_levels`,
`autopilot_periods`, `users.nickname`, `users.must_change_password`, `classes.grade_level_id`,
`petitions/referendums.sid + class_id`, `mascots.sid`, some timestamp columns. Nothing is dropped or emptied.

**Critical one:** `2026_10_03_000007_backfill_civic_chamber_school` gives old petitions/referendums a school.
If it is skipped, students will no longer see any old referendum or petition.

**Learning content (Log In questions + FinHero Library):** after migrating, check hPanel -> Databases ->
phpMyAdmin -> `login_questions`. If it already has the OLD Rookie questions, delete them first (Admin ->
Log In Questions), otherwise students get old and new versions side by side. Then load the content:

    php artisan db:seed --class=RookieLearningContentSeeder --force
    php artisan db:seed --class=LevelLearningContentSeeder --force

The second one loads the Junior's and the Intermediate's Log In questions and the Intermediate's Library
(2026-11-09). Since 2026-11-15 it also loads the PISA topics: the Rookie's Log In questions for months 9-10
and 5 Rookie Library modules, 3 more Intermediate questions in months 1, 3, 5, 6, 7 and 9, and the
Intermediate's modules 9-14. Both only add questions that aren't there yet, so running them twice is safe.
Without them, the Library and the Library activity dropdown are empty. Later on 2026-11-15 it also got
the Advance's and the Advance Economist's Log In questions (100 each) and the first Libraries of the Junior
(lib_junior_1-10), the Advance (lib_advance_1-9) and the Advance Economist (lib_economist_1-9).

**Final exam for each level (2026-11-16):**

    php artisan db:seed --class=LevelFinalExamSeeder --force

It adds one real exam, switched on, to each level's Exams category: the Junior's, the Rookie's, the
Intermediate's, the Advance's and the Advance Economist's, 15 questions each. Running it twice is safe. Students
see it in Academy > Exams, but can only take it once a tutor opens it for their class on the exam day
(Admin -> Exam results -> Open for a class).

**More PISA practice (2026-11-16):**

    php artisan db:seed --class=PisaPracticeContentSeeder --force

It adds the 14 new activities (42 in all) and copies their pictures to public/uploads/curriculum. Activities
already there, and what admins changed in them, are left as they are, so running it twice is safe.

**The Junior's bank activities (2026-11-16):** migration `2026_11_16_200000_add_who_charged_me_activity` adds the
built-in activity "Who charged me this?" for the Junior and the Rookie. Admins assign it, and create "Send the
gift" activities, in Admin -> Engagement -> Bank activities.

**Plan of the month at a third (2026-11-15):** migration `2026_11_15_220000_plan_of_the_month_from_six_percent`
divides every Low and High plan (Junior and Rookie) by 3: Low 240-300 Ƶ, High 370-530 Ƶ, and rescales the
prices inside each description in every language. It changes every Low/High plan on the live site, also one an
admin edited; the Intermediate's plans are not touched. `migrate:rollback` triples them again (to tens).

**Plans true to real prices (2026-11-16):** migration `2026_11_16_100000_plans_of_the_month_true_to_real_prices`
must run after the one above. It rewrites what 57 plans buy (Low, High and the Intermediate's), at Spanish
prices with 1 Ƶ ≈ 1 €, in every language; each plan keeps its cost. A plan whose name or cost an admin changed
is left alone. "Ski week in Hayek Peaks" and "Diving certificate on Samuelson Island" become new plans ("Ski
weekend in Hayek Peaks", "First dives on Samuelson Island"); the old two stay inactive in Admin -> (level) ->
Spending 4 so past bank lines keep their translated names. Leave them inactive. `migrate:rollback` doesn't
bring back the old texts.

**Supermarket unit prices (2026-11-15):** migration `2026_11_15_210000_add_unit_prices_to_supermarkets` adds
`supermarkets.unit` and `pack_size` and fills them for the catalog's product names (Chicken, Rice, Milk...).
A product added on the live site under another name gets no "price per kilo" label until someone sets its
Unit and Pack size in Admin -> Supermarket; nothing else changes for it.

**Everything of 26 December 2026:** twelve migrations, `2026_12_26_100000` to `2026_12_26_300000`, in their order.
They add tables and columns (referendums as an activity, Holistonomy and Maths progress, PISA rounds, the course
and minutes of each class, the tutor's language, school forms, Zedville's posters and Wellbeing Room items,
forgotten passwords, the mailbox, school holidays, contracts and the privacy log) and put real prices in the
consumer survey. None of them deletes anything a school has written.
- Files that go with them and are easy to forget: `public/libs/` (the site loads nothing from other companies any
  more), `resources/legal/` (the contract's clauses), `public/asset/front/images/default-avatar.png`, and
  `public/uploads/curriculum/` (PISA pictures: not in git, copy them by hand).
- `public/.htaccess` changed (no `.php` but `index.php`, no scripts inside SVG files). Compare it with the
  server's first. The root `.htaccess` stays as it is on the server.
- After the migrations: Admin > (level) > Automation still shows each class's months, with its course and minutes.

**The tutor sees everything, no PISA ranking, who runs Zedville (27 December 2026):** two migrations,
`2026_12_27_100000_a_company_can_run_zedville` (four columns in `legal_details`: person or company, registry, who signs) and
`2026_12_27_110000_a_time_that_happened_stays` (the log of "See Zedville as" keeps when it began).
- Delete these three files on the server, they are gone from the branch: `app/Console/Commands/AwardPisaLeaderboardBonus.php`,
  `app/Services/PisaLeaderboardService.php`, `resources/views/education/pisa/leaderboard.blade.php`.
- `App\Support\Legal::VERSION` is the day of the deployment. Once schools have signed, a new version asks them to sign again,
  and they are told 30 days before.
- The monthly donation counts for the Engagement badge from now on. If the month's badges were already written (last day,
  23:59), write them again: `php artisan badges:calculate-monthly --month=12 --year=2026`.
- A class with the Automation already on keeps the months it has; "Turn it on" again gives it the new mix.

Then clear caches:

    php artisan config:clear && php artisan route:clear && php artisan view:clear

## 4. Nicknames (automatic)
Existing accounts get their first name (max 15 chars) as nickname automatically (migration `2026_10_03_000008`).

## 4b. Ask IT to check the live users table (read-only query in phpMyAdmin)
The live `users` table has NO database-level uniqueness on `email` or `citizenId` (only the form checks it).
Run these two; both should return zero rows. Do not "fix" anything without a backup:

    SELECT email, COUNT(*) FROM users GROUP BY email HAVING COUNT(*) > 1;
    SELECT citizenId, COUNT(*) FROM users WHERE citizenId IS NOT NULL GROUP BY citizenId HAVING COUNT(*) > 1;

If both are empty, adding unique indexes later is safe. If not, tell me and we plan the cleanup first.

## 5. Smoke test (10 minutes)
Log in as each role and check:
- [ ] Super Admin: dashboard, School Domain, School Users (create a Tutor, note the one-time password), Reverse / Adjust page opens.
- [ ] School Admin (of a real school): sees ONLY their own school's students/classes. Grade / Class page opens.
- [ ] Tutor: "My Students" lists only their class(es); cannot open School Users or Role pages (403 expected).
- [ ] Student: dashboard, bank transfer between two test students works, civic chamber shows referendums.
- [ ] A newly created Tutor is forced to change the temporary password on first login.

## 6. Scheduled jobs (cron)
- [ ] hPanel -> Advanced -> Cron Jobs must have: `* * * * * php /home/<user>/public_html/artisan schedule:run`
- [ ] Ask whoever set it up whether it has been running (the old code had a bug that could stop it - fixed in this branch).
- [ ] **Monthly penalty:** today it is only applied when a student logs in on the last day of the month, so students who do not log in that day escape it.
      The new scheduled job `penalty:apply` fixes that but is OFF by default. To switch it on, add `ZEDVILLE_AUTO_PENALTY=true` to the server `.env`
      (then `php artisan config:clear`). Do it only after the owner agrees: it will start charging students who never log in on the last day.
      Preview first (on the last day of a month): `php artisan penalty:apply` (writes nothing). Students on approved Autopilot are skipped.
- [ ] Autopilot month-end job (`autopilot:apply --write`) only writes a zero-amount history line. No money moves.

## 6b. E-mails (once)
- [ ] The Super Admin connects Zedville's mailbox in Admin > Users > E-mails, with an app password they create at Google and type there
      themselves (never in a file or a message). It is kept encrypted with APP_KEY: with a new key, connect it again.
- [ ] Then: log-in page > "Forgot password?" with a real address. The link must arrive. Without a mailbox, the tutor's click still works.
- [ ] A personal Gmail is for tests with invented students: Google signs no data-processing agreement for it. Before real
      students, connect a mailbox of zedville.com at the hosting company, or stay with the tutor's click.

## 6c. Privacy (once, and before any real student)
- [ ] The Super Admin writes who runs Zedville in Admin > Users > Privacy and contracts: a person, or a company or association
      that is already registered. Until then the public legal pages say that Zedville is being tested, and no school can sign.
- [ ] Look at the headers on the live site (`curl -sI https://zedville.com/login`): `content-security-policy` with
      `default-src 'self'`, `strict-transport-security`, `x-content-type-options`, `referrer-policy`. The hosting company
      adds its own `content-security-policy: upgrade-insecure-requests`; the two together are fine.
- [ ] Open a page of each kind (log-in, FinHero, PISA, Library, Admin) with the browser's console open: no red line about
      something the browser refused to load. If there is one, bring that file into `public/libs`; don't open the policy.
- [ ] `php artisan schedule:list` shows the daily cleaning at 03:00 (it deletes what the privacy policy says).
- [ ] Every school signs its contract on the internet before its students' real names go in. In Admin > Users > Privacy
      and contracts, a school without a contract shows as such.
- [ ] Once there are real students: no copy of the database older than 30 days in `~/backups`, none on a computer, and a
      new `storage/logs/laravel.log` (the old one may hold e-mail addresses).

## 6d. The school year (each school, once)
- [ ] Dashboard > Months and holidays: first and last month, and the holidays. The Automation, the fines and the students'
      calendar follow them. A school with no months chosen counts from April to March.
- [ ] A class that begins in the second semester: choose its month in the Automation's "Begins in", or in Users > Classes,
      "Its Month 1 in Zedville", at the levels without Automation.

## 7. Rollback (if something is badly wrong)
1. Put the old files back from the zip you downloaded in step 1.
2. Restore the database ONLY if data was damaged: phpMyAdmin -> Import the step-1 .sql.
   (The migrations only add things, so for a plain code problem restoring the code alone is enough.)
3. `php artisan config:clear && php artisan view:clear && php artisan route:clear`

## Known open items (not blockers)
- FinHero points can be claimed from the browser without proof (capped per month, rate-limited). Real fix = move game logic to the server.
- The live web root is the project root: `composer.json` and `vendor/` are reachable by URL. `.env` and `.git` are blocked.
- Autopilot does NOT yet apply class-average money (rules pending).
- Transfers are two unlinked ledger lines; reversing a transfer means reversing both lines.
