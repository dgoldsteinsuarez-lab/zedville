<?php

// «Broken windows»: what is read before voting on it (resources/views/education/city-hall/_windows-story.blade.php).
// Its question is in referendums.php, its letters in mail.php ('vandalism') and its numbers in App\Services\BrokenWindows.

return [
    'steps' => ['El experimento', 'La idea', 'Zedville', 'Tu voto'],
    'next' => 'Siguiente',
    'back' => 'Atrás',
    'vote' => 'Ir a la papeleta',
    'again' => 'Volver a leerlo',
    'cars' => [
        'title' => '1969: dos coches abandonados',
        'bronx' => 'Bronx, Nueva York',
        'bronx_say' => 'La gente empezó pronto a llevarse piezas de este coche.',
        'palo' => 'Palo Alto, California',
        'palo_say' => 'Durante más de una semana, nadie tocó este.',
        'ask' => 'Entonces el propio investigador golpeó el segundo coche con un martillo. ¿Qué hizo la gente?',
        'a' => [
            'join' => 'Lo rompió también',
            'fix' => 'Lo arregló',
            'none' => 'Lo dejó en paz',
        ],
        'say' => 'La gente se sumó pronto. Cuando algo ya está roto, romper más parece menos grave.',
    ],
    'idea' => [
        'title' => '«Ventanas rotas»',
        'say' => 'En 1982, dos investigadores escribieron: una ventana rota que nadie repara indica que a nadie le importa, y pronto hay más.',
        'metro' => 'De 1984 a 1989, el metro de Nueva York lo probó: un tren con un grafiti nuevo no salía hasta estar limpio.',
        'doubt' => '¿Bajó así la delincuencia? Los expertos no se ponen de acuerdo. También bajó en ciudades que no lo hicieron.',
    ],
    'bill' => [
        'title' => '¿Y en Zedville?',
        'say' => 'El alcalde quiere reparar ya todos los daños, como hizo Nueva York con sus trenes.',
        'lamps' => ':n farolas',
        'benches' => ':n bancos',
        'shelter' => 'Una parada de autobús',
        'walls' => 'Limpiar las paredes',
        'each' => ':n Ƶ cada una',
        'total' => 'En total',
        'split' => ':total entre :residents habitantes: :fee cada uno, una sola vez.',
    ],
    'choice' => [
        'title' => 'En este voto se decide sobre tu dinero',
        'yes' => 'Más votos a favor',
        'yes_say' => 'Todos pagan :fee, también quien vota que no. La ciudad lo repara todo.',
        'no' => 'Más votos en contra, o empate',
        'no_say' => 'Ahora no pagas nada. Los daños siguen ahí y podrían llegar a tu casa.',
    ],
    'alt' => [
        'bronx' => 'Un coche sin ruedas, con una puerta en el suelo y cristales rotos, en una calle de casas de ladrillo.',
        'palo' => 'El mismo coche, entero, en una calle tranquila con jardines.',
        'metro' => 'Una persona limpia los grafitis de un tren del metro.',
        'broken' => 'Una pared con grafitis, una farola rota y un banco roto.',
    ],
];
