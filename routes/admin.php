<?php
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminStudentController;
use App\Http\Controllers\Admin\AdminEmailTemplateController;
use App\Http\Controllers\Admin\WellbeingController;
use App\Http\Controllers\Admin\CivicChamberController;
use App\Http\Controllers\Tutor\TutorStudentController;
use App\Http\Controllers\Tutor\AssignmentExtensionController;
use App\Http\Controllers\Admin\SalaryBonusController;
use App\Http\Controllers\Admin\NpoController;
use App\Http\Controllers\Admin\RoomPosterController;
use App\Http\Controllers\Admin\SpendBudgetProductController;
use App\Http\Controllers\Admin\CityMallStoreController;
use App\Http\Controllers\Admin\SupermarketProductController;
use App\Http\Controllers\Admin\MbaPositionController;
use App\Http\Controllers\Admin\EmergencyFundPositionController;
use App\Http\Controllers\Admin\HighBudgetActivityController;

Route::middleware(['auth', 'admin'])->group(function () {

// ================================================================
// Open to any admin-tier role (Super Admin, School Admin, Tutor) —
// everyone manages their own profile, has a dashboard, etc.
// ================================================================

// Dashboard Routes
Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
Route::post('/school', [AdminDashboardController::class, 'setSchool'])->name('admin.school');
// Help and the search box at the top; the first page of each level is with the Super Admin's (Daniel, 2026-12-30)
Route::controller(\App\Http\Controllers\Admin\AdminGuideController::class)->group(function () {
    Route::get('/help', 'help')->name('help');
    Route::get('/find/index', 'index')->name('find.index');
    Route::get('/find', 'find')->name('find');
});
// what a class has already, month by month, for the forms that give it something (Daniel, 2026-12-30)
Route::get('/class-months', \App\Http\Controllers\Admin\ClassMonthsController::class)->name('class-months');

// Profile Routes
Route::get('/profile', [AdminDashboardController::class, 'profile'])->name('profile');
Route::post('/profile', [AdminDashboardController::class, 'updateProfile'])->name('updateProfile');
Route::post('/profile/password', [AdminDashboardController::class, 'updatePassword'])->name('updatePassword'); // ✅ Typo fixed

// Tutor's own student list (self-scoped to their assigned classes inside the controller)
Route::get('/my-students', [TutorStudentController::class, 'index'])->name('tutor.my-students');
Route::get('/my-students/{studentId}', [TutorStudentController::class, 'show'])->name('tutor.my-students.show');
// How the students of a class get their accounts, with the messages to send (App\Services\StudentRegistration)
Route::controller(\App\Http\Controllers\Admin\StudentRegistrationController::class)->prefix('register-students')->name('registration.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{class}/sheet', 'sheet')->name('sheet');
    Route::post('/{class}/accounts', 'store')->middleware('role:super_admin,school_admin')->name('store');
});
// A Tutor changing their own Class's language (overrides the Grade's choice)
Route::put('/my-classes/{classId}/language', [\App\Http\Controllers\Tutor\ClassLanguageController::class, 'update'])->name('tutor.class-language');

// Autopilot for students (approved absence) - every action is scope-checked inside the controller
Route::get('/autopilot', [\App\Http\Controllers\Admin\AutopilotController::class, 'index'])->name('autopilot.index');
Route::post('/autopilot', [\App\Http\Controllers\Admin\AutopilotController::class, 'store'])->name('autopilot.store');
Route::post('/autopilot/{id}/cancel', [\App\Http\Controllers\Admin\AutopilotController::class, 'cancel'])->name('autopilot.cancel');
Route::post('/autopilot/batch/{batch}/cancel', [\App\Http\Controllers\Admin\AutopilotController::class, 'cancelBatch'])->name('autopilot.cancel-batch');

// A Tutor switching Autopilot on/off for their own citizen account
Route::post('/autopilot/toggle-self', [\App\Http\Controllers\Admin\AutopilotController::class, 'toggleSelf'])->name('autopilot.toggle-self');

// Assignment due-date extensions - scope-checked inside the controller
Route::get('/extensions', [AssignmentExtensionController::class, 'index'])->name('tutor.extensions.index');
Route::post('/extensions', [AssignmentExtensionController::class, 'store'])->name('tutor.extensions.store');
Route::delete('/extensions/{extension}', [AssignmentExtensionController::class, 'destroy'])->name('tutor.extensions.destroy');

// Salary bonuses (one-time or recurring) - scope-checked inside the controller
Route::get('/salary-bonuses', [SalaryBonusController::class, 'index'])->name('salary-bonuses.index');
Route::post('/salary-bonuses', [SalaryBonusController::class, 'store'])->name('salary-bonuses.store');
Route::post('/salary-bonuses/{id}/pause', [SalaryBonusController::class, 'pause'])->name('salary-bonuses.pause');
Route::post('/salary-bonuses/{id}/resume', [SalaryBonusController::class, 'resume'])->name('salary-bonuses.resume');
Route::post('/salary-bonuses/{id}/cancel', [SalaryBonusController::class, 'cancel'])->name('salary-bonuses.cancel');
// The students' personal loans, from the Intermediate (App\Services\LoanService) - read-only, scoped in the controller
Route::get('/loans', [\App\Http\Controllers\Admin\LoanAdminController::class, 'index'])->name('loans.index');
// The students' health insurance plans, from the Intermediate (App\Services\InsuranceService) - read-only, scoped in the controller
Route::get('/health-insurance', [\App\Http\Controllers\Admin\InsuranceAdminController::class, 'index'])->name('insurance.index');
// The students' credit cards, from the Intermediate (App\Services\CreditCardService) - read-only, scoped in the controller
Route::get('/credit-cards', [\App\Http\Controllers\Admin\CreditCardAdminController::class, 'index'])->name('cards.index');

