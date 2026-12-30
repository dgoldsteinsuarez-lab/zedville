<?php

// The legal pages (App\Http\Controllers\LegalController; Daniel, 2026-12-26: "céntrate en hacerlo bien"): the legal
// notice, the privacy policy, the terms of use, the contract with schools and what goes with it. For adults, but for
// the box on top of the privacy policy. Everything they say has to be true in the code: App\Support\Legal::facts()
// fills in the periods from it, and a change of what Zedville keeps or does is also a change here, in the four languages.
//
// A page is a list of sections: [heading, block, block...]. A block is a paragraph, a list (of texts) or a table (of
// rows, the first one with the headings). **bold** and [text](address); #privacy, #contract... are the other pages.
return [
    'link' => 'Legal & privacy',
    'nav' => [
        'label' => 'Legal pages',
        'notice' => 'Legal notice',
        'privacy' => 'Privacy',
        'terms' => 'Terms of use',
        'contract' => 'Contract for schools',
        'families' => 'For families',
        'sheet' => 'Data protection sheet',
    ],
    'print' => 'Print / PDF',
    'version' => 'Version of :date',
    'contents' => 'On this page',
    'language' => 'Language',

    // where a detail is still missing
    'blank' => [
        'owner' => '[name being completed]',
        'address' => '[address being completed]',
        'country' => 'the country of whoever runs Zedville',
        'school' => '[name of the school]',
        'school_address' => '[address]',
        'signer' => '[filled in when signing]',
        'dpo' => '[e-mail or phone, if there is one]',
    ],
    'mailbox' => ['google' => 'Google (Gmail)', 'hostinger' => 'Hostinger'],
    // where whoever runs Zedville can live: the European Economic Area, Switzerland and the United Kingdom
    'countries' => [
        'AT' => 'Austria', 'BE' => 'Belgium', 'BG' => 'Bulgaria', 'HR' => 'Croatia', 'CY' => 'Cyprus', 'CZ' => 'Czechia',
        'DK' => 'Denmark', 'EE' => 'Estonia', 'FI' => 'Finland', 'FR' => 'France', 'DE' => 'Germany', 'GR' => 'Greece',
        'HU' => 'Hungary', 'IS' => 'Iceland', 'IE' => 'Ireland', 'IT' => 'Italy', 'LV' => 'Latvia', 'LI' => 'Liechtenstein',
        'LT' => 'Lithuania', 'LU' => 'Luxembourg', 'MT' => 'Malta', 'NL' => 'the Netherlands', 'NO' => 'Norway', 'PL' => 'Poland',
        'PT' => 'Portugal', 'RO' => 'Romania', 'SK' => 'Slovakia', 'SI' => 'Slovenia', 'ES' => 'Spain', 'SE' => 'Sweden',
        'CH' => 'Switzerland', 'GB' => 'the United Kingdom',
    ],

    // ── Legal notice ──────────────────────────────────────────────
    'notice' => [
        'title' => 'Legal notice',
        'lead' => 'Who is behind Zedville, and how to reach us.',
        'owner' => ['title' => 'Who runs Zedville', 'name' => 'Name', 'address' => 'Address', 'country' => 'Country', 'email' => 'E-mail', 'tax_id' => 'Tax number', 'registry' => 'Registration'],
        'pending' => 'Zedville is being tested: no school uses it with real students yet, and nothing is sold. Before that changes, you will read here who runs it. You can write to us:',
        'sections' => [
            'what' => ['What Zedville is', 'Zedville is a simulated city where school students learn about money. Its money, the zed (Ƶ), its bank and its shops are part of a game: nothing in it is bought, sold or exchanged for real money.',
                'It teaches, but it does not give financial advice.'],
            'contents' => ['Contents', 'The texts, the pictures and the program belong to whoever runs Zedville or to their authors. Schools that use Zedville may use them in their classes. For anything else, please ask us first.'],
            'links' => ['Links to other websites', 'Some pages link to articles and videos of others. We choose them with care, but each website answers for what it shows. If something is wrong, write to us and we will remove the link.'],
        ],
    ],

    // ── Privacy policy ────────────────────────────────────────────
    'privacy' => [
        'title' => 'Privacy policy',
        'lead' => 'What Zedville knows about each person, what for and for how long.',
        'short' => [
            'title' => 'In short, for students',
            'items' => [
                'Your school decides that you use Zedville. We look after your data for your school, and for nothing else.',
                'We keep your first name, your nickname, your school e-mail, your class and what you do in the city.',
                'We never ask for your family name, date of birth, phone, address, photos or where you are.',
                'Your classmates see your nickname, but not your e-mail or your answers. Your tutors see what you do in Zedville, to help you.',
                'There is no advertising, and nobody can buy your data.',
                'In Settings > Profile you can see everything we keep about you. If something worries you, tell your tutor.',
            ],
        ],
        // instead of the second line of "who", while nobody has written who runs Zedville (App\Models\LegalDetail)
        'testing' => '**For the data of anyone who visits this website, writes to us or fills in the form for schools, Zedville.** It is being tested, without real students: who runs it will be in the [legal notice](#notice) before the first school comes in. The e-mail is :email.',
        'sections' => [
            'who' => ['Who is responsible',
                '**For the data of students and staff, their school.** The school decides that they use Zedville and what for. Zedville only does what the school asks, under a [written contract](#contract) (article 28 of the General Data Protection Regulation of the European Union, GDPR).',
                '**For the data of anyone who visits this website, writes to us or fills in the form for schools, whoever runs Zedville:** :owner. The address is in the [legal notice](#notice), and the e-mail is :email.',
                'The same rules protect every student, also outside the European Union.'],
            'data' => ['What we keep, what for and for how long',
                'About students and staff, for their school:',
                [
                    ['What', 'What for', 'How long'],
                    ['First name, nickname, school e-mail, class, language, and a password that nobody can read', 'To log in, and to show each person their city in their language', 'Until the school deletes the account or, for students, :student_months months without a log-in'],
                    ['Answers, results, points and badges', 'For students and their tutors to see the progress', 'As long as the account'],
                    ['What a student does with the city’s money, which is not real (accounts, purchases, donations, loans, investments), and a survey about food, getting around and free time, whose answers they may make up', 'The simulation', 'As long as the account'],
                    ['Petitions, signatures and votes', 'The life of the city. A tutor reads each petition before the class sees it, and votes are secret', 'As long as the account'],
                    ['How the student feels today, if the school allows the question and the student wants to answer', 'For the student to look back on their month', 'This month and the :mood_months before it'],
                    ['The date of each log-in, with the internet address (IP) and the browser of the device', 'Security: Zedville tells people about a log-in from a new device', 'The address and the browser, :login_days days; the date, :student_months months'],
                    ['Requests for a new password', 'To let the right person in', ':help_days days'],
                    ['Errors of the program, which can name an account', 'To repair them', ':login_days days'],
                ],
                'About visitors, people who write to us and schools, for ourselves:',
                [
                    ['What', 'What for, and why the law allows it', 'How long'],
                    ['Each visit to the website: internet address, page, browser and time, noted by our hosting company', 'To protect the website: our legitimate interest (article 6.1.f GDPR)', 'Up to 7 days'],
                    ['E-mails sent to us', 'To answer them: our legitimate interest, or the steps before a contract (articles 6.1.f and 6.1.b)', 'Until the matter is closed, and up to 12 months more'],
                    ['The form for schools: the school, its classes, the contact person and the teachers in charge', 'To set up Zedville at the school: the steps before the contract (article 6.1.b)', 'As long as the school uses Zedville, or 12 months if it never starts'],
                    ['The contract with the school, and who signed it', 'To prove it, as the law asks (article 6.1.c)', ':trace_years years after it ends'],
                ],
                'Our hosting company keeps copies of the server for up to 7 weeks. After that, what was deleted has disappeared from them too.'],
            'why' => ['Why a school may use Zedville',
                'For most schools it is part of their teaching: a task in the public interest (article 6.1.e GDPR) or part of their contract with the families (article 6.1.b). Each school chooses the reason and tells its families, with [a letter that is ready to hand out](#families).',
                'Zedville asks for no sensitive data. Only one question could come close: “How are you feeling today?”. The student can always skip it, and the school can switch it off. Nobody else sees the answer of a student, unless the families have agreed in writing that the tutors do. The class only sees percentages, once :mood_min students have answered.'],
            'not' => ['What we do not do', [
                'We show no advertising and make no profiles to sell anything.',
                'We do not sell, lend or give data to other companies for their own purposes.',
                'We do not let other companies follow you: the letters, the pictures and the programs of the pages come from our own server.',
                'We take no automatic decisions that matter in someone’s life. Zedville marks the quizzes; the teachers decide everything else.',
                'We use no artificial intelligence on the data of students.',
            ]],
            'see' => ['Who can see the data', [
                '**Each student:** everything about them, in Settings > Profile.',
                '**Their classmates:** the nickname and the number of their citizen, to shop together or to send each other the city’s money. Never their results.',
                '**Their tutors and the school’s administrator:** everything their own students do in Zedville, with their results, but never what they vote.',
                '**Whoever runs Zedville:** only to help a school or to repair something. The same goes for anyone who looks after some of the schools with them: they only see those schools, and they have promised to keep the data secret.',
                '**Hostinger International Ltd. (Cyprus):** the company that hosts Zedville.',
                '**:mailbox:** the company of our mailbox, for the e-mails that we send and receive.',
            ], 'Looking at the city as a student leaves a note, and nothing can be changed that way. Nobody else sees the data, unless a law or a judge obliges us.'],
            'where' => ['Where the data is', 'On a server in Germany; the pages reach each visitor through Hostinger’s own network. Some suppliers of these companies are outside the European Economic Area; they work with the guarantees that European law asks for, such as the standard contractual clauses of the European Commission (articles 44 to 49 GDPR).'],
            'videos' => ['Videos and links', 'The videos of the Wellbeing Room are on YouTube, which belongs to Google. Nothing is loaded from there until someone presses play. Then Google gets the internet address of the device, as in any visit to YouTube, and [its own policy](https://policies.google.com/privacy) applies. We use its privacy-enhanced mode.',
                'The articles are on other websites: whoever opens one leaves Zedville.'],
            'cookies' => ['Cookies', 'Zedville only uses the cookies it cannot work without. That is why it does not ask for permission.',
                [
                    ['Name', 'What for', 'How long'],
                    [':session_cookie', 'To stay logged in from one page to the next', ':session_hours hours'],
                    ['XSRF-TOKEN', 'So that nobody can send a form in someone else’s name', ':session_hours hours'],
                    ['remember_web_…', 'Only for those who tick “Remember me”: to log in by itself', 'Up to :remember_days days'],
                ],
                'The browser also remembers a few settings, such as whether the menu is open. They never leave the device.'],
            'security' => ['How we protect the data', [
                'Every connection is encrypted, and passwords are kept in a way that nobody can read.',
                'Each school only sees its own students, and each tutor only their own classes.',
                'After five wrong passwords, the log-in makes you wait. A new password logs out every other device.',
                'What is no longer needed is deleted by itself every night.',
                'If something goes wrong with the data, we tell the school without delay. The school has 72 hours to tell its authority.',
            ]],
            'rights' => ['Your rights', 'Everyone can ask to see their data, to have it corrected or deleted, to limit its use, to take it with them, and can object to its use (articles 15 to 22 GDPR).',
                [
                    '**Students** can see and download everything, and correct their name and nickname, in Settings > Profile.',
                    '**Families and students** ask the school, which answers within one month. It can show, print or delete everything by itself, and we help it.',
                    '**Everyone else** can write to :email. We answer within one month, free of charge.',
                ],
                'You can also complain to the data protection authority of your country ([those of the European Union](https://www.edpb.europa.eu/about-edpb/about-edpb/members_en)).'],
            'changes' => ['Changes', 'This is the version of :date. We tell the schools about any important change 30 days before.'],
        ],
    ],

    // ── Terms of use ──────────────────────────────────────────────
    'terms' => [
        'title' => 'Terms of use',
        'lead' => 'The rules for everyone who uses Zedville.',
        'sections' => [
            'what' => ['What Zedville is', 'A simulated city where school students learn about money. The zeds (Ƶ), the salaries, the bank and the shops are part of a game. They have no value outside it: nobody can buy zeds or exchange them for real money.',
                'Zedville teaches, but it does not give advice. Its prices are approximate. Before you decide anything about real money, ask somebody who knows your case.'],
            'who' => ['Who can use it', 'Schools that have signed the [contract](#contract), their staff and their students. Students get in with the link of their class. Zedville opens no accounts for people without a school.'],
            'account' => ['Your account', [
                'It is only yours: do not lend it or tell anyone the password.',
                'Write your first name without your family name, and choose a nickname that does not say who you are.',
                'If you think that somebody has used it, change the password in Settings and tell your tutor.',
            ]],
            'respect' => ['What is not allowed', [
                'To insult, threaten or make fun of anyone, also in nicknames and petitions.',
                'To write personal data, yours or someone else’s, in petitions or in proposals for the city.',
                'To get into other accounts, to look for ways around the rules or to use programs that answer for you.',
            ], 'The tutor can reject what a student writes, and the school can close an account.'],
            'content' => ['What belongs to whom', 'What you write in Zedville is yours. We only show it in your city, for as long as your account exists.',
                'The texts, the pictures and the program belong to whoever runs Zedville or to their authors. Schools can use them in their classes. To copy or sell them you need our permission.'],
            'price' => ['Price', 'Students and families never pay anything in Zedville. If a school has to pay something, it is agreed with the school in writing beforehand.'],
            'service' => ['What we promise, and what we cannot promise', 'We look after Zedville with care. Even so, it can stop working for some time, contain mistakes or change. We cannot promise a mark or a result in PISA.',
                'We answer without limit for damage caused on purpose or by gross negligence, for harm to life, body or health, and wherever the law does not allow a limit. For slight negligence we only answer if we fail in an essential duty, and only for the damage that could be foreseen.'],
            'end' => ['The end', 'A school can stop whenever it wants, by writing to :email. We delete its accounts and their data within 30 days; before that, it can ask for a copy.',
                'To delete one account, the student or the family asks the school.'],
            'law' => ['Law', 'The law of :country applies. Consumers also keep the protection of the law of the country where they live.'],
            'changes' => ['Changes', 'These are the terms of :date. We tell the schools about any important change 30 days before.'],
        ],
    ],

    // ── Contract with schools: the Commission's clauses are in resources/legal/clauses ──
    'contract' => [
        'title' => 'Contract with schools about the students’ data',
        'lead' => 'European law asks for a written contract between the school and whoever looks after the data for it (article 28 GDPR). This is the one written by the European Commission: we have only chosen its options for the GDPR and filled in the annexes.',
        'short' => [
            'title' => 'In short',
            'items' => [
                'The school decides, and Zedville only does what the school asks.',
                'Zedville keeps the data secret and protected.',
                'Only the companies of annex IV help us, and we announce any change 30 days before.',
                'If something goes wrong with the data, we tell the school without delay.',
                'When the school leaves, we delete everything.',
            ],
            'note' => 'This summary only helps with reading. What counts is the contract.',
        ],
        'clause' => 'Clause :n',
        'source' => 'Text of the clauses: [Implementing Decision (EU) 2021/915](https://eur-lex.europa.eu/eli/dec_impl/2021/915/oj) of the European Commission. © European Union.',
        'parties' => [
            'title' => 'Annex I. The parties',
            'controller' => 'Controller: the school', 'processor' => 'Processor: Zedville',
            'name' => 'Name', 'address' => 'Address', 'contact' => 'Contact person', 'dpo' => 'Data protection officer', 'signed' => 'Signature and date',
            'accepted' => 'Accepted on this website by :name (:position) on :date',
            'offered' => 'Offered by :owner to every school that uses Zedville, in the version of :date',
            // for a company: :signer signs for it, and is only named in the copy of each school
            'offered_for' => 'Offered by :owner, represented by :signer (:signer_position), to every school that uses Zedville, in the version of :date',
            'signer_in_copy' => 'Whoever signs for it is named in the copy of each school.',
        ],
        'processing' => [
            'title' => 'Annex II. What is done with the data',
            'rows' => [
                ['Whose data', 'Students of the school, normally aged 12 to 18, and the staff who use Zedville.'],
                ['Which data', 'Account: first name, nickname, school e-mail, class, language, password (encrypted). Learning: answers, results, points, badges. Simulation: game money, purchases, donations, survey about food, transport and free time (may be made up). City: petitions, signatures, votes. Technical: dates of log-ins, internet address and browser.'],
                ['Sensitive data', 'None is asked for. The question “How are you feeling today?” is optional and could say something about health in some cases. The school chooses: without the question; with it, and only percentages for the class (from :mood_min students); or also seen by the tutors, with the written consent of the families. The answers of each month are deleted :mood_months months later.'],
                ['What is done with it', 'It is collected, stored, shown, used to calculate results, copied for safety and deleted, by computer.'],
                ['What for', 'To teach about money in a simulated city, to follow the students’ progress and to protect the accounts. Zedville does not use the data for anything of its own.'],
                ['How long', 'As long as the school uses Zedville. A student’s account without a log-in for :student_months months is deleted by itself, and internet addresses after :login_days days. At the end of the contract everything is deleted within 30 days, and from the copies of the server within 7 weeks more.'],
                ['Sub-processors', 'Those in annex IV, for what it says there and for as long as this contract lasts.'],
                ['Instructions of the school', 'This contract, the answers in its form and what its staff does in Zedville: to create, change, see and delete accounts. Any other instruction, by e-mail to :email.'],
            ],
        ],
        'measures' => [
            'title' => 'Annex III. How the data is protected',
            'rows' => [
                ['Little data', 'A first name and a nickname are enough. No family name, date of birth, phone, real address, photos or location. Classmates only see the nickname.'],
                ['Encryption', 'Every connection is encrypted (https). Passwords are stored as a hash that cannot be turned back.'],
                ['Access', 'Each school only sees its own data, and each tutor only their classes. Anyone who looks after some of the schools for Zedville only sees those schools, and first commits to confidentiality. Staff accounts start with a temporary password that has to be changed. The log-in waits after five wrong attempts. A new password logs out every other device. Only whoever runs Zedville gets into the server, with a personal key.'],
                ['Traces', 'It is noted when somebody looks at the city as a student, and when a person’s data is shown or deleted.'],
                ['Integrity', 'Forms are protected against requests from other websites, and the pages load nothing from other companies.'],
                ['Copies', 'The server is copied at least once a week, and the data once more before each change of the program.'],
                ['Tests', 'Automatic tests check before each change that everything works, also who can see what.'],
                ['Deletion', 'What is no longer needed is deleted every night.'],
                ['Help for the school', 'The school can show, download and delete the data of any person by itself, at any time.'],
                ['Sub-processors', 'They work under a contract with the same duties, and publish their own security measures.'],
            ],
        ],
        'subprocessors' => [
            'title' => 'Annex IV. Sub-processors',
            'head' => ['Company', 'Address and contact', 'What it does'],
            'hosting' => 'Hosts the website, its database and their copies, on a server in Germany.',
            'mailbox' => 'Mailbox for the e-mails to and from Zedville: links for a new password and messages with the school.',
        ],
    ],

    // ── Signing it, behind the school's private link ──
    'sign' => [
        'title' => 'Sign for the school',
        'lead' => 'Whoever may sign for the school, normally the management, does it here.',
        'go' => 'Go to the signature',
        'school_name' => 'Name of the school',
        'school_address' => 'Address of the school',
        'school_address_example' => 'Street and number, postcode and city',
        'signer_name' => 'Your name',
        'signer_position' => 'Your position',
        'signer_position_example' => 'For example, head teacher',
        'signer_email' => 'Your e-mail',
        'dpo' => 'Data protection officer: e-mail or phone',
        'dpo_help' => 'If the school has one. The letter for the families shows it.',
        'optional' => 'optional',
        'accept' => 'I may sign for the school. I have read the contract and the [terms of use](#terms), and I accept them.',
        'button' => 'Sign the contract',
        'errors' => ['missing' => 'This answer is missing.', 'email' => 'This e-mail address is not right.', 'accept' => 'To sign, tick this box.'],
        'signed' => 'The contract is signed',
        'signed_by' => 'By :name (:position), on :date. This link always shows it.',
        'pending' => 'The contract is not signed yet',
        'not_yet' => 'Zedville is completing its own details. You can sign here as soon as they are ready.',
        'next' => 'What the school still has to do',
        'next_items' => [
            'Give the families [their letter](#families) before the students begin. It is ready to print.',
            'Give the [data protection sheet](#sheet) to the data protection officer, if there is one. It helps with the record of processing activities and the impact assessment.',
        ],
        'message' => "Hello,\n\nBefore the students begin, European law asks the school and Zedville for a contract about their data. The school’s management can read it and sign it here, in five minutes:\n:link\n\nBest regards,",
    ],

    // ── Letter from the school to the families ──
    'families' => [
        'title' => 'Zedville in our classes',
        'lead' => 'Information for families about the data of the students.',
        'hint' => 'This is the letter that each school gives to its families. Schools with a contract get it with their own details.',
        'hello' => 'Dear families,',
        'intro' => 'This school year, some of our classes use Zedville: a simulated city on the internet where students learn to look after money. They get a salary, pay bills, save, shop and vote. The money is not real, and nobody pays anything.',
        'rows' => [
            'who' => ['Who is responsible', ':school, :school_address'],
            'dpo' => ['Data protection officer', ':dpo'],
            'helper' => ['Who helps the school', 'Zedville (:owner, :email) looks after the data for the school, under a contract. The data is on a server in Germany, at Hostinger.'],
            'data' => ['Which data', 'First name, nickname, school e-mail, class, dates of log-ins and what the student does in the city: answers, results, purchases, petitions. Not the family name, date of birth, phone, address or photos.'],
            'why' => ['What for', 'Only to learn and to follow the progress. It is part of the school’s teaching (article 6.1.e of the General Data Protection Regulation). There is no advertising, and the data is not sold.'],
            'see' => ['Who sees it', 'The student, their tutors and the school’s administrator. Classmates see the nickname.'],
            'mood' => ['The question “How are you feeling today?”', 'Answering is optional. Only the student sees the answer, and the class only sees percentages.'],
            'mood_tutor' => ['The question “How are you feeling today?”', 'Answering is optional. The class only sees percentages. The tutors see the answer of a student only with the consent below.'],
            'long' => ['For how long', 'As long as the class uses Zedville. An account that nobody uses for :student_months months is deleted.'],
            'rights' => ['Your rights', 'You can ask the school to show, correct or delete the data, and you can object to its use. The student can see everything in Settings > Profile. You can also complain to the data protection authority.'],
        ],
        'more' => 'All the details: :privacy_link',
        'bye' => 'Kind regards,',
        'consent' => [
            'title' => 'Consent: how the student feels',
            'text' => 'I agree that the tutors see the answers of this student to the question “How are you feeling today?”, so that they can help if something is wrong. It is voluntary: without it nothing changes, and I can withdraw it at any time by telling the school.',
            'note' => 'Students who are old enough to consent by themselves, between 13 and 16 years depending on the country, sign too.',
            'student' => 'Name of the student', 'adult' => 'Name of the parent or guardian', 'date' => 'Date', 'signature' => 'Signature', 'student_signature' => 'Signature of the student',
        ],
    ],

    // ── Sheet for the school's data protection officer ──
    'sheet' => [
        'title' => 'Data protection sheet',
        'lead' => 'For the school’s record of processing activities (article 30 GDPR) and its impact assessment (article 35). It is already filled in: the school checks it and adds what is its own.',
        'record' => [
            'title' => 'For the record of processing activities',
            'rows' => [
                ['Activity', 'Learning about personal finance and economics with Zedville'],
                ['Controller', ':school'],
                ['What for', 'To teach, to follow the students’ progress and to protect the accounts'],
                ['Legal basis', 'Education as a task in the public interest (article 6.1.e GDPR) or the contract with the families (article 6.1.b). The school confirms it.'],
                ['People', 'Students, normally aged 12 to 18, and staff'],
                ['Data', 'First name, nickname, school e-mail, class, language, answers, results, simulated money, petitions, signatures and votes, dates of log-ins, internet address and browser'],
                ['Special categories', 'None is asked for. See the question about the mood below.'],
                ['Processor', ':owner (Zedville), under the contract of article 28'],
                ['Sub-processors', ':subprocessors (server in Germany)'],
                ['Transfers outside the European Economic Area', 'None by Zedville. Some suppliers of its sub-processors, with the guarantees of articles 44 to 49'],
                ['Time limits', 'Until the school deletes the account; students, :student_months months without a log-in; mood, :mood_months months after the month it is from; internet address and browser, :login_days days; copies of the server, 7 weeks'],
                ['Security', 'Annex III of the [contract](#contract)'],
            ],
        ],
        'risks' => [
            'title' => 'Risks, and what is done about them',
            'rows' => [
                ['Risk', 'What Zedville does', 'What the school does'],
                ['Somebody gets into a student’s account', 'Passwords nobody can read, a wait after five attempts, and a notice about each new device', 'Reminds students not to share the password'],
                ['Somebody sees the data of another class or school', 'Each page checks the school and the class, and automatic tests check it before each change', 'Tells us when a teacher leaves'],
                ['A student writes something personal or hurtful', 'A tutor reads each petition before the class sees it, and it appears without its author', 'Rejects it, and talks with the student'],
                ['The mood says something about a student’s health', 'Answering is optional; the class only sees percentages, from :mood_min students; the answers of each month are deleted :mood_months months later', 'Decides whether the question is asked, and asks the families for consent if the tutors are to see the answers'],
                ['Students are compared with each other', 'There are no rankings: each student only sees their own results and badges', 'Does not hand out lists with the points of the class'],
                ['Data is kept for too long', 'It is deleted by itself, every night', 'Deletes the accounts of those who leave the school'],
                ['The data is lost or stolen', 'Little data and without family names, copies at least once a week, and a notice to the school without delay', 'Tells its authority within 72 hours, and the families if the risk is high'],
                ['Somebody misuses a staff account', 'Looking as a student leaves a note, and shows neither votes nor moods. There is no second step at the log-in yet', 'Uses strong passwords, and one account per person'],
            ],
        ],
        'assessment' => ['Does the school need an impact assessment?', 'The school decides, with its data protection officer. Some authorities ask for one before a learning platform is used with minors, [for example the Spanish one](https://www.aepd.es/documento/apd-plataformas-educativas-administraciones-centros.pdf). The two tables above are the main part of it. What is missing is the opinion of the school: whether the benefit for learning is worth these risks.'],
        'school' => ['What the school does', [
            'The management decides to use Zedville and signs the contract. A teacher should not decide it alone.',
            'It adds the activity to its record, with the first table.',
            'It decides about the question on the mood, in its form.',
            'It gives the [letter](#families) to the families before the students begin.',
            'When a family asks for the data of a student, it opens the student in Zedville and prints it or deletes it.',
        ]],
    ],
];
