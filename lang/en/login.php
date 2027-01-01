<?php

// The log-in page (resources/views/auth/login.blade.php), which is also the
// home page - Daniel chose design 3c on 2026-10-25: the skyline under a
// bright sky, "Hello Citizen, Welcome to Zedville!" (2026-10-26), and
// "What is Zedville?" for schools below.
return [
    'title' => 'Log in · Zedville',
    'what_is' => 'What is Zedville?',
    'language' => 'Language',
    'hello' => 'Hello Citizen,',
    'welcome' => 'Welcome to Zedville!',
    'intro' => 'The sun is shining and your city is busy. Log in and make your next choice.',
    'skyline' => 'The Zedville skyline: the Courthouse, City Hall and the Library',

    'email' => 'Email',
    'email_placeholder' => 'you@school.org',
    'password' => 'Password',
    'password_placeholder' => 'Your password',
    'show_password' => 'Show password',
    'hide_password' => 'Hide password',
    'remember' => 'Remember me',
    'forgot' => 'Forgot password?',
    'submit' => 'Log in',
    'new' => 'New to Zedville?',
    'create_account' => 'Create an account',
    'registered' => 'Your account is ready! Log in with your email and your password.',

    // a new account, made by the student (2026-12-26)
    'register' => [
        'title' => 'Create your account',
        'name' => 'Name',
        'name_hint' => 'Without your family name: your tutor knows you by your email.',
        'nickname' => 'Nickname',
        'nickname_hint' => 'What the others see: one word, never your family name.',
        'email' => 'School email',
        'code' => 'Class code',
        'code_hint' => 'Six digits. Your tutor has it.',
        'given' => 'My school has already given me a password',
        'given_label' => 'The password from your school',
        'submit' => 'Create my account',
        'have' => 'Already have an account?',
        'bad_name' => 'Write your name, without your family name.',
        'bad_nickname' => 'One word, with 2 to 15 characters.',
        'taken' => 'This email already has an account. Log in with it.',
        'not_school' => 'Use your school email: no school in Zedville has this one.',
        'bad_code' => 'This code isn’t right. Look at it again or ask your tutor.',
        'other_class' => 'Your school has put you in another class. Ask your tutor for its code.',
        'need_given' => 'Your school has already made your account: write the password it gave you.',
        'wrong_given' => 'That isn’t the password from your school.',
    ],

    // a forgotten password: the student gets back in without the school (Daniel, 2026-12-26)
    'reset' => [
        'title' => 'Forgot your password?',
        'intro' => 'Write your school email and choose a new one.',
        'next' => 'Next',
        'back' => 'Back to log in',
        'bad_email' => 'Write your whole email, like you@school.org.',
        'no_account' => 'No account has this email. Is it spelled right?',
        'too_many' => 'Too many tries. Wait 10 minutes.',
        'sent_title' => 'Check your email',
        'sent' => 'We sent a link to :email. It works for 60 minutes.',
        'spam' => 'Not there? Look in your spam folder too.',
        'ask_tutor' => 'It isn\'t arriving: tell my tutor',
        'staff' => 'It isn\'t arriving? Write to us:',
        'staff_none' => 'Your School Admin can give you a new one.',
        'owner' => 'Whoever runs Zedville gives the Super Admins their passwords. Ask for a new one.',
        'wait_title' => 'Show this number to your tutor',
        'wait' => 'Your tutor sees it in Zedville and lets you in with one click. Then this screen goes on by itself.',
        'waiting' => 'Waiting for your tutor',
        'refused_title' => 'Your tutor said no',
        'refused' => 'Talk to your tutor and ask again.',
        'over_title' => 'This number no longer works',
        'over' => 'They last one hour. Ask for a new one.',
        'again' => 'Get a new number',
        'choose_title' => 'Choose a new password',
        'new_password' => 'New password',
        'rule' => 'At least 8 characters. Tip: join three words that have nothing to do with each other.',
        'short' => 'Your password needs at least 8 characters.',
        'save' => 'Save',
        'saved' => 'Done! Log in with your new password.',
        'link_over' => 'That link no longer works. Ask for a new one.',
        'mail_subject' => 'Choose a new password',
        'mail_hello' => 'Hello, :name!',
        'mail_text' => 'You asked for a new password for Zedville. Choose it here:',
        'mail_button' => 'Choose my password',
        'mail_end' => 'This works for 60 minutes. If you didn\'t ask for it, do nothing: your password stays the same.',
    ],

    // the levels, right after the picture (auth/partials/login-levels, 2026-11-15)
    'levels' => [
        'link' => 'The levels',
        'kicker' => 'The levels',
        'title' => 'Five levels: one a year, from grade 7 to grade 12',
        'lead' => 'Students can start in grade 7 with Junior, but we recommend starting in grade 9 with Rookie and moving up one level each school year. Every level changes what students do with their salary, and ends with a final exam on what it taught.',
        'step' => 'Level :n',
        'turn' => '1 school month = :months months in Zedville',
        'items' => [
            'junior' => [
                'name' => 'Junior',
                'grades' => 'Grades 7 and 8 (ages 12 to 14)',
                'goal' => 'Learns to use their money',
                'points' => [
                    'Their first salary, with its payslip, and an account at the city bank.',
                    'A first look at the 50/30/20 rule: needs, wants and savings.',
                    'Spending on wants within a budget, sending money to a classmate, checking the statement for wrong charges and giving to a charity every month.',
                    'Short activities that show how money works.',
                ],
            ],
            'rookie' => [
                'name' => 'Rookie',
                'grades' => 'Grade 9 (ages 14 to 15)',
                'goal' => 'Splits their salary with the 50/30/20 rule',
                'points' => [
                    'A budget: needs, wants and savings.',
                    'An emergency fund, with 20% of every salary.',
                    'Bills, supermarket shopping with its receipt, and the bank statement.',
                    'Simple interest, and comparing prices per kilo to buy better.',
                ],
            ],
            'intermediate' => [
                'name' => 'Intermediate',
                'grades' => 'Grade 10 (ages 15 to 16)',
                'goal' => 'Covers the essentials and saves all they can',
                'points' => [
                    'Goodbye to the 50/30/20 rule: each student decides how much to save.',
                    'Insurance arrives: health cover with an excess and a co-payment.',
                    'Prices go up but the salary doesn\'t: inflation in their own shopping.',
                    'Unexpected expenses, frauds, a second bank, compound interest and their first tax, withheld on their payslip.',
                ],
            ],
            'advance' => [
                'name' => 'Advance',
                'grades' => 'Grade 11 (ages 16 to 17)',
                'goal' => 'Makes their savings grow',
                'points' => [
                    'They take out loans, use a credit card and choose their health insurance.',
                    'Fixed-term deposits, real interest and what their money is worth with inflation.',
                    'Supply and demand, exchange rates and the role of the central bank.',
                ],
            ],
            'economist' => [
                'name' => 'Advance Economist',
                'grades' => 'Grade 12 (ages 17 to 18)',
                'goal' => 'Understands the city\'s economy',
                'points' => [
                    'In one school year, :years years go by in the city.',
                    'Inflation, the central bank, exchange rates, and supply and demand, in depth.',
                    'For students of Economics: it complements the subject; it does not replace it.',
                ],
            ],
        ],
        // [icon, title, text]
        'ideas' => [
            ['🍲', 'Slow-cooked, like a stew', 'Managing money isn\'t learned in one lesson. Every month students get their salary, pay their bills and make decisions; as they watch their account change month after month, the learning cooks slowly and stays.'],
            ['🚀', 'The required, and much more', 'Each month there are only a few required activities, sized to the time the school chooses, from half an hour a month. Students who want to learn more have plenty of others: the libraries of every level, the Money Factory and the Academy\'s practice.'],
            ['🎯', 'PISA, a bonus', 'The goal is financial literacy, not an exam. Even so, by the end of Rookie students are ready for PISA questions up to level 3 of 5, above level 2, which the OECD considers the baseline.'],
            ['📈', 'And economics in the higher levels', 'Advance and Advance Economist cover topics from the Economics subject, such as inflation, the central bank or supply and demand. They complement it; they don\'t replace it.'],
        ],
    ],

    'about' => [
        'title' => 'A virtual city where students learn to manage real-life money.',
        'lead' => 'Zedville is a <b>financial literacy platform for schools</b>. Its central idea: instead of subsidising school and making it free, Zedville\'s City Hall gives every student the money their education costs, and the student manages it. Each month they earn a <b>salary in zeds</b>, open a bank account and use it to pay their school fees, rent and bills; they also shop, save, invest and take part in city life. <b>No real money is ever used</b>: mistakes cost nothing, and the lessons last a lifetime.',
        'students' => [
            'label' => 'For students',
            'title' => 'Learn by living it',
            'items' => [
                'Plan a monthly budget with your own salary.',
                'Tell needs from wants and shop with your head.',
                'Save for emergencies and for your goals.',
                'Understand bank statements, interest and investing.',
                'Vote, make proposals and donate to your community.',
            ],
        ],
        'teachers' => [
            'label' => 'For teachers',
            'title' => 'Guide every step',
            'items' => [
                'Assign activities and follow each student\'s progress.',
                'A curriculum by level, from Junior to Advance Economist.',
                'Financial literacy practice in the style of PISA.',
                'Autopilot keeps the city running over school holidays.',
            ],
        ],
        'schools' => [
            'label' => 'For schools',
            'title' => 'Built for the classroom',
            'items' => [
                'A ready-made way to bring financial education into the timetable.',
                'Available in English, Spanish, French and German.',
                'Safe and private: citizen IDs, nicknames and no real money.',
                'End-of-year exams as evidence of learning.',
            ],
        ],
        'steps' => [
            ['Sign up', 'Register with your school and get your Citizen ID.'],
            ['Become a citizen', 'Open your bank account and set up your salary payment.'],
            ['Live your month', 'Pay your bills, shop, save and make decisions.'],
            ['Grow real skills', 'Every choice teaches you how adult life works.'],
        ],
        'band' => 'When you turn 18, you\'ll already know how to handle money, pay bills and make smart financial decisions.',
        'bring' => 'Bring Zedville to your school',
        'login' => 'Log in ↑',
        'footer' => 'Financial skills for your future',
        // who made the first version of the website
        'credit' => 'First version built by Nexovah',
        'register' => 'Register',
        'contact' => 'Contact',
        'home' => 'Home',
    ],

    // the contact page (resources/views/cms/contact.blade.php)
    'contact_page' => [
        'title' => 'Write to us',
        'text' => 'Would you like to bring Zedville to your school, or do you have a question? Write to us and we will reply by email.',
        'button' => 'Write an email',
        'soon' => 'We will publish our address here very soon.',
        'student' => 'Are you a student? Ask your tutor first.',
    ],

    // back on the log-in page after sending an expired form (App\Exceptions\Handler::pageExpired)
    'page_expired' => 'The page had expired: the session closes after a while without activity. Please log in again.',
];
