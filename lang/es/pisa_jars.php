<?php

// FinHero Task 31, «The 50/30/20 rule, made easy», the Junior's (App\Services\Finhero\Pisa\EasyBudgetRule).
// Each question's right option comes first: the page mixes them for each student.
return [
    'title' => 'La regla 50/30/20, fácil',
    'intro' => 'Una forma sencilla de repartir tu dinero: la mitad para lo que necesitas, un poco menos de un tercio para lo que te gustaría y una parte para ahorrar. Con 100 Ƶ: 50 Ƶ, 30 Ƶ y 20 Ƶ.',
    'help' => [
        'Necesidades: lo que no puedes dejar de pagar, como la casa, la comida y los recibos.',
        'Deseos: lo que te gusta pero podrías dejar, como el cine o un videojuego nuevo.',
        'Ahorro: lo que guardas para más adelante o para un imprevisto.',
        'Con 100 Ƶ: 50 Ƶ para necesidades, 30 Ƶ para deseos y 20 Ƶ para ahorrar. 50 + 30 + 20 = 100.',
        'Con 200 Ƶ, todo se duplica: 100 Ƶ, 60 Ƶ y 40 Ƶ.',
    ],
    'questions' => [
        [
            'text' => '¿Cuál de estas cosas es una necesidad?',
            'options' => ['La comida de la semana', 'Una entrada de cine', 'Un videojuego nuevo', 'Unas zapatillas de marca'],
            'why' => 'La comida no se puede dejar de comprar; lo demás son deseos.',
        ],
        [
            'text' => '¿Cuál de estas cosas es un deseo?',
            'options' => ['La camiseta de tu equipo favorito', 'El recibo de la luz', 'El alquiler', 'El billete del autobús al colegio'],
            'why' => 'La camiseta está bien tenerla, pero podrías pasar sin ella. Lo demás hay que pagarlo.',
        ],
        [
            'text' => 'Con 100 Ƶ, ¿cuánto va a necesidades con la regla 50/30/20?',
            'options' => ['50 Ƶ', '30 Ƶ', '20 Ƶ', '100 Ƶ'],
            'why' => 'El 50 % de 100 Ƶ son 50 Ƶ.',
        ],
        [
            'text' => 'Con 100 Ƶ, ¿cuánto ahorras con la regla 50/30/20?',
            'options' => ['20 Ƶ', '30 Ƶ', '50 Ƶ', '10 Ƶ'],
            'why' => 'El 20 % de 100 Ƶ son 20 Ƶ.',
        ],
        [
            'text' => 'Lucía tiene 200 Ƶ. Con la regla 50/30/20, ¿cuánto puede gastar en deseos?',
            'options' => ['60 Ƶ', '30 Ƶ', '100 Ƶ', '40 Ƶ'],
            'why' => '200 Ƶ es el doble de 100 Ƶ, así que la parte de deseos también se duplica: 2 × 30 Ƶ = 60 Ƶ.',
        ],
        [
            'text' => 'Pablo tenía 100 Ƶ y gastó 70 Ƶ en deseos. ¿Cuál es el problema?',
            'options' => ['Solo le quedan 30 Ƶ para necesidades y ahorro', 'Ninguno: puede gastarlo como quiera', 'Ha ahorrado demasiado', 'Le quedan 70 Ƶ para necesidades'],
            'why' => 'Con la regla, los deseos son 30 Ƶ. Al gastar 70 Ƶ solo le quedan 30 Ƶ para necesidades (50 Ƶ) y ahorro (20 Ƶ), que juntos necesitan 70 Ƶ.',
        ],
    ],
];
