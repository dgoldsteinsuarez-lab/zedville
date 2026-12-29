<?php

// «¿Cuánto vale tu hora?»: el alumno cuenta las horas de una semana, le pone precio a una y hace que rindan más (App\Support\Hours).
// _hy: lo que lee una clase híbrida, en los dos idiomas, en vez del texto más largo.
return [
    'start' => 'Tu trabajo es aprender',
    'start_sub' => 'Zedville te paga por él :salary al mes. ¿Cuántas horas trabajas?',
    'start_sub_hy' => 'Zedville te paga por él :salary al mes.',
    'start_go' => 'Contar mi semana',
    'go' => 'Seguir',

    'week' => '¿En qué se te van las horas?',
    'week_sub' => 'Piensa en una semana normal y mueve cada barra.',
    'kinds' => ['lessons' => 'Clases', 'study' => 'Deberes y estudio', 'extra' => 'Otras clases'],
    'extra_eg' => 'idiomas, música, refuerzo…',
    'total' => ':n horas a la semana',
    'grid' => 'Cada fila es un día; cada cuadro, una hora.',
    'legend' => ['sleep' => 'Dormir', 'free' => 'Libre'],
    'few' => 'Solo :n horas: ¿has contado las clases?',

    'price' => '¿Cuánto vale una hora tuya?',
    'price_sub' => 'Tu sueldo paga un mes entero. ¿Qué cuenta da el precio de una hora?',
    'price_sub_hy' => '¿Qué cuenta da el precio de una hora?',
    'sums' => ['month' => 'sueldo ÷ horas de un mes', 'week' => 'sueldo ÷ horas de una semana', 'turned' => 'horas de un mes ÷ sueldo'],
    'sums_say' => [
        'month' => 'Exacto: el sueldo de un mes entre las horas de un mes.',
        'week' => 'Casi. El sueldo es de un mes, pero esas horas son de una semana.',
        'week_hy' => 'El sueldo es de un mes, pero esas horas son de una semana.',
        'turned' => 'Eso es el tiempo que te cuesta un zed, no el precio de una hora.',
    ],
    'a_month' => 'Un mes',
    'month_is' => 'Un mes son unas :weeks semanas: :week × :weeks = :month horas.',
    'worth' => 'Tu salario por hora',

    'things' => 'Un precio también es tiempo',
    'things_sub' => 'Toca algo: ¿cuántas horas tuyas cuesta?',
    'takes' => ':price ÷ :hour = :time',
    'things_end' => 'Antes de comprar, pregúntate: ¿vale esas horas?',

    'forty' => ['more' => 'Haces más horas que una jornada completa', 'same' => 'Tus horas son una jornada completa', 'less' => 'Haces menos horas que una jornada completa'],
    'bars' => ['you' => 'Tú', 'job' => 'Un adulto, a jornada completa', 'teens' => 'Clases y estudio a los 15 años, de media'],
    'job_note' => ':job horas es la semana legal en casi la mitad de los países.',
    'real' => 'En el mundo real',
    'finland' => 'En Finlandia, a los 15 años estudian :least horas, menos que nadie, y sacan más puntos en PISA que donde más se estudia: :most horas.',
    'finland_hy' => 'En Finlandia estudian :least horas, menos que nadie, y les va bien en PISA.',

    'same' => 'Los mismos 14 minutos',
    'same_sub' => 'Mei lee un texto dos veces. Ben lo lee una vez y escribe lo que recuerda.',
    'same_sub_hy' => 'Mei lee un texto dos veces; Ben, una vez, y escribe lo que recuerda.',
    'same_q' => '¿Quién recuerda más una semana después?',
    'who' => ['mei' => 'Mei', 'ben' => 'Ben', 'both' => 'Los dos igual'],
    'after' => ['now' => 'A los 5 minutos', 'later' => 'Una semana después'],
    'same_says' => 'Releer funciona mejor hoy. Escribir lo que recuerdas funciona mejor a la larga.',
    'same_says_hy' => 'Escribir lo que recuerdas funciona mejor a la larga.',

    'habits' => '¿Cuánto rinden tus horas?',
    'habits_sub' => 'Toca lo que haces casi siempre.',
    'skills' => ['thinking' => 'Pensamiento', 'research' => 'Investigación', 'communication' => 'Comunicación', 'social' => 'Habilidades sociales', 'self' => 'Autogestión'],
    'do' => [
        'thinking' => ['Me examino sin mirar', 'Busco el porqué, no solo el qué'],
        'research' => ['Comparo dos fuentes', 'Miro quién lo dice y cuándo'],
        'communication' => ['Lo resumo con mis palabras', 'Pregunto lo que no entiendo'],
        'social' => ['Se lo explico a alguien', 'Cumplo mi parte en el grupo'],
        'self' => ['Dejo el móvil en otro cuarto', 'Decido qué acabar antes de empezar'],
    ],
    'approaches' => 'Son los cinco enfoques del aprendizaje.',

    'weak' => 'Tu siguiente paso: :skill',
    'weak_sub' => 'Elige un cambio para esta semana.',
    'all_done' => 'Lo haces todo. ¡Enséñaselo a alguien!',
    'all_done_hy' => 'Lo haces todo: enséñaselo a alguien.',

    'free' => 'Lo mismo en menos tiempo',
    'free_sub' => 'Estudiando como Ben, lo que haces en :study te llevaría :less.',
    'free_have' => 'Ya estudias como Ben: lo que haces en :study, a Mei le llevaría :more.',
    'free_left' => '¿Qué harías con :n más cada semana?',
    'free_left_hy' => '¿Qué harías con :n más cada semana?',
    'for' => ['sleep' => 'Dormir más', 'sport' => 'Hacer deporte', 'new' => 'Aprender algo nuevo', 'friends' => 'Estar con amigos'],

    'card' => 'Tu semana',
    'rows' => ['hours' => 'Trabajas', 'price' => 'Salario por hora', 'change' => 'Esta semana', 'free' => 'Tu tiempo libre'],
    'ideas' => ['cost' => 'Coste de oportunidad', 'output' => 'Productividad', 'labour' => 'Productividad laboral'],
    'ideas_say' => [
        'cost' => 'La hora que das a una cosa ya no la tienes para otra.',
        'output' => 'Lo que sale de cada hora. Con ella se hace rico un país, no con días más largos.',
        'output_hy' => 'Un país se hace rico con lo que sale de cada hora.',
        'labour' => 'Lo que produce un trabajador por hora. A la larga, de ella depende el nivel de vida de un país.',
        'labour_hy' => 'Lo que produce un trabajador por hora.',
    ],
    'year' => 'Un año más de estudios sube el sueldo un :more de media en el mundo.',
    'year_hy' => 'Un año más de estudios sube el sueldo un :more de media.',
    'yours' => 'Tu salario por hora pasaría de :price a :then.',
    'again' => 'Contar otra vez',

    'alt' => [
        'start' => 'Una chica estudia en su mesa, con libros, un reloj y montones de zeds que crecen',
        'two' => 'Dos mesas y dos relojes con la misma hora: Mei lee su libro y Ben escribe sin mirar el suyo',
        'free' => 'Dos amigos juegan al fútbol en el parque, junto a un reloj',
    ],
];
