<?php

// The messages that a school sends so that its students make their accounts, and the sheet for the classroom board
// (App\Services\StudentRegistration). To the students as a friend; 'school...' to the school, formally.
return [
    'subject' => 'Zedville: create your account (class :class)',
    'hello' => "Hello,\n\nThis year we are going to use Zedville, an online city where you learn to manage money.\nCreate your account for class :class. It takes two minutes:",
    'link' => '1. Open this link: :link',
    'code' => '1. Open :page and write the class code: :code',
    'given_open' => '1. Your school has already started your account, with the e-mail :email. Open this link: :link',
    'who' => '2. Write your first name (not your family name), a nickname and your school e-mail, which ends in @:domain.',
    'who_made_up' => '2. Write your first name (not your family name), a nickname and an address made with your first name and a number, for example alex27@:domain. It is only for logging in: no e-mails arrive there.',
    'given_password' => '2. Write the same e-mail and tick “:tick”. The password is: :password',
    'choose' => '3. Choose a password you will remember. Then log in with your e-mail and that password.',
    'given_choose' => '3. Choose a nickname and a new password that only you know. Then log in with it.',
    'help' => "If the page asks for the class code, it is :code.\nSomething isn’t working? Ask your tutor.",
    'school_subject' => 'Zedville is ready: how your students register',
    'school' => "Dear colleagues at :school,\n\nYour classes are ready in Zedville. To register the students, please do just one thing: send each class the message at the end, with its own link.\n\n:classes\n\n- Each student creates their own account in about two minutes. You don’t need to prepare lists or passwords.\n- :address\n- A student who forgets the password gets a new one from the log-in page.\n\nIf you prefer, open the link on the classroom board and let everyone register together.\n\nKind regards,\nZedville\n\n——— Message for the students ———\n\n:message",
    'school_line' => 'Class :class: :link (code :code)',
    'school_address' => 'They need their school e-mail, which ends in @:domain.',
    'school_made_up' => 'They don’t need an e-mail of their own: each student makes up an address that ends in @:domain, only for logging in.',
    'link_here' => '[the link of your class]',
    'class_here' => '[your class]',
    'code_here' => '[the code of your class]',
    'sheet' => 'Create your account in Zedville',
    'sheet_open' => 'Open this page',
    'sheet_code' => 'Write the code of class :class',
    'sheet_who' => 'Write your first name (not your family name), a nickname and your school e-mail',
    'sheet_who_made_up' => 'Write your first name (not your family name), a nickname and an address made with your first name and a number',
    'sheet_ends' => 'It ends in',
    'sheet_choose' => 'Choose a password you will remember, and log in',
    'sheet_print' => 'Print',
];