// Fines for Required activities not done in time - scoped to the admin's students; the amount, the same for every school, is the Owner's
Route::get('/activity-fines', [\App\Http\Controllers\Admin\ActivityFineController::class, 'index'])->name('activity-fines.index');
Route::post('/activity-fines/settings', [\App\Http\Controllers\Admin\ActivityFineController::class, 'settings'])->name('activity-fines.settings')->middleware('role:owner');

// The salary of the city, the same for every school (App\Models\CitySalary)
Route::middleware('role:owner')->controller(\App\Http\Controllers\Admin\CitySalaryController::class)->prefix('salary')->name('salary.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'store')->name('store');
    Route::delete('/{salary}', 'destroy')->name('destroy');
});

// The quotes the students propose for the city - staff review (Super Admin + Tutor only, per doc)
Route::middleware('role:super_admin,tutor')->group(function () {
    Route::get('/city-proposals', [CivicChamberController::class, 'cityProposalsIndex'])->name('city-proposals.index');
    Route::post('/city-proposals/{id}/approve', [CivicChamberController::class, 'cityProposalApprove'])->name('city-proposals.approve');
    Route::post('/city-proposals/{id}/reject', [CivicChamberController::class, 'cityProposalReject'])->name('city-proposals.reject');
});

//For Calender
Route::get('/calendar', [AdminDashboardController::class, 'calendar'])->name('admin.calendar');
Route::get('/calendar/activities', [AdminDashboardController::class, 'calendarActivities'])->name('calendar.activities');

// Civic Chamber — viewing only (taking action is restricted further below)
Route::get('/referendum', [\App\Http\Controllers\Admin\ReferendumController::class, 'index'])->name('referendum.index');
Route::get('/petition', [CivicChamberController::class, 'petitionIndex'])->name('petition.index');
Route::get('/petition/show/{id}', [CivicChamberController::class, 'petitionShow'])->name('petition.show');

// Wellbeing Room: the same for every school
Route::middleware('role:owner')->group(function () {
    Route::get('/wellbeing', [WellbeingController::class, 'index'])->name('wellbeing.index');
    Route::get('/wellbeing/create', [WellbeingController::class, 'create'])->name('wellbeing.create');
    Route::post('/wellbeing/store', [WellbeingController::class, 'store'])->name('wellbeing.store');
    Route::post('/wellbeing/switch', [WellbeingController::class, 'switchItem'])->name('wellbeing.switch');
    Route::get('/wellbeing/edit/{id}', [WellbeingController::class, 'edit'])->name('wellbeing.edit');
    Route::put('/wellbeing/update/{id}', [WellbeingController::class, 'update'])->name('wellbeing.update');
    Route::delete('/wellbeing/delete/{id}', [WellbeingController::class, 'destroy'])->name('wellbeing.destroy');
});


// ================================================================
// The Owner and the Super Admins (role:super_admin lets both in): the
// schools, each Super Admin with theirs (App\Support\Reach). What is the
// same for every school - what the shops sell, the questions, the
// levels, the mailbox - is only the Owner's (role:owner; Daniel,
// 2026-12-30: "each admin would handle about 20 school").
// ================================================================
Route::middleware('role:owner')->controller(\App\Http\Controllers\Admin\SuperAdminController::class)->prefix('super-admins')->name('super-admins.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'store')->name('store');
    Route::put('/schools', 'schools')->name('schools');
    Route::put('/{superAdmin}', 'update')->name('update');
    Route::post('/{superAdmin}/password', 'password')->name('password');
    Route::post('/{superAdmin}/enter', 'enter')->name('enter');
    Route::delete('/{superAdmin}', 'destroy')->name('destroy');
});

