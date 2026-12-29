<?php

// The form a school fills in before it starts with Zedville (App\Http\Controllers\SchoolFormController; Daniel,
// 2026-12-25). For the school's staff, not for students, so it says "you" formally in every language.
return [
    'title' => 'Zedville at your school',
    'lead' => 'Tell us how your classes will use Zedville, and we will set it up for you.',
    'lead_change' => 'You can change your answers later with this same link.',
    'steps' => ['school' => 'Your school', 'classes' => 'Your classes', 'send' => 'Send'],
    'next' => 'Next',
    'back' => 'Back',
    'send' => 'Send the answers',
    'choose' => 'Choose',
    'optional' => 'optional',

    'school' => [
        'name' => 'Name of the school',
        'city' => 'City',
        'country' => 'Country',
        'timezone' => 'Time zone',
        'start_month' => 'First month of the school year',
        'end_month' => 'Last month of the school year',
        'holidays' => 'Holidays during the school year',
        'holidays_help' => 'On those days Zedville gives no activities. The long holidays between two school years are not needed.',
        'holiday_name' => 'Name',
        'holiday_first' => 'First day without class',
        'holiday_last' => 'Last day without class',
        'holiday_add' => 'Add holidays',
        'holiday_remove' => 'Remove these holidays',
        // written by the school as it calls them; these are only suggested
        'holiday_names' => ['Christmas holidays', 'Winter break', 'Half-term', 'Easter holidays', 'Spring break', 'Autumn holidays', 'Eid al-Fitr', 'Eid al-Adha', 'Lunar New Year', 'Diwali'],
        'domain' => 'Students\' e-mail: after the @',
        'domain_example' => 'For example, myschool.org',
        'no_domain' => 'Our students have no school e-mail address',
        'contact_name' => 'Contact person',
        'contact_email' => 'Contact e-mail',
    ],

    'class' => 'Class :n',
    'classes' => [
        'name' => 'Name of the class',
        'name_example' => 'For example, 9A',
        'level' => 'Level in Zedville',
        'students' => 'Number of students',
        'first' => 'Starts in',
        'minutes' => 'Time for Zedville each month',
        'minutes_more' => 'How many minutes a month?',
        'years' => 'How many years as a Rookie?',
        'language' => 'Language of Zedville',
        'language_level' => 'Level of the texts',
        'switch' => 'Can students change the language?',
        'tutor_name' => 'Teacher in charge',
        'tutor_email' => 'Teacher\'s e-mail',
        'add' => 'Add another class',
        'add_help' => 'It copies the answers of the last one: change only what is different.',
        'remove' => 'Remove',
    ],
    'options' => [
        'level' => ':name (ages :from to :to)',
        'advise' => 'We are not sure: please advise us',
        'minutes' => [
            30 => '30 minutes: one session',
            45 => '45 minutes: two sessions',
            60 => '60 minutes: three sessions',
            'more' => 'More than 60 minutes',
        ],
        'minutes_n' => ':n minutes',
        'years' => [
            'one' => 'One school year',
            'two' => 'Two years: this is the first',
            'second' => 'Two years: this is the second',
        ],
        'years_help' => 'With one year, the class also prepares for PISA. With two, it does so in the second.',
        'language_level' => [
            'standard' => 'Native level',
            'beginner' => 'Basic (A2/B1)',
            'hybrid' => 'Mixed with English',
        ],
        'language_level_help' => [
            'standard' => 'The normal texts.',
            'beginner' => 'Simple words and short sentences.',
            'hybrid' => 'For those who know little of the language.',
        ],
        'switch' => [
            'yes' => 'Yes',
            'no' => 'No, only this language',
        ],
    ],

    // before choosing the time, and what the page says about the answers (App\Models\SchoolForm::shortOfTime)
    'tips' => [
        'time' => ['title' => 'The time', 'text' => '30 minutes a month is the minimum. The first month needs about 15 more: the students open their accounts.'],
        'day' => ['title' => 'The day', 'text' => 'After the 7th of the month: the salary arrives on the 6th and the bills are paid on the 7th.'],
        'pisa' => ['title' => 'Only one Rookie year?', 'text' => 'Choose at least 45 minutes a month. Zedville prepares for PISA, but it cannot promise a result.'],
    ],
    'advice' => [
        'short' => 'With only one Rookie year, we recommend at least 45 minutes a month: with 30 there is no time for everything that PISA asks.',
        'change' => 'Change it to 45 minutes',
        'good' => 'Good: in this time the class can prepare for PISA, with the maths it needs.',
        'two' => 'Good: with two years, 30 minutes a month are enough. The second year prepares for PISA.',
    ],

    // who sees how the students feel (App\Models\SchoolDomain::MOOD)
    'mood' => 'May Zedville ask the students how they feel?',
    'moods' => [
        'class' => 'Yes: each student sees their own answers, and the class only percentages',
        'tutor' => 'Yes, and their teachers see each answer',
        'off' => 'No',
    ],
    'moods_help' => [
        'class' => 'Answering is always optional.',
        'tutor' => 'Answering is always optional. The school needs the families’ written consent: we give you the sheet ready to print. This is what we recommend.',
        'off' => 'The question isn’t shown.',
    ],

    // the investments, from the Intermediate (App\Services\Investments)
    'investments' => 'Let students practise investing, from the Intermediate level',
    'investments_help' => 'With invented companies and Zedville’s money. You can switch it off whenever you like.',
    'yes' => 'Yes',
    'no' => 'No',

    'notes' => 'Is there anything else we should know?',
    'notes_help' => 'For example: two students who need another language.',
    'privacy' => 'Please do not write any student\'s name. We only use these answers to set up Zedville at your school.',

    'thanks' => 'Thank you! We have your answers.',
    'thanks_text' => 'We will set up Zedville and write to you. Until then, you can change your answers here.',
    'change' => 'Change the answers',
    'ready' => 'Zedville is ready at your school',
    'closed' => 'This form is closed',
    'write_us' => 'To change something, write to us:',
    'your_answers' => 'Your answers',

    // once the answers are sent (App\Models\SchoolContract)
    'contract' => [
        'note' => 'After sending them, you will see the contract about the students’ data. Whoever may sign for the school signs it, normally the management.',
        'title' => 'One step left: signing the contract',
        'text' => 'European law asks for a contract about the students’ data before they begin. Whoever may sign for the school does it here, normally the management.',
        'sign' => 'Read and sign',
        'send' => 'Does somebody else sign? Send them this message:',
        'copy' => 'Copy the message',
        'copied' => 'Copied',
        'signed' => 'The contract is signed',
        'signed_text' => 'With it is the letter for the families, ready to print.',
        'open' => 'Contract and letter',
    ],

    'errors' => [
        'intro' => 'Please look at these answers again:',
        'missing' => ':attribute: the answer is missing.',
        'email' => ':attribute: this e-mail address is not right.',
        'domain' => 'Write only your school\'s domain, the part after the @. For example, myschool.org.',
        'everyones' => 'Anyone can have an address at :domain, so it does not show that a student is from your school. If your students have no school address, tick the box.',
        'distinct' => 'Two classes have the same name.',
        'check' => ':attribute: please check this answer.',
    ],

    // what to send to the school with the link (Admin > Users > School forms)
    'message' => "Hello,\n\nTo set up Zedville at your school, please fill in this form:\n:link\n\nYou can change your answers later with the same link.\n\nBest regards,",
];
