<?php

// App\Support\Cases: 'a' are a screen's options, in order, and 'why' what each one is answered.

return [
    'start_go' => 'Empezar',
    'go' => 'Seguir',
    'back' => 'Atrás',
    'again' => 'Hacerlo otra vez',
    'real' => 'En la vida real',
    'real_say' => 'Zaragoza, una ciudad de España, gasta unos 2,3 millones de euros al año en limpiar y reponer lo que la gente rompe.',
    'start' => [
        'title' => 'La parada rota',
        'say' => 'El lunes por la mañana, la parada del autobús está así. No hay nadie herido, pero alguien tiene que pagar la reparación.',
    ],
    'who' => [
        'title' => '¿Quién paga?',
        'q' => '¿Quién paga el cristal y el banco nuevos?',
        'a' => [
            'driver' => 'Quien conduce el autobús',
            'taxes' => 'Todos los habitantes, con sus impuestos',
            'free' => 'Nadie: a la ciudad le salen gratis',
        ],
        'why' => [
            'driver' => 'Quien conduce no la ha roto, y la parada no es suya. ¿De quién es?',
            'taxes' => 'Sí. Si no se sabe quién la rompió, paga la ciudad con el dinero de todos.',
            'free' => 'El cristal y el trabajo cuestan dinero. ¿De dónde lo saca la ciudad?',
        ],
        'term' => 'Impuestos',
        'term_is' => 'Dinero que paga la gente para que la ciudad tenga cosas de todos: calles, escuelas, paradas.',
    ],
    'bill' => [
        'title' => 'La factura',
        'rows' => [
            'glass' => 'Cristal nuevo',
            'bench' => 'Banco nuevo',
            'work' => 'El trabajo',
        ],
        'n' => [
            'glass' => ':glass',
            'bench' => ':bench',
            'work' => ':work',
        ],
        'q' => 'Zedville tiene :residents habitantes. ¿Cuánto le cuesta a cada uno?',
        'a' => [
            'glass' => ':glass',
            'one' => ':each',
            'all' => ':all',
        ],
        'why' => [
            'glass' => 'Ese es el precio del cristal. Divide el total entre los habitantes.',
            'one' => 'Sí: :all entre :residents habitantes son :each cada uno. Parece muy poco.',
            'all' => 'Eso lo pagan entre todos. Divídelo entre :residents.',
        ],
    ],
    'year' => [
        'title' => 'No es la única',
        'say' => 'Este año ha habido :times reparaciones como esta, y cada una cuesta :all.',
        'q' => '¿Cuánto ha gastado la ciudad en todo el año?',
        'a' => [
            'sum' => ':sum',
            'one' => ':all',
            'all' => ':year',
        ],
        'why' => [
            'sum' => 'Has sumado :times. Son :times reparaciones de :all: multiplica.',
            'one' => 'Eso es una sola reparación. Ha habido :times.',
            'all' => 'Sí: :times × :all = :year.',
        ],
    ],
    'choose' => [
        'title' => '¿Qué más se compra con :year?',
        'say' => 'Sin las reparaciones, la ciudad podría usar ese dinero en algo nuevo.',
        'q' => '¿Qué elegirías para Zedville?',
        'a' => [
            'books' => 'Cientos de libros para la biblioteca',
            'swings' => 'Columpios nuevos para el parque',
            'pool' => 'Clases de natación para la infancia',
        ],
        'why' => [
            'books' => '¡Buena idea! Pero el dinero se ha ido en reparaciones.',
            'swings' => '¡Buena idea! Pero el dinero se ha ido en reparaciones.',
            'pool' => '¡Buena idea! Pero el dinero se ha ido en reparaciones.',
        ],
        'term' => 'Coste de oportunidad',
        'term_is' => 'Lo mejor a lo que renuncias cuando usas tu dinero en otra cosa.',
    ],
    'see' => [
        'title' => '¿Y si lo ves?',
        'say' => 'Por la tarde, ves a alguien tirando piedras a la parada.',
        'q' => '¿Qué haces?',
        'a' => [
            'film' => 'Lo grabo y lo comparto por el móvil',
            'alone' => 'Voy y se lo impido yo',
            'tell' => 'Me alejo y se lo digo a un adulto de confianza',
        ],
        'why' => [
            'film' => 'El vídeo no repara nada, y también puede traerte problemas a ti.',
            'alone' => 'Tiene piedras: te podría hacer daño. ¿Qué es más seguro?',
            'tell' => 'Sí. Estás a salvo, y el adulto puede llamar a la ciudad o a la policía.',
        ],
    ],
    'card' => [
        'title' => 'Lo que te llevas',
        'lines' => ['Lo que es de todos lo pagamos entre todos.', 'Muchas reparaciones pequeñas suman mucho dinero.', 'El dinero de las reparaciones ya no sirve para algo nuevo.'],
    ],
    'alt' => [
        'stop' => 'Una parada de autobús con el cristal y el banco rotos. Una niña y su abuelo la miran.',
        'stopok' => 'La misma parada, reparada. La niña saluda.',
    ],
];