Route::middleware('role:super_admin')->group(function () {
    // the first time a Super Admin logs in: to keep the students' data secret (Middleware\WithinReach)
    Route::get('/promise', [\App\Http\Controllers\Admin\SuperAdminController::class, 'promise'])->name('promise');
    Route::post('/promise', [\App\Http\Controllers\Admin\SuperAdminController::class, 'promised'])->name('promise.store');
    Route::get('/levels/{level}', [\App\Http\Controllers\Admin\AdminGuideController::class, 'level'])->whereNumber('level')->name('levels.show');

    // Spending Activity: the shopping lists and the plans of the month (2026-10-31),
    // each level's from the menu by level (App\Support\AdminLevel, 2026-11-02)
    Route::middleware('admin.level')->group(function () {
        Route::get('/spending/shopping-lists', [\App\Http\Controllers\Admin\SpendingCatalogController::class, 'lists'])->name('spending.lists');
        Route::post('/spending/shopping-lists', [\App\Http\Controllers\Admin\SpendingCatalogController::class, 'saveList'])->name('spending.lists.store')->middleware('role:owner');
        Route::put('/spending/shopping-lists/{activity}', [\App\Http\Controllers\Admin\SpendingCatalogController::class, 'saveList'])->name('spending.lists.update')->middleware('role:owner');
        Route::get('/spending/plans', [\App\Http\Controllers\Admin\SpendingCatalogController::class, 'plans'])->name('spending.plans');
        Route::post('/spending/plans', [\App\Http\Controllers\Admin\SpendingCatalogController::class, 'savePlan'])->name('spending.plans.store')->middleware('role:owner');
        Route::put('/spending/plans/{plan}', [\App\Http\Controllers\Admin\SpendingCatalogController::class, 'savePlan'])->name('spending.plans.update')->middleware('role:owner');
        Route::post('/spending/plans/{plan}/toggle', [\App\Http\Controllers\Admin\SpendingCatalogController::class, 'togglePlan'])->name('spending.plans.toggle')->middleware('role:owner');
        // the automation of the monthly spending, Junior and Rookie (App\Services\SpendingAutomation, 2026-12-22)
        Route::get('/spending/automation', [\App\Http\Controllers\Admin\SpendingAutomationController::class, 'index'])->name('spending.automation');
        Route::post('/spending/automation', [\App\Http\Controllers\Admin\SpendingAutomationController::class, 'store'])->name('spending.automation.store');
        Route::put('/spending/automation/{class}', [\App\Http\Controllers\Admin\SpendingAutomationController::class, 'update'])->name('spending.automation.update');
        Route::post('/spending/automation/{class}/copy', [\App\Http\Controllers\Admin\SpendingAutomationController::class, 'copy'])->name('spending.automation.copy');
        Route::delete('/spending/automation/{class}', [\App\Http\Controllers\Admin\SpendingAutomationController::class, 'destroy'])->name('spending.automation.off');
        Route::post('/spending/classes/{class}', [\App\Http\Controllers\Admin\SpendingCatalogController::class, 'classKind'])->name('spending.class-kind');
        Route::post('/spending/levels', [\App\Http\Controllers\Admin\SpendingCatalogController::class, 'levelKind'])->name('spending.level-kind');
    });

    // Reverse a transaction / reset a balance (append-only, reason required)
    Route::get('/ledger', [\App\Http\Controllers\Admin\LedgerController::class, 'index'])->name('ledger.index');
    Route::post('/ledger/reverse/{id}', [\App\Http\Controllers\Admin\LedgerController::class, 'reverse'])->name('ledger.reverse');
    Route::post('/ledger/reset', [\App\Http\Controllers\Admin\LedgerController::class, 'reset'])->name('ledger.reset');

    // The city, the PISA levels, the curriculum and the names of the roles: the same for every school
    Route::middleware('role:owner')->group(function () {
        // City Map, Phase 1 (2026-10-19) - the one shared city map hero image,
        // and a read-only per-Grade address list.
        Route::get('/city-map', [\App\Http\Controllers\Admin\CityMapController::class, 'index'])->name('city-map.index');
        Route::post('/city-map/image', [\App\Http\Controllers\Admin\CityMapController::class, 'uploadImage'])->name('city-map.upload');
        Route::get('/city-map/addresses/{grade}', [\App\Http\Controllers\Admin\CityMapController::class, 'addresses'])->name('city-map.addresses');
        Route::get('/city-map/streets', [\App\Http\Controllers\Admin\CityMapController::class, 'streets'])->name('city-map.streets');
        Route::get('/city-map/streets/{street}/edit', [\App\Http\Controllers\Admin\CityMapController::class, 'editStreet'])->name('city-map.streets.edit');
        Route::put('/city-map/streets/{street}', [\App\Http\Controllers\Admin\CityMapController::class, 'updateStreet'])->name('city-map.streets.update');

        // PISA's own official proficiency/difficulty levels (Financial
        // Literacy seeded) - a global reference catalog, separate from Grade
        // Levels, for Daniel to build PISA-practice assignments against
        // later (bugs.md, 2026-10-20).
        Route::get('/pisa', [\App\Http\Controllers\Admin\PisaLevelController::class, 'index'])->name('pisa.index');
        Route::post('/pisa', [\App\Http\Controllers\Admin\PisaLevelController::class, 'store'])->name('pisa.store');
        Route::put('/pisa/{pisaLevel}', [\App\Http\Controllers\Admin\PisaLevelController::class, 'update'])->name('pisa.update');
        Route::delete('/pisa/{pisaLevel}', [\App\Http\Controllers\Admin\PisaLevelController::class, 'destroy'])->name('pisa.destroy');
        Route::get('/pisa/levels/{pisaLevel}/activities', [\App\Http\Controllers\Admin\PisaLevelController::class, 'activities'])->name('pisa.activities');

        // Curriculum ("Academy") authoring: Level -> Categories -> Items -> Questions
        // (bugs.md, 2026-10-20 - PISA/Grade Level curriculum).
        Route::get('/curriculum', [\App\Http\Controllers\Admin\CurriculumController::class, 'index'])->name('curriculum.index');
        Route::get('/curriculum/levels/{level}/categories', [\App\Http\Controllers\Admin\CurriculumController::class, 'categories'])->name('curriculum.categories');
        Route::post('/curriculum/levels/{level}/categories', [\App\Http\Controllers\Admin\CurriculumController::class, 'storeCategory'])->name('curriculum.categories.store');
        Route::put('/curriculum/categories/{category}', [\App\Http\Controllers\Admin\CurriculumController::class, 'updateCategory'])->name('curriculum.categories.update');
        Route::delete('/curriculum/categories/{category}', [\App\Http\Controllers\Admin\CurriculumController::class, 'destroyCategory'])->name('curriculum.categories.destroy');
        Route::get('/curriculum/categories/{category}/items', [\App\Http\Controllers\Admin\CurriculumController::class, 'items'])->name('curriculum.items');
        Route::post('/curriculum/categories/{category}/items', [\App\Http\Controllers\Admin\CurriculumController::class, 'storeItem'])->name('curriculum.items.store');
        Route::put('/curriculum/items/{item}', [\App\Http\Controllers\Admin\CurriculumController::class, 'updateItem'])->name('curriculum.items.update');
        Route::delete('/curriculum/items/{item}', [\App\Http\Controllers\Admin\CurriculumController::class, 'destroyItem'])->name('curriculum.items.destroy');
        Route::get('/curriculum/items/{item}/questions', [\App\Http\Controllers\Admin\CurriculumController::class, 'questions'])->name('curriculum.questions');
        Route::post('/curriculum/items/{item}/questions/save', [\App\Http\Controllers\Admin\CurriculumController::class, 'saveQuestion'])->name('curriculum.questions.save');
        Route::delete('/curriculum/questions/{question}', [\App\Http\Controllers\Admin\CurriculumController::class, 'destroyQuestion'])->name('curriculum.questions.destroy');

        // Role Routes
        Route::get('/role', [AdminDashboardController::class, 'role'])->name('role');
        Route::post('/role/add', [AdminDashboardController::class, 'addRole'])->name('admin.role.add');
        Route::delete('/role/delete/{id}', [AdminDashboardController::class, 'deleteRole'])->name('admin.role.delete');
        Route::get('/role/details/{id}', [AdminDashboardController::class, 'roleDetails'])->name('admin.role.details');
        Route::put('/role/edit/{id}', [AdminDashboardController::class, 'updateRole'])->name('admin.role.update');
    });

    //School Domain — provisioning a new school on the platform
    Route::get('/school-domain', [AdminDashboardController::class, 'schoolDomain'])->name('school-domain');
    Route::post('/school-domain/add', [AdminDashboardController::class, 'addschoolDomain'])->name('admin.school-domain.add');
    Route::put('/school-domain/edit/{id}', [AdminDashboardController::class, 'updateschoolDomain'])->name('admin.school-domain.update');
    Route::delete('/school-domain/delete/{id}', [AdminDashboardController::class, 'deleteschoolDomain'])->name('admin.school-domain.delete');

    // the mailbox Zedville sends the link of a forgotten password from (Daniel, 2026-12-26): one for every school
    Route::middleware('role:owner')->controller(\App\Http\Controllers\Admin\MailSenderController::class)->prefix('mail-sender')->group(function () {
        Route::get('/', 'edit')->name('mail-sender');
        Route::put('/', 'update')->name('mail-sender.update');
        Route::delete('/', 'destroy')->name('mail-sender.off');
    });

    // who runs Zedville, the contract of each school and whether it is ready for real students (Daniel, 2026-12-26)
    Route::controller(\App\Http\Controllers\Admin\PrivacyController::class)->prefix('privacy')->group(function () {
        Route::get('/', 'index')->name('privacy');
        Route::put('/', 'update')->name('privacy.update')->middleware('role:owner');
        Route::post('/contract/{school}', 'contract')->name('privacy.contract');
    });

    // The form a school fills in before it starts, and the school created from its answers (Daniel, 2026-12-25)
    Route::prefix('school-forms')->name('school-forms.')->controller(\App\Http\Controllers\Admin\SchoolFormController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('/{form}', 'show')->name('show');
        Route::post('/{form}/school', 'create')->name('create');
        Route::put('/{form}/link', 'toggle')->name('toggle');
        Route::delete('/{form}', 'destroy')->name('destroy');
    });

    //For Email Template / campaign system — create templates, target a
    //school/grade/selected students, send now or schedule (bugs.md, 2026-10-20)
    //
    //No "admin." prefix on these names - this whole group is already loaded
    //under RouteServiceProvider's ->name('admin.') group, so a self-prefixed
    //name here would register as the double admin.admin.* (a pre-existing
    //mistake on a few older routes elsewhere in this file - not followed here).
    // the templates are the same for every school; a campaign is of whoever sends it
    Route::middleware('role:owner')->group(function () {
        Route::get('/email-templates', [AdminEmailTemplateController::class, 'templates'])->name('email-templates.index');
        Route::get('/email-templates/create', [AdminEmailTemplateController::class, 'createTemplate'])->name('email-templates.create');
        Route::post('/email-templates', [AdminEmailTemplateController::class, 'storeTemplate'])->name('email-templates.store');
        Route::get('/email-templates/{id}/edit', [AdminEmailTemplateController::class, 'editTemplate'])->name('email-templates.edit');
        Route::put('/email-templates/{id}', [AdminEmailTemplateController::class, 'updateTemplate'])->name('email-templates.update');
        Route::delete('/email-templates/{id}', [AdminEmailTemplateController::class, 'destroyTemplate'])->name('email-templates.delete');
    });

    Route::get('/email-campaigns', [AdminEmailTemplateController::class, 'campaigns'])->name('email-campaigns.index');
    Route::get('/email-campaigns/create', [AdminEmailTemplateController::class, 'createCampaign'])->name('email-campaigns.create');
    Route::post('/email-campaigns', [AdminEmailTemplateController::class, 'storeCampaign'])->name('email-campaigns.store');
    Route::post('/email-campaigns/{id}/cancel', [AdminEmailTemplateController::class, 'cancelCampaign'])->name('email-campaigns.cancel');
});


