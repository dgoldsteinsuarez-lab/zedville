<?php

// FinHero Task 19, «Which is cheaper?» (App\Services\Finhero\Pisa\ComparePrices): the price of one kilo, litre or item. The
// answers don't say the end price, that's the student's work (Daniel, 2026-12-22). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => '¿Cuál sale más barato?',
    'intro' => 'En la tienda, lo mismo se vende en tamaños y paquetes distintos. Para saber qué sale más barato, compara el precio de la misma cantidad: un kilo, un litro o una unidad.',
    'help' => [
        'Compara la misma cantidad: el precio de un kilo, de un litro o de una unidad.',
        'Divide el precio entre la cantidad: 2,25 Ƶ ÷ 1,5 litros = 1,50 Ƶ el litro.',
        'Gramos y kilos: 1.000 g = 1 kg, así que 500 g son medio kilo. Multiplica su precio por 2 y tendrás el precio del kilo.',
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
            'options' => ['Una bolsa de 2 kg', 'Dos bolsas de 1 kg', 'Cuestan lo mismo', 'Una bolsa de 1 kg'],
            'why' => 'Dos bolsas de 1 kg cuestan 2 × 2,00 Ƶ = 4,00 Ƶ, más que los 3,60 Ƶ de la bolsa de 2 kg.',
            'alt' => 'Una bolsa de 1 kg de manzanas por 2,00 Ƶ y una bolsa de 2 kg por 3,60 Ƶ.',
        ],
        [
            'text' => 'Yogures: un pack de 4 cuesta 2,00 Ƶ y uno de 6, 2,70 Ƶ. ¿Cuál sale más barato por yogur?',
            'options' => ['El pack de 6', 'El pack de 4', 'Dos packs de 4', 'Los dos cuestan lo mismo por yogur'],
            'why' => '2,00 Ƶ ÷ 4 = 0,50 Ƶ cada yogur, y 2,70 Ƶ ÷ 6 = 0,45 Ƶ cada yogur. El pack de 6 cuesta más en total, pero cada yogur sale más barato.',
            'alt' => 'Un pack de 4 yogures por 2,00 Ƶ y un pack de 6 yogures por 2,70 Ƶ.',
        ],
        [
            'text' => '¿Qué zumo sale más barato por litro?',
            'options' => ['El brik de 1 litro', 'La botella de 1,5 litros', 'Cuestan lo mismo por litro', 'La botella, pero solo si compras dos'],
            'why' => '2,25 Ƶ ÷ 1,5 litros = 1,50 Ƶ el litro, más que los 1,40 Ƶ del brik. Lo más grande no siempre sale más barato.',
            'alt' => 'Una botella de zumo de 1,5 litros por 2,25 Ƶ y un brik de 1 litro por 1,40 Ƶ.',
        ],
        [
            'text' => '¿Qué bolsa de arroz sale más barata por kilo y cuánto menos cuesta?',
            'options' => ['La bolsa de 2 kg: 0,20 Ƶ menos por kilo', 'La bolsa de 2 kg: 3,20 Ƶ menos por kilo', 'La bolsa de 500 g: 0,20 Ƶ menos por kilo', 'La bolsa de 500 g: 3,20 Ƶ menos por kilo'],
            'why' => '500 g son medio kilo, así que el kilo cuesta 1,20 Ƶ × 2 = 2,40 Ƶ. En la bolsa grande, 4,40 Ƶ ÷ 2 kg = 2,20 Ƶ el kilo: 0,20 Ƶ menos.',
            'alt' => 'Una bolsa de arroz de 500 g por 1,20 Ƶ y una de 2 kg por 4,40 Ƶ.',
        ],
    ],
];
