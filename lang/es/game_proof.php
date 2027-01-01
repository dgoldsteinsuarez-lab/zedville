<?php

// App\Support\Cases: 'a' are a screen's options, in order, and 'why' what each one is answered.

return [
    'start_go' => 'Empezar',
    'go' => 'Seguir',
    'back' => 'Atrás',
    'again' => 'Hacerlo otra vez',
    'real' => 'Lo que encontró el estudio',
    'real_say' => 'Filadelfia, 2018: cerca de los terrenos limpios, los vecinos dijeron ver un 39 % menos de vandalismo. En las zonas más pobres, la policía registró menos robos en casas.',
    'start' => [
        'title' => '¿Lo demuestra?',
        'say' => 'Nueva York limpió sus trenes y, en los años noventa, bajó la delincuencia. ¿Una cosa causó la otra? Decide como un economista.',
    ],
    'city' => [
        'title' => 'Otra ciudad',
        'say' => 'En los años noventa, la delincuencia también bajó mucho en Los Ángeles, donde la policía no siguió la idea de las «ventanas rotas».',
        'q' => '¿Qué te dice eso?',
        'a' => [
            'far' => 'Los trenes de Nueva York también cambiaron Los Ángeles',
            'useless' => 'Limpiar no tiene ningún efecto',
            'other' => 'Otra cosa pudo bajar la delincuencia en las dos',
        ],
        'why' => [
            'far' => 'Las dos ciudades están a 4.000 km. Busca algo que tuvieran en común.',
            'useless' => 'Eso tampoco lo demuestra: limpiar pudo ayudar un poco. ¿Qué puedes afirmar?',
            'other' => 'Sí. Dos cosas pueden pasar a la vez sin que una cause la otra.',
        ],
        'term' => 'Correlación no es causalidad',
        'term_is' => 'Que dos cosas cambien juntas no demuestra que una cause la otra.',
    ],
    'cause' => [
        'title' => 'Otra causa',
        'say' => 'Buscas algo que también pueda explicar la bajada.',
        'q' => '¿Cuál de estas cosas podría?',
        'a' => [
            'stations' => 'El número de estaciones, que no cambió',
            'jobs' => 'El empleo: cada vez había más',
            'weather' => 'El tiempo, distinto cada año',
        ],
        'why' => [
            'stations' => 'Lo que no cambia no puede explicar un cambio.',
            'jobs' => 'Sí. Cambió en los mismos años y puede reducir la delincuencia: es una variable omitida.',
            'weather' => 'Sube y baja, pero la delincuencia bajó año tras año.',
        ],
        'term' => 'Variable omitida',
        'term_is' => 'Una causa que no está en tu análisis y que influye en el resultado.',
    ],
    'test' => [
        'title' => '¿Cómo lo probarías?',
        'say' => 'Filadelfia tenía miles de terrenos vacíos llenos de basura.',
        'q' => '¿Cómo averiguas si limpiarlos ayuda?',
        'a' => [
            'before' => 'Limpiarlos todos y comparar el antes y el después',
            'worst' => 'Limpiar los peores y compararlos con el resto',
            'lot' => 'Elegir al azar cuáles se limpian, y comparar',
        ],
        'why' => [
            'before' => '¿Y si la delincuencia ya bajaba en todas partes? No podrías separar las dos cosas.',
            'worst' => 'Los peores ya eran distintos desde el principio. La comparación no sería justa.',
            'lot' => 'Sí. El azar hace los dos grupos parecidos: la diferencia se debe a la limpieza.',
        ],
        'term' => 'Ensayo controlado aleatorizado',
        'term_is' => 'El azar decide quién recibe el cambio; el grupo de control no lo recibe.',
    ],
    'result' => [
        'title' => 'El resultado',
        'rows' => [
            'plots' => 'Terrenos vacíos del estudio',
            'less' => 'Vandalismo que vieron los vecinos',
        ],
        'n' => [
            'plots' => '541',
            'less' => '−39 %',
        ],
        'q' => '¿Qué puedes afirmar ahora?',
        'a' => [
            'all' => 'Limpiar funciona en todas las ciudades del mundo',
            'none' => 'Nada: un solo estudio no vale',
            'there' => 'En lugares como esos, limpiar ayudó',
        ],
        'why' => [
            'all' => 'Otras ciudades tienen otras leyes, otro empleo y otras calles. Cuidado al generalizar.',
            'none' => 'No es la última palabra, pero es una buena prueba. ¿Qué muestra?',
            'there' => 'Sí. Eso es lo que apoyan los datos, ni más ni menos.',
        ],
    ],
    'cost' => [
        'title' => '¿Quién paga una farola rota?',
        'say' => 'A la ciudad le cuesta :lamp cambiarla. Pero la calle está a oscuras: la gente la evita y las tiendas venden menos.',
        'q' => '¿Cómo llaman los economistas a ese segundo coste?',
        'a' => [
            'fixed' => 'Un coste fijo',
            'external' => 'Un coste externo',
            'sunk' => 'Un coste hundido',
        ],
        'why' => [
            'fixed' => 'Un coste fijo no cambia con lo que produce una empresa. Este recae en otras personas.',
            'external' => 'Sí. No lo paga quien rompe la farola, sino otras personas.',
            'sunk' => 'Un coste hundido ya está pagado y no se recupera. Este recae en otras personas.',
        ],
        'term' => 'Externalidad negativa',
        'term_is' => 'Un coste de una acción que recae en otros y que no paga quien lo causa.',
    ],
    'card' => [
        'title' => 'Lo que te llevas',
        'lines' => ['Si dos cosas pasan a la vez, busca una tercera.', 'El azar y un grupo de control ayudan a encontrar la causa.', 'El coste real incluye lo que pagan los demás.'],
    ],
    'alt' => [
        'metro' => 'Una persona limpia los grafitis de un tren del metro.',
        'plot0' => 'Un terreno vacío entre dos casas, lleno de basura.',
        'plot1' => 'El mismo terreno con césped, árboles y una valla baja. Una mujer y un niño lo disfrutan.',
        'broken' => 'Una pared con grafitis, una farola rota y un banco roto.',
        'fixed' => 'La misma calle, limpia y reparada.',
    ],
];