// ================================================================
// Super Admin + School Admin — institutional/organisational setup.
// Per the doc: School Admin registers accounts and organises classes
// and curriculum content, but doesn't touch individual petitions,
// referendums, or Wellbeing content.
// ================================================================
Route::middleware('role:super_admin,school_admin')->group(function () {
    // the school's own contract about the students' data, the letter for the families and the sheet for its records
    Route::get('/data-protection', [\App\Http\Controllers\Admin\PrivacyController::class, 'own'])->name('data-protection');

    // School Users: create School Admins/Tutors, assign Tutors to classes
    Route::get('/staff', [\App\Http\Controllers\Admin\StaffController::class, 'index'])->name('staff.index');
    Route::post('/staff', [\App\Http\Controllers\Admin\StaffController::class, 'store'])->name('staff.store');
    Route::post('/staff/{id}/classes', [\App\Http\Controllers\Admin\StaffController::class, 'updateClasses'])->name('staff.classes');
    Route::delete('/staff/{id}', [\App\Http\Controllers\Admin\StaffController::class, 'destroy'])->name('staff.destroy');

    //Grade / Class
    Route::get('/grade', [AdminDashboardController::class, 'grade'])->name('grade');
    Route::post('/grade/add', [AdminDashboardController::class, 'addGrade'])->name('admin.grade.add');
    Route::put('/grade/edit/{id}', [AdminDashboardController::class, 'updateGrade'])->name('admin.grade.update');
    Route::delete('/grade/delete/{id}', [AdminDashboardController::class, 'deleteGrade'])->name('admin.grade.delete');
    Route::post('/grade-level/add', [AdminDashboardController::class, 'addGradeLevel'])->name('admin.grade-level.add')->middleware('role:owner');
    Route::put('/grade-level/edit/{id}', [AdminDashboardController::class, 'updateGradeLevel'])->name('admin.grade-level.update')->middleware('role:owner');
    Route::delete('/grade-level/delete/{id}', [AdminDashboardController::class, 'deleteGradeLevel'])->name('admin.grade-level.delete')->middleware('role:owner');

    // Grades (the real curriculum container - "Grade 8") - Classes stay at /grade above
    Route::get('/grades', [\App\Http\Controllers\Admin\GradeController::class, 'index'])->name('grades.index');
    Route::post('/grades', [\App\Http\Controllers\Admin\GradeController::class, 'store'])->name('grades.store');
    // the new school year: every grade a year up (App\Services\GradePromotion)
    Route::post('/grades/promote', [\App\Http\Controllers\Admin\GradeController::class, 'promote'])->name('grades.promote');
    Route::put('/grades/{id}', [\App\Http\Controllers\Admin\GradeController::class, 'update'])->name('grades.update');
    Route::delete('/grades/{id}', [\App\Http\Controllers\Admin\GradeController::class, 'destroy'])->name('grades.delete');

    // General Information page for one Grade (Admin Structure Proposal doc §3)
    Route::get('/grades/{id}/general-information', [\App\Http\Controllers\Admin\GradeGeneralInformationController::class, 'show'])->name('grades.general-information');
    Route::put('/grades/{id}/language', [\App\Http\Controllers\Admin\GradeGeneralInformationController::class, 'updateLanguage'])->name('grades.language');
    Route::put('/grades/{id}/start-month', [\App\Http\Controllers\Admin\GradeGeneralInformationController::class, 'updateStartMonth'])->name('grades.start-month');
    Route::put('/grades/{id}/school-start-month', [\App\Http\Controllers\Admin\GradeGeneralInformationController::class, 'updateSchoolStartMonth'])->name('grades.school-start-month');

    //For Student (school-wide admin list — a Tutor's own class is /my-students instead)
    Route::get('/student', [AdminStudentController::class, 'index'])->name('admin.student.index');
    Route::get('/student/details/{id}', [AdminStudentController::class, 'details'])->name('admin.student.details');
    Route::post('/student/update-details/{id}', [AdminStudentController::class, 'update_details'])->name('admin.student.update-details');
    // a family can ask for both: App\Services\PersonalData (2026-12-26)
    Route::get('/student/{id}/data', [AdminStudentController::class, 'data'])->name('admin.student.data');
    Route::delete('/student/{id}', [AdminStudentController::class, 'destroy'])->name('admin.student.destroy');
    Route::post('/student/{id}/reset-password', [AdminStudentController::class, 'reset_password'])->name('admin.student.reset-password');

    //Class List
    Route::get('/class-list', [AdminDashboardController::class, 'class_list'])->name('admin.class-list');
    //City Bank Account (all-classes dashboard — a Tutor only ever sees their own class elsewhere)
    Route::get('/accounts', [AdminDashboardController::class, 'city_bank_account'])->name('accounts');

    // the school's months and each Grade's (Daniel, 2026-11-15)
    Route::get('/login-question/school-month-settings', [\App\Http\Controllers\Admin\SchoolMonthSettingsController::class, 'index'])->name('school-month-settings');
    Route::put('/login-question/school-month-settings', [\App\Http\Controllers\Admin\SchoolMonthSettingsController::class, 'update'])->name('school-month-settings.update');
    // a school's year and its holidays (Daniel, 2026-12-26), in the same page and in Automation
    Route::put('/school-calendar/{school}', [\App\Http\Controllers\Admin\SchoolCalendarController::class, 'update'])->name('school-calendar.update');
    Route::post('/school-calendar/{school}/holidays', [\App\Http\Controllers\Admin\SchoolCalendarController::class, 'store'])->name('school-calendar.holidays.store');
    Route::put('/school-calendar/holidays/{holiday}', [\App\Http\Controllers\Admin\SchoolCalendarController::class, 'change'])->name('school-calendar.holidays.change');
    Route::delete('/school-calendar/holidays/{holiday}', [\App\Http\Controllers\Admin\SchoolCalendarController::class, 'destroy'])->name('school-calendar.holidays.destroy');
});

