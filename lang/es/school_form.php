<?php

// See lang/en/school_form.php.
return [
    'title' => 'Zedville en su centro',
    'lead' => 'Cuéntenos cómo usarán Zedville sus clases y se lo preparamos.',
    'lead_change' => 'Podrá cambiar las respuestas más adelante con este mismo enlace.',
    'steps' => ['school' => 'Su centro', 'classes' => 'Sus clases', 'send' => 'Enviar'],
    'next' => 'Siguiente',
    'back' => 'Atrás',
    'send' => 'Enviar las respuestas',
    'choose' => 'Elija',
    'optional' => 'opcional',

    'school' => [
        'name' => 'Nombre del centro',
        'city' => 'Ciudad',
        'country' => 'País',
        'timezone' => 'Zona horaria',
        'start_month' => 'Primer mes del curso escolar',
        'end_month' => 'Último mes del curso escolar',
        'holidays' => 'Vacaciones durante el curso',
        'holidays_help' => 'Esos días Zedville no pone actividades. Las vacaciones largas entre un curso y otro no hacen falta.',
        'holiday_name' => 'Nombre',
        'holiday_first' => 'Primer día sin clase',
        'holiday_last' => 'Último día sin clase',
        'holiday_add' => 'Añadir vacaciones',
        'holiday_remove' => 'Quitar estas vacaciones',
        // written by the school as it calls them; these are only suggested
        'holiday_names' => ['Navidad', 'Carnaval', 'Semana Santa', 'Vacaciones de invierno', 'Vacaciones de primavera', 'Vacaciones de otoño', 'Eid al-Fitr', 'Eid al-Adha', 'Año Nuevo Lunar', 'Diwali'],
        'domain' => 'Correo del alumnado: después de la @',
        'domain_example' => 'Por ejemplo, micolegio.org',
        'no_domain' => 'Nuestro alumnado no tiene correo del centro',
        'contact_name' => 'Persona de contacto',
        'contact_email' => 'Correo de contacto',
    ],

    'class' => 'Clase :n',
    'classes' => [
        'name' => 'Nombre de la clase',
        'name_example' => 'Por ejemplo, 3.º B',
        'level' => 'Nivel en Zedville',
        'students' => 'Número de alumnos',
        'first' => 'Empieza en',
        'minutes' => 'Tiempo para Zedville cada mes',
        'minutes_more' => '¿Cuántos minutos al mes?',
        'years' => '¿Cuántos cursos en el Rookie?',
        'language' => 'Idioma de Zedville',
        'language_level' => 'Nivel de los textos',
        'switch' => '¿Puede el alumnado cambiar de idioma?',
        'tutor_name' => 'Docente responsable',
        'tutor_email' => 'Correo del docente',
        'add' => 'Añadir otra clase',
        'add_help' => 'Copia las respuestas de la última: cambie solo lo que sea distinto.',
        'remove' => 'Quitar',
    ],
    'options' => [
        'level' => ':name (de :from a :to años)',
        'advise' => 'No estamos seguros: aconséjennos',
        'minutes' => [
            30 => '30 minutos: una sesión',
            45 => '45 minutos: dos sesiones',
            60 => '60 minutos: tres sesiones',
            'more' => 'Más de 60 minutos',
        ],
        'minutes_n' => ':n minutos',
        'years' => [
            'one' => 'Un curso escolar',
            'two' => 'Dos cursos: este es el primero',
            'second' => 'Dos cursos: este es el segundo',
        ],
        'years_help' => 'Con un curso, la clase se prepara también para PISA. Con dos, lo hace en el segundo.',
        'language_level' => [
            'standard' => 'Nivel nativo',
            'beginner' => 'Nivel básico (A2/B1)',
            'hybrid' => 'Mezclado con inglés',
        ],
        'language_level_help' => [
            'standard' => 'Los textos normales.',
            'beginner' => 'Palabras sencillas y frases cortas.',
            'hybrid' => 'Para quien sabe poco del idioma.',
        ],
        'switch' => [
            'yes' => 'Sí',
            'no' => 'No, solo este idioma',
        ],
    ],

    // before choosing the time, and what the page says about the answers (App\Models\SchoolForm::shortOfTime)
    'tips' => [
        'time' => ['title' => 'El tiempo', 'text' => 'El mínimo son 30 minutos al mes. El primer mes hacen falta unos 15 más: el alumnado abre su cuenta.'],
        'day' => ['title' => 'El día', 'text' => 'Después del día 7 del mes: el salario llega el 6 y los recibos se pagan el 7.'],
        'pisa' => ['title' => '¿Solo un curso de Rookie?', 'text' => 'Elija al menos 45 minutos al mes. Zedville prepara para PISA, pero no puede prometer un resultado.'],
    ],
    'advice' => [
        'short' => 'Con un solo curso de Rookie, recomendamos al menos 45 minutos al mes: con 30 no da tiempo a ver todo lo que pregunta PISA.',
        'change' => 'Cambiar a 45 minutos',
        'good' => 'Bien: en este tiempo la clase puede prepararse para PISA, con las matemáticas que necesita.',
        'two' => 'Bien: con dos cursos bastan 30 minutos al mes. El segundo prepara para PISA.',
    ],

    // see lang/en/school_form.php
    'mood' => '¿Puede Zedville preguntar al alumnado cómo se siente?',
    'moods' => [
        'class' => 'Sí: cada persona ve sus respuestas, y la clase, solo porcentajes',
        'tutor' => 'Sí, y sus docentes ven cada respuesta',
        'off' => 'No',
    ],
    'moods_help' => [
        'class' => 'Contestar siempre es voluntario.',
        'tutor' => 'Contestar siempre es voluntario. El centro necesita el consentimiento por escrito de las familias: le damos la hoja lista para imprimir. Es lo que recomendamos.',
        'off' => 'La pregunta no aparece.',
    ],

    // las inversiones, desde el Intermedio (App\Services\Investments)
    'investments' => 'Que el alumnado practique con inversiones, desde el nivel Intermedio',
    'investments_help' => 'Con empresas inventadas y el dinero de Zedville. Puede quitarlo cuando quiera.',
    'yes' => 'Sí',
    'no' => 'No',

    'notes' => '¿Hay algo más que debamos saber?',
    'notes_help' => 'Por ejemplo: dos alumnos que necesitan otro idioma.',
    'privacy' => 'No escriba el nombre de ningún alumno. Solo usamos estas respuestas para preparar Zedville en su centro.',

    'thanks' => '¡Gracias! Ya tenemos sus respuestas.',
    'thanks_text' => 'Prepararemos Zedville y le escribiremos. Hasta entonces, puede cambiar las respuestas aquí.',
    'change' => 'Cambiar las respuestas',
    'ready' => 'Zedville ya está preparado en su centro',
    'closed' => 'Este formulario está cerrado',
    'write_us' => 'Para cambiar algo, escríbanos:',
    'your_answers' => 'Sus respuestas',

    'contract' => [
        'note' => 'Después de enviarlas, verá el contrato sobre los datos del alumnado. Lo firma quien puede hacerlo por el centro, normalmente la dirección.',
        'title' => 'Falta un paso: firmar el contrato',
        'text' => 'La ley europea pide un contrato sobre los datos del alumnado antes de empezar. Lo firma aquí quien puede hacerlo por el centro, normalmente la dirección.',
        'sign' => 'Leer y firmar',
        'send' => '¿Lo firma otra persona? Envíele este mensaje:',
        'copy' => 'Copiar el mensaje',
        'copied' => 'Copiado',
        'signed' => 'El contrato está firmado',
        'signed_text' => 'Con él tiene la carta para las familias, lista para imprimir.',
        'open' => 'Contrato y carta',
    ],

    'errors' => [
        'intro' => 'Revise estas respuestas:',
        'missing' => ':attribute: falta la respuesta.',
        'email' => ':attribute: esta dirección no es correcta.',
        'domain' => 'Escriba solo el dominio de su centro, lo que va después de la @. Por ejemplo, micolegio.org.',
        'everyones' => 'Cualquiera puede tener una dirección de :domain, así que no indica que un alumno sea de su centro. Si su alumnado no tiene correo del centro, marque la casilla.',
        'distinct' => 'Hay dos clases con el mismo nombre.',
        'check' => ':attribute: revise esta respuesta.',
    ],

    'message' => "Hola:\n\nPara preparar Zedville en su centro, rellene por favor este formulario:\n:link\n\nPodrá cambiar las respuestas más adelante con el mismo enlace.\n\nUn saludo,",
];
