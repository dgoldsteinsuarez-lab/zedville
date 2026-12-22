<?php

// FinHero Task 32, «Which is cheaper? 2» (App\Services\Finhero\Pisa\ComparePasses): tickets, memberships and
// big packs, by how much they are really used. Each question's right option comes first: the page mixes them
// for each student. 'alt' describes its picture.
return [
    'title' => '¿Cuál sale más barato? 2',
    'intro' => 'Billetes, abonos, cuotas y paquetes grandes: lo que sale más barato depende de cuánto lo vas a usar de verdad.',
    'help' => [
        'Billetes, abonos y cuotas: calcula cuánto te cuesta cada opción durante el tiempo que de verdad la vas a usar y compara los totales.',
        '¿Cuándo compensa un abono? Divide su precio entre el de un billete: 45,00 Ƶ ÷ 2,50 Ƶ = 18 viajes. Si haces más de 18 viajes al mes, el abono sale más barato.',
        'Lo más barato por kilo no siempre es la mejor compra: compra solo lo que vayas a usar.',
    ],
    // the step by step before the questions (finhero/quiz/passes)
    'steps_title' => 'Paso a paso',
    'steps' => [
        'Piensa cuántas veces, o durante cuánto tiempo, lo vas a usar de verdad.',
        'Calcula cuánto cuesta cada opción para ese tiempo.',
        'Compara los totales: el más pequeño es el más barato.',
    ],
    'formula' => ['price' => 'una entrada', 'amount' => 'veces que vas', 'one' => 'en total'],
    'example' => ['price' => '8,00 Ƶ', 'amount' => '3 películas', 'one' => '24,00 Ƶ'],
    'questions' => [
        [
            'text' => 'Omar va en autobús 7 veces este mes. ¿Qué billete le sale más barato?',
            'options' => ['Billetes sencillos', 'El bono de 10 viajes', 'El abono mensual', 'Todos cuestan lo mismo'],
            'why' => '7 × 2,50 Ƶ = 17,50 Ƶ, menos que el bono de 10 viajes (21,00 Ƶ) y que el abono mensual (45,00 Ƶ).',
            'alt' => 'Autobuses de Zedville: el billete sencillo cuesta 2,50 Ƶ, el bono de 10 viajes 21,00 Ƶ y el abono mensual 45,00 Ƶ.',
        ],
        [
            'text' => 'Fresas: una tarrina de 250 g cuesta 1,50 Ƶ y una caja de 1 kg, 4,00 Ƶ. Leo solo necesita 250 g para un pastel, y las fresas se estropean en dos días. ¿Qué le conviene comprar?',
            'options' => ['La tarrina de 250 g', 'La caja de 1 kg, porque el kilo sale más barato', 'Cuatro tarrinas de 250 g', 'La caja de 1 kg, y tirar lo que no use'],
            'why' => 'La caja sale más barata por kilo (4,00 Ƶ frente a 6,00 Ƶ), pero Leo pagaría 4,00 Ƶ y tiraría 750 g. Con la tarrina de 1,50 Ƶ tiene justo lo que necesita.',
            'alt' => 'Una tarrina de fresas de 250 g por 1,50 Ƶ y una caja de 1 kg por 4,00 Ƶ.',
        ],
        [
            'text' => 'El gimnasio ZedFit cuesta 30,00 Ƶ al mes o 300,00 Ƶ al año, pagados de una vez. Tom irá 8 meses y después se mudará a otra ciudad. ¿Qué le sale más barato y cuánto se ahorra?',
            'options' => ['Pagar cada mes: se ahorra 60,00 Ƶ', 'La cuota anual: se ahorra 60,00 Ƶ', 'Pagar cada mes: se ahorra 300,00 Ƶ', 'Cuestan lo mismo'],
            'why' => '8 meses × 30,00 Ƶ = 240,00 Ƶ. La cuota anual cuesta 300,00 Ƶ aunque solo vaya 8 meses: 300,00 Ƶ − 240,00 Ƶ = 60,00 Ƶ. La cuota anual solo compensa si va más de 10 meses.',
            'alt' => 'Gimnasio ZedFit: 30,00 Ƶ al mes o 300,00 Ƶ al año.',
        ],
    ],
];