// ================================================================
// The Owner and the Super Admins — the activities each class gets. The
// School Admin had these too, but doesn't decide them (Daniel,
// 2026-12-22: "solo lo que él puede cambiar"). What every school shares
// (questions, posters, shops, charities) is only the Owner's.
// ================================================================
Route::middleware('role:super_admin')->group(function () {
    //Education — curriculum/content configuration
    // The activity screens of the menu by level (App\Support\AdminLevel, 2026-11-02):
    // each works on the level its menu link carries.
    Route::middleware('admin.level')->group(function () {
    // Engagement activities an admin assigns to a class (Daniel, 2026-10-23)
    Route::get('/engagement/substitute-goods', [\App\Http\Controllers\Admin\EngagementActivityController::class, 'substituteGoods'])->name('engagement.substitute-goods');
    Route::post('/engagement/substitute-goods', [\App\Http\Controllers\Admin\EngagementActivityController::class, 'storeSubstituteGoods'])->name('engagement.substitute-goods.store');
    Route::delete('/engagement/substitute-goods/{id}', [\App\Http\Controllers\Admin\EngagementActivityController::class, 'deleteSubstituteGoods'])->name('engagement.substitute-goods.delete');
    // Easy activities, e.g. "Transfer money to a friend" (Daniel, 2026-10-29),
    // the language activities of hybrid classes and the Money Factory's - one screen per section; the missions are the same
    // in every school, so only the Owner makes or changes one (Daniel, 2026-12-30)
    Route::get('/engagement/easy-activities', [\App\Http\Controllers\Admin\EasyActivityController::class, 'index'])->name('engagement.easy-activities');
    Route::get('/hybrid/activities', [\App\Http\Controllers\Admin\EasyActivityController::class, 'language'])->name('hybrid.activities');
    Route::get('/money-factory', [\App\Http\Controllers\Admin\EasyActivityController::class, 'moneyFactory'])->name('money-factory');
    Route::post('/engagement/easy-activities', [\App\Http\Controllers\Admin\EasyActivityController::class, 'store'])->name('engagement.easy-activities.store')->middleware('role:owner');
    Route::put('/engagement/easy-activities/{id}', [\App\Http\Controllers\Admin\EasyActivityController::class, 'update'])->name('engagement.easy-activities.update')->middleware('role:owner');
    Route::delete('/engagement/easy-activities/{id}', [\App\Http\Controllers\Admin\EasyActivityController::class, 'destroy'])->name('engagement.easy-activities.delete')->middleware('role:owner');
    Route::post('/engagement/easy-activities/{id}/assign', [\App\Http\Controllers\Admin\EasyActivityController::class, 'assign'])->name('engagement.easy-activities.assign');
    Route::delete('/engagement/easy-activities/assignment/{id}', [\App\Http\Controllers\Admin\EasyActivityController::class, 'unassign'])->name('engagement.easy-activities.unassign');
    Route::get('/education/monthly-budget-activity', [MbaPositionController::class, 'monthly_budget_activity'])->name('admin.education.monthly-budget-activity');
    Route::post('/education/mba-position', [MbaPositionController::class, 'mba_position'])->name('admin.education.mba-position');
    Route::get('/education/mba-position/delete/{id}', [MbaPositionController::class, 'mba_position_delete'])
        ->name('admin.education.mba-position.delete');

    Route::get('/education/emergency-fund-account', [EmergencyFundPositionController::class, 'emergencyFundAccount'])->name('admin.education.emergency-fund-account');
    Route::post('/education/emergency-fund-position', [EmergencyFundPositionController::class, 'emergencyFundPosition'])->name('admin.education.emergency-fund-position');
    // the monthly donation to a charity (Daniel, 2026-11-08)
    Route::get('/education/donation', [\App\Http\Controllers\Admin\DonationPositionController::class, 'index'])->name('education.donation');
    Route::post('/education/donation', [\App\Http\Controllers\Admin\DonationPositionController::class, 'store'])->name('education.donation-position');
    // each Intermediate class's scenario (A/B) and start month (Daniel, 2026-11-08)
    Route::get('/intermediate/setup', [\App\Http\Controllers\Admin\IntermediateSetupController::class, 'index'])->name('intermediate.setup');
    Route::post('/intermediate/setup/{class}', [\App\Http\Controllers\Admin\IntermediateSetupController::class, 'update'])->name('intermediate.setup.update');
    // the unexpected expenses of a saver level: on or off, the months of each scenario (App\Services\EmergencyService)
    Route::get('/emergencies', [\App\Http\Controllers\Admin\EmergencyAdminController::class, 'index'])->name('emergencies.index');
    Route::post('/emergencies', [\App\Http\Controllers\Admin\EmergencyAdminController::class, 'update'])->name('emergencies.update')->middleware('role:owner');
    // what a level has switched on: loans, credit card, deposit, choosing the health plan, youth tax (App\Support\LevelFeatures)
    Route::get('/level-features', [\App\Http\Controllers\Admin\LevelFeaturesController::class, 'index'])->name('level-features.index');
    Route::post('/level-features', [\App\Http\Controllers\Admin\LevelFeaturesController::class, 'update'])->name('level-features.update')->middleware('role:owner');

    // Unified Spending Activity screen (Daniel, 2026-10-21) - see below.
    Route::get('/education/spending-activity', [\App\Http\Controllers\Admin\SpendingActivityController::class, 'index'])->name('spending-activity.index');
    Route::post('/education/spending-activity-position', [\App\Http\Controllers\Admin\SpendingActivityController::class, 'save'])->name('spending-activity.save');
    Route::get('/education/spending-activity-position/delete/{id}', [\App\Http\Controllers\Admin\SpendingActivityController::class, 'destroy'])->name('spending-activity.delete');

    //For Login Question - per level already (login_questions.grade_level_id)
    Route::get('/login-question', [AdminDashboardController::class, 'login_question'])->name('admin.login-question.login-question')->middleware('role:owner');
    Route::post('/login-question/loginQuestionStore', [AdminDashboardController::class, 'loginQuestionStore'])->name('admin.login-question.loginQuestionStore')->middleware('role:owner');
    Route::delete('/login-question/{id}', [AdminDashboardController::class, 'loginQuestionDestroy'])->name('admin.login-question.loginQuestionDestroy')->middleware('role:owner');
    });

    Route::get('/education/high-budget-activity', [HighBudgetActivityController::class, 'high_budget_activity'])->name('admin.education.high-budget-activity');
    Route::post('/education/hba-position', [HighBudgetActivityController::class, 'hba_position'])->name('admin.education.hba-position');

    // Low Budget/Spending Activity removed entirely (Daniel, 2026-10-21:
    // "you can remove low spending activities from the system") - was
    // already unlinked from nav since the unified screen below replaced
    // it; LowBudgetActivityController and its routes/view/test are gone,
    // not just unlinked.

    // Unified Spending Activity screen (Daniel, 2026-10-21: "I can not see
    // all the spending activities... I can not select any" - one page with
    // an Activity dropdown, instead of two separate admin screens. The two
    // routes above stay untouched/reachable - this is a new entry point,
    // not a replacement of their underlying data writes). Its routes are
    // with the other activity screens of the menu by level, above.

    // what there is in the city and what its shops sell: the same for every school
    Route::middleware('role:owner')->group(function () {
        // The poster room: Zedville's posters (they change every month) and the admin's own pictures
        Route::get('/education/poster', [RoomPosterController::class, 'poster'])->name('admin.education.poster');
        Route::post('/education/storePoster', [RoomPosterController::class, 'storePoster'])->name('admin.education.storePoster');
        Route::put('/education/updatePoster/{id}', [RoomPosterController::class, 'updatePoster'])->name('admin.education.updatePoster');
        Route::delete('/education/deletePoster/{id}', [RoomPosterController::class, 'deletePoster'])->name('admin.education.deletePoster');
        Route::post('/education/poster/switch', [RoomPosterController::class, 'switchPoster'])->name('admin.education.switchPoster');
        //spandBudget
        Route::get('/education/city-mall', [SpendBudgetProductController::class, 'spandBudget'])->name('admin.education.city-mall');
        Route::post('/education/product-store', [SpendBudgetProductController::class, 'productStore'])->name('admin.education.product-store');
        Route::get('/education/products-list', [SpendBudgetProductController::class, 'productList'])->name('admin.education.products-list');
        Route::post('/education/products-update/{id}', [SpendBudgetProductController::class, 'productUpdate'])->name('admin.education.products-update');
        Route::delete('/education/products-delete/{id}', [SpendBudgetProductController::class, 'productDelete'])->name('admin.education.products-delete');
        //For Store
        Route::get('/education/city-mall-store', [CityMallStoreController::class, 'cityMallStore'])->name('admin.education.city-mall-store');
        Route::post('/education/create-city-mall-store', [CityMallStoreController::class, 'CreatecityMallStore'])->name('admin.education.create-city-mall-store');
        Route::get('/education/store-list', [CityMallStoreController::class, 'storeList'])->name('admin.education.store-list');
        Route::post('/education/store-update/{id}', [CityMallStoreController::class, 'storeUpdate'])->name('admin.education.store-update');
        Route::delete('/education/store-delete/{id}', [CityMallStoreController::class, 'storeDelete'])->name('admin.education.store-delete');
        //For Supermarket
        Route::get('/education/supermarket-store-names', [SupermarketProductController::class, 'storeNamesIndex'])->name('admin.education.supermarket-store-names');
        Route::post('/education/supermarket-store-names', [SupermarketProductController::class, 'storeNamesStore'])->name('admin.education.supermarket-store-names.store');
        Route::delete('/education/supermarket-store-names/{id}', [SupermarketProductController::class, 'storeNamesDelete'])->name('admin.education.supermarket-store-names.delete');
        Route::get('/education/supermarket', [SupermarketProductController::class, 'supermarket'])->name('admin.education.supermarket');
        Route::post('/education/supermarket-store', [SupermarketProductController::class, 'supermarketStore'])->name('admin.education.supermarket-store');
        Route::get('/education/supermarket-list', [SupermarketProductController::class, 'supermarketList'])->name('admin.education.supermarket-list');
        Route::post('/education/supermarket-update/{id}', [SupermarketProductController::class, 'supermarketUpdate'])->name('admin.education.supermarket-update');
        Route::delete('/education/supermarket-delete/{id}', [SupermarketProductController::class, 'supermarketDelete'])->name('admin.education.supermarket-delete');
        //For Wants Iteam
        //For NPOs
        Route::get('/npos', [NpoController::class, 'npos'])->name('admin.npos.npos');
        Route::post('/npo/add-npo', [NpoController::class, 'add_npo'])->name('admin.npo.add-npo');
        Route::get('/npo/edit/{id}', [NpoController::class, 'edit_npo']);
        Route::post('/npo/update/{id}', [NpoController::class, 'update_npo']);
        Route::get('/npo/delete/{id}', [NpoController::class, 'delete_npo']);
    });
    //For Login Question (the questions themselves: with the activity screens of the menu by level, above)
});


