<?php

// The messages that a school sends so that its students make their accounts, and the sheet for the classroom board
// (App\Services\StudentRegistration). To the students as a friend; 'school...' to the school, formally.
return [
    'subject' => 'Zedville: crea tu cuenta (clase :class)',
    'hello' => "Hola:\n\nEste curso vamos a usar Zedville, una ciudad virtual donde aprendes a manejar el dinero.\nCrea tu cuenta de la clase :class. Se tarda dos minutos:",
    'link' => '1. Abre este enlace: :link',
    'code' => '1. Abre :page y escribe el código de la clase: :code',
    'given_open' => '1. Tu colegio ya ha empezado tu cuenta, con el correo :email. Abre este enlace: :link',
    'who' => '2. Escribe tu nombre sin apellidos, un apodo y tu correo del colegio, que acaba en @:domain.',
    'who_made_up' => '2. Escribe tu nombre sin apellidos, un apodo y una dirección hecha con tu nombre y un número, por ejemplo alex27@:domain. Solo sirve para entrar: ahí no llegan correos.',
    'given_password' => '2. Escribe ese mismo correo y marca «:tick». La contraseña es: :password',
    'choose' => '3. Elige una contraseña que vayas a recordar. Después entra con tu correo y esa contraseña.',
    'given_choose' => '3. Elige un apodo y una contraseña nueva que solo sepas tú. Después entra con ella.',
    'help' => "Si la página te pide el código de la clase, es :code.\n¿Algo no funciona? Pide ayuda en clase.",
    'school_subject' => 'Zedville está listo: cómo se registran sus alumnos',
    'school' => "Estimado equipo de :school:\n\nSus clases ya están listas en Zedville. Para registrar a los alumnos solo tienen que hacer una cosa: enviar a cada clase el mensaje del final, con su propio enlace.\n\n:classes\n\n- Cada alumno crea su propia cuenta en unos dos minutos. No hace falta preparar listas ni contraseñas.\n- :address\n- Quien olvide la contraseña consigue una nueva desde la página de entrada.\n\nSi lo prefieren, abran el enlace en la pizarra del aula y que se registren todos a la vez.\n\nUn saludo,\nZedville\n\n——— Mensaje para los alumnos ———\n\n:message",
    'school_line' => 'Clase :class: :link (código :code)',
    'school_address' => 'Necesitan su correo del colegio, que acaba en @:domain.',
    'school_made_up' => 'No necesitan un correo propio: cada alumno inventa una dirección que acabe en @:domain, solo para entrar.',
    'link_here' => '[el enlace de tu clase]',
    'class_here' => '[tu clase]',
    'code_here' => '[el código de tu clase]',
    'sheet' => 'Crea tu cuenta en Zedville',
    'sheet_open' => 'Abre esta página',
    'sheet_code' => 'Escribe el código de la clase :class',
    'sheet_who' => 'Escribe tu nombre sin apellidos, un apodo y tu correo del colegio',
    'sheet_who_made_up' => 'Escribe tu nombre sin apellidos, un apodo y una dirección hecha con tu nombre y un número',
    'sheet_ends' => 'Acaba en',
    'sheet_choose' => 'Elige una contraseña que vayas a recordar y entra',
    'sheet_print' => 'Imprimir',
];
