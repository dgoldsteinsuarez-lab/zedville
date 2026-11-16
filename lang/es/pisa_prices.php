<?php

// FinHero Task 19, «Which is cheaper?» (App\Services\Finhero\Pisa\ComparePrices). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => '¿Cuál sale más barato?',
    'intro' => 'En la tienda, lo mismo se vende en tamaños y paquetes distintos. Para saber qué sale más barato, compara el precio de la misma cantidad: un kilo, un litro o una unidad.',
    'help' => [
        'Compara la misma cantidad: el precio de un kilo, de un litro o de una unidad.',
        'Divide el precio entre la cantidad: 2,25 Ƶ ÷ 1,5 litros = 1,50 Ƶ el litro.',
        'Gramos y kilos: 1.000 g = 1 kg, así que 500 g son medio kilo. Multiplica su precio por 2 y tendrás el precio del kilo.',
        'Billetes, abonos y cuotas: calcula cuánto te cuesta cada opción durante el tiempo que de verdad la vas a usar y compara los totales.',
        'Lo más barato por kilo no siempre es la mejor compra: compra solo lo que vayas a usar.',
        'En la tienda, el precio por kilo o por litro aparece en la etiqueta del estante, debajo del precio.',
    ],
    // the step by step before the questions (finhero/quiz/prices), for question 3 of the final exam
    'steps_title' => 'Paso a paso',
    'steps' => [
        'Mira el precio y la cantidad de cada opción.',
        'Pon las cantidades en la misma unidad: 500 g = 0,5 kg.',
        'Divide el precio entre la cantidad: es el precio de uno.',
        'Compara: el número más pequeño es el más barato.',
    ],
    'formula' => ['price' => 'precio', 'amount' => 'cantidad', 'one' => 'cada lápiz'],
    'example' => ['price' => '2,00 Ƶ', 'amount' => '8 lápices', 'one' => '0,25 Ƶ'],
    'questions' => [
        [
            'text' => 'Mia necesita 2 kg de manzanas. ¿Qué le sale más barato?',
            'options' => ['Una bolsa de 2 kg: 3,60 Ƶ', 'Dos bolsas de 1 kg: 4,00 Ƶ', 'Cuestan lo mismo', 'Dos bolsas de 1 kg: 2,00 Ƶ'],
            'why' => 'Dos bolsas de 1 kg cuestan 2 × 2,00 Ƶ = 4,00 Ƶ, más que los 3,60 Ƶ de la bolsa de 2 kg.',
            'alt' => 'Una bolsa de 1 kg de manzanas por 2,00 Ƶ y una bolsa de 2 kg por 3,60 Ƶ.',
        ],
        [
            'text' => 'Yogures: un pack de 4 cuesta 2,00 Ƶ y uno de 6, 2,70 Ƶ. ¿Cuál sale más barato por yogur?',
            'options' => ['El pack de 6: 0,45 Ƶ cada yogur', 'El pack de 4: 0,50 Ƶ cada yogur', 'El pack de 4, porque cuesta menos', 'Los dos cuestan lo mismo por yogur'],
            'why' => '2,00 Ƶ ÷ 4 = 0,50 Ƶ cada yogur, y 2,70 Ƶ ÷ 6 = 0,45 Ƶ cada yogur. El pack de 6 cuesta más en total, pero cada yogur sale más barato.',
            'alt' => 'Un pack de 4 yogures por 2,00 Ƶ y un pack de 6 yogures por 2,70 Ƶ.',
        ],
        [
            'text' => '¿Qué zumo sale más barato por litro?',
            'options' => ['El brik de 1 litro: 1,40 Ƶ el litro', 'La botella de 1,5 litros: 1,50 Ƶ el litro', 'La botella de 1,5 litros, porque es más grande', 'Cuestan lo mismo por litro'],
            'why' => '2,25 Ƶ ÷ 1,5 litros = 1,50 Ƶ el litro, más que los 1,40 Ƶ del brik. Lo más grande no siempre sale más barato.',
            'alt' => 'Una botella de zumo de 1,5 litros por 2,25 Ƶ y un brik de 1 litro por 1,40 Ƶ.',
        ],
        [
            'text' => 'Omar va en autobús 7 veces este mes. ¿Qué billete le sale más barato?',
            'options' => ['Billetes sencillos: 17,50 Ƶ en total', 'El bono de 10 viajes: 21,00 Ƶ', 'El abono mensual: 45,00 Ƶ', 'Todos cuestan lo mismo'],
            'why' => '7 × 2,50 Ƶ = 17,50 Ƶ, menos que el bono de 10 viajes (21,00 Ƶ) y que el abono mensual (45,00 Ƶ).',
            'alt' => 'Autobuses de Zedville: el billete sencillo cuesta 2,50 Ƶ, el bono de 10 viajes 21,00 Ƶ y el abono mensual 45,00 Ƶ.',
        ],
        [
            'text' => '¿Cuánto cuesta el kilo de arroz en cada bolsa?',
            'options' => ['Bolsa de 500 g: 2,40 Ƶ el kilo; bolsa de 2 kg: 2,20 Ƶ el kilo', 'Bolsa de 500 g: 0,60 Ƶ el kilo; bolsa de 2 kg: 2,20 Ƶ el kilo', 'Bolsa de 500 g: 1,20 Ƶ el kilo; bolsa de 2 kg: 4,40 Ƶ el kilo', 'Bolsa de 500 g: 2,40 Ƶ el kilo; bolsa de 2 kg: 8,80 Ƶ el kilo'],
            'why' => '500 g son medio kilo, así que el kilo cuesta 1,20 Ƶ × 2 = 2,40 Ƶ. En la bolsa grande, 4,40 Ƶ ÷ 2 kg = 2,20 Ƶ el kilo.',
            'alt' => 'Una bolsa de arroz de 500 g por 1,20 Ƶ y una de 2 kg por 4,40 Ƶ.',
        ],
        [
            'text' => 'Fresas: una tarrina de 250 g cuesta 1,50 Ƶ y una caja de 1 kg, 4,00 Ƶ. Leo solo necesita 250 g para un pastel, y las fresas se estropean en dos días. ¿Qué le conviene comprar?',
            'options' => ['La tarrina de 250 g: 1,50 Ƶ', 'La caja de 1 kg, porque el kilo sale más barato', 'Cuatro tarrinas de 250 g', 'La caja de 1 kg, y tirar lo que no use'],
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