// ================================================================
// Super Admin + Tutor — day-to-day class moderation: referendums,
// petitions. School Admin is organisational, not moderation, per
// the doc ("Approve petitions" / referendum creation = Tutor only
// besides Super Admin).
// ================================================================
// Real exam results - the score of a real exam is only for the tutor and the
// school (Daniel, 2026-10-22); the controller scopes what each role sees.
Route::middleware('role:super_admin,school_admin,tutor')->group(function () {
    Route::get('/exam-results', [\App\Http\Controllers\Admin\RealExamResultsController::class, 'index'])->name('exam-results.index');
    Route::get('/exam-results/print/{item}', [\App\Http\Controllers\Admin\RealExamResultsController::class, 'print'])->name('exam-results.print');
    // the tutor opens a real exam for a class on the day, with a password, and releases the marks (2026-10-31)
    Route::get('/exam-results/run/{item}', [\App\Http\Controllers\Admin\RealExamResultsController::class, 'classes'])->name('exam-results.classes');
    Route::post('/exam-results/run/{item}/{class}', [\App\Http\Controllers\Admin\RealExamResultsController::class, 'open'])->name('exam-results.open');
    Route::post('/exam-sessions/{session}/close', [\App\Http\Controllers\Admin\RealExamResultsController::class, 'close'])->name('exam-results.close');
    Route::post('/exam-sessions/{session}/release', [\App\Http\Controllers\Admin\RealExamResultsController::class, 'release'])->name('exam-results.release');
    Route::get('/exam-results/{attempt}', [\App\Http\Controllers\Admin\RealExamResultsController::class, 'show'])->name('exam-results.show');
    // the language and level of single students, when not the class's (Daniel, 2026-12-25); the controller scopes who
    Route::put('/student-languages', [\App\Http\Controllers\Tutor\StudentLanguageController::class, 'update'])->name('student-languages');
    // "View as" (impersonation, read-only) - ImpersonateController::may() says who as whom: the Super Admin anyone,
    // the School Admin their own school, a tutor their own students. stop() is NOT here - it's in routes/web.php
    // under plain auth, since the session role while viewing as a student isn't admin-tier and this group would 403 it.
    Route::post('/impersonate/{user}', [\App\Http\Controllers\Admin\ImpersonateController::class, 'start'])->name('impersonate.start');
    // the students who have forgotten the password and wait for one click (Daniel, 2026-12-26; partials/password-help)
    Route::get('/password-help', [\App\Http\Controllers\Admin\PasswordHelpController::class, 'index'])->name('password-help');
    Route::post('/password-help/{help}', [\App\Http\Controllers\Admin\PasswordHelpController::class, 'answer'])->name('password-help.answer');
});

