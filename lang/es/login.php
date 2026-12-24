<?php

return [
    'title' => 'Iniciar sesión · Zedville',
    'what_is' => '¿Qué es Zedville?',
    'language' => 'Idioma',
    'hello' => '¡Hola, ciudadano/a!',
    'welcome' => '¡Bienvenido/a a Zedville!',
    'intro' => 'Brilla el sol y tu ciudad está en plena actividad. Entra y toma tu próxima decisión.',
    'skyline' => 'El horizonte de Zedville: el Juzgado, el Ayuntamiento y la Biblioteca',

    'email' => 'Correo electrónico',
    'email_placeholder' => 'tu@colegio.es',
    'password' => 'Contraseña',
    'password_placeholder' => 'Tu contraseña',
    'show_password' => 'Mostrar contraseña',
    'hide_password' => 'Ocultar contraseña',
    'remember' => 'Recordarme',
    'forgot' => '¿Has olvidado la contraseña?',
    'submit' => 'Entrar',
    'new' => '¿Primera vez en Zedville?',
    'create_account' => 'Crea una cuenta',

    // the levels, right after the picture (auth/partials/login-levels, 2026-11-15)
    'levels' => [
        'link' => 'Los niveles',
        'kicker' => 'Los niveles',
        'title' => 'Cinco niveles: uno por curso, del grado 7 al 12',
        'lead' => 'Se puede empezar en el grado 7 (1.º de ESO) con el Junior, aunque lo recomendado es empezar en el grado 9 (3.º de ESO) con el Rookie y subir un nivel cada curso. En cada nivel cambia lo que el alumno hace con su sueldo, y cada uno termina con un examen final sobre lo que ha enseñado.',
        'step' => 'Nivel :n',
        'turn' => '1 mes de clase = :months meses en Zedville',
        'items' => [
            'junior' => [
                'name' => 'Junior',
                'grades' => 'Grados 7 y 8 (1.º y 2.º de ESO)',
                'goal' => 'Aprende a usar su dinero',
                'points' => [
                    'Su primer sueldo, con su nómina, y su cuenta en el banco de la ciudad.',
                    'Una primera idea de la regla 50/30/20: necesidades, deseos y ahorro.',
                    'Gasta en sus deseos con un presupuesto, envía dinero a un compañero, revisa su extracto en busca de cargos que no deberían estar y dona cada mes a una ONG.',
                    'Actividades cortas e ilustrativas sobre el dinero.',
                ],
            ],
            'rookie' => [
                'name' => 'Rookie',
                'grades' => 'Grado 9 (3.º de ESO)',
                'goal' => 'Reparte su sueldo con la regla 50/30/20',
                'points' => [
                    'Un presupuesto: necesidades, deseos y ahorro.',
                    'Su fondo de emergencia, con el 20 % de cada sueldo.',
                    'Los recibos, la compra del supermercado con su tique y el extracto del banco.',
                    'El interés simple, y comparar el precio por kilo para comprar mejor.',
                ],
            ],
            'intermediate' => [
                'name' => 'Intermedio',
                'grades' => 'Grado 10 (4.º de ESO)',
                'goal' => 'Cubre lo necesario y ahorra todo lo que puede',
                'points' => [
                    'Adiós a la regla 50/30/20: cada alumno decide cuánto ahorra.',
                    'Llega la aseguradora: un seguro médico con franquicia y copago.',
                    'Suben los precios y el sueldo no: la inflación en su propia compra.',
                    'Imprevistos, fraudes, un segundo banco, el interés compuesto y su primer impuesto, retenido en la nómina.',
                ],
            ],
            'advance' => [
                'name' => 'Avanzado',
                'grades' => 'Grado 11 (1.º de Bachillerato)',
                'goal' => 'Hace crecer su ahorro',
                'points' => [
                    'Pide préstamos, usa una tarjeta de crédito y elige su seguro médico.',
                    'Los depósitos a plazo, el interés real y lo que vale su dinero con la inflación.',
                    'La oferta y la demanda, los tipos de cambio y el papel del banco central.',
                ],
            ],
            'economist' => [
                'name' => 'Advance Economist',
                'grades' => 'Grado 12 (2.º de Bachillerato)',
                'goal' => 'Entiende la economía de la ciudad',
                'points' => [
                    'En un curso pasan :years años en la ciudad.',
                    'La inflación, el banco central, los tipos de cambio y la oferta y la demanda, a fondo.',
                    'Para quien estudia Economía: complementa la asignatura, no la sustituye.',
                ],
            ],
        ],
        // [icon, title, text]
        'ideas' => [
            ['🍲', 'A fuego lento, como un cocido', 'Manejar el dinero no se aprende en una clase. Cada mes, el alumno cobra su sueldo, paga sus recibos y decide; al ver cómo cambia su cuenta mes a mes, lo aprendido se cuece despacio y se queda.'],
            ['🚀', 'Lo obligatorio, y mucho más', 'Cada mes hay pocas actividades obligatorias, ajustadas al tiempo que elige el centro, desde media hora al mes. Quien quiera aprender más tiene muchas otras: las bibliotecas de todos los niveles, la Fábrica de dinero y la práctica de la Academia.'],
            ['🎯', 'PISA, un añadido', 'El objetivo es la competencia financiera, no un examen. Aun así, al terminar el Rookie el alumno está preparado para las preguntas de PISA hasta el nivel 3 de 5, por encima del 2, el que la OCDE considera básico.'],
            ['📈', 'Y en los niveles altos, economía', 'El Avanzado y el Advance Economist tratan temas de la asignatura de Economía, como la inflación, el banco central o la oferta y la demanda. La complementan; no la sustituyen.'],
        ],
    ],

    'about' => [
        'title' => 'Una ciudad virtual donde el alumnado aprende a manejar el dinero de la vida real.',
        'lead' => 'Zedville es una <b>plataforma de educación financiera para centros educativos</b>. Su idea central: en lugar de subvencionar la escuela y darla gratis, el ayuntamiento de Zedville entrega a cada alumno el dinero que cuesta su educación, y es el alumno quien lo gestiona. Cada mes cobra un <b>sueldo en zeds</b>, abre su cuenta en el banco y paga con él la cuota escolar, el alquiler y los recibos; además hace la compra, ahorra, invierte y participa en la vida de la ciudad. <b>Nunca se usa dinero real</b>: equivocarse no cuesta nada y lo aprendido dura toda la vida.',
        'students' => [
            'label' => 'Para el alumnado',
            'title' => 'Aprender viviéndolo',
            'items' => [
                'Haz un presupuesto mensual con tu propio sueldo.',
                'Distingue las necesidades de los deseos y compra con cabeza.',
                'Ahorra para imprevistos y para tus metas.',
                'Entiende los extractos bancarios, los intereses y la inversión.',
                'Vota, haz propuestas y dona a tu comunidad.',
            ],
        ],
        'teachers' => [
            'label' => 'Para el profesorado',
            'title' => 'Acompañar cada paso',
            'items' => [
                'Asignar actividades y seguir el progreso de cada alumno.',
                'Un programa por niveles, de Junior a Advance Economist.',
                'Práctica de competencia financiera al estilo de PISA.',
                'El piloto automático mantiene la ciudad en marcha durante las vacaciones.',
            ],
        ],
        'schools' => [
            'label' => 'Para los centros',
            'title' => 'Pensado para el aula',
            'items' => [
                'Una forma sencilla de incluir la educación financiera en el horario.',
                'Disponible en inglés, español, francés y alemán.',
                'Seguro y privado: ID ciudadano, apodos y nada de dinero real.',
                'Exámenes de final de curso como evidencia del aprendizaje.',
            ],
        ],
        'steps' => [
            ['Regístrate', 'Regístrate con tu centro y consigue tu ID ciudadano.'],
            ['Hazte ciudadano/a', 'Abre tu cuenta bancaria y domicilia tu nómina.'],
            ['Vive tu mes', 'Paga tus recibos, compra, ahorra y toma decisiones.'],
            ['Aprende de verdad', 'Cada decisión te enseña cómo funciona la vida adulta.'],
        ],
        'band' => 'Cuando cumplas 18 años, ya sabrás manejar tu dinero, pagar tus recibos y tomar buenas decisiones financieras.',
        'bring' => 'Lleva Zedville a tu centro',
        'login' => 'Entrar ↑',
        'footer' => 'Habilidades financieras para tu futuro',
        'register' => 'Registrarse',
        'contact' => 'Contacto',
        'home' => 'Inicio',
    ],

    // the contact page (resources/views/cms/contact.blade.php)
    'contact_page' => [
        'title' => 'Escríbenos',
        'text' => '¿Quieres llevar Zedville a tu centro o tienes una pregunta? Escríbenos y te responderemos por correo.',
        'button' => 'Escribir un correo',
        'soon' => 'Muy pronto publicaremos aquí nuestra dirección.',
        'student' => '¿Eres estudiante? Pregunta primero a tu tutor.',
    ],

    // back on the log-in page after sending an expired form (App\Exceptions\Handler::pageExpired)
    'page_expired' => 'La página había caducado: la sesión se cierra tras un rato sin actividad. Vuelve a entrar.',
];