Route::middleware('role:super_admin,tutor')->group(function () {
    // The Holistonomy games, the maths, the PISA practice and the IB economics, given several at a time (App\Support\Learning, Daniel,
    // 2026-12-25): the controller lets a tutor into the economics only, with their own classes
    Route::middleware('admin.level')->controller(\App\Http\Controllers\Admin\LearningActivityController::class)->prefix('learning/{section}')->whereIn('section', array_keys(\App\Http\Controllers\Admin\LearningActivityController::SECTIONS))->name('learning.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::delete('/', 'destroy')->name('destroy');
    });

    // Referendums (viewing is in the open group above): Zedville's - open today, take out, put back - and the
    // tutor's own (Daniel, 2026-12-24)
    Route::controller(\App\Http\Controllers\Admin\ReferendumController::class)->prefix('referendum')->name('referendum.')->group(function () {
        Route::post('/zedville/{class}/{key}/{do}', 'zedville')->where('do', 'open|out|back')->name('zedville');
        Route::post('/activity/{class}', 'activity')->name('activity');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::put('/update/{id}', 'update')->name('update');
        Route::post('/close/{id}', 'close')->name('close');
        Route::delete('/delete/{id}', 'destroy')->name('destroy');
    });

    // Petition — moderation actions (viewing is in the open group above)
    Route::post('/petition/update-feedback/{id}', [CivicChamberController::class, 'petitionFeedback'])->name('petition.feedback');
    Route::post('/petition/approve/{id}', [CivicChamberController::class, 'petitionApprove'])->name('petition.approve');
    Route::post('/petition/reject/{id}', [CivicChamberController::class, 'petitionReject'])->name('petition.reject');
    Route::post('/petition/close/{id}', [CivicChamberController::class, 'petitionClose'])->name('petition.close');
    Route::delete('/petition/delete/{id}', [CivicChamberController::class, 'petitionDestroy'])->name('petition.destroy');
});

});
