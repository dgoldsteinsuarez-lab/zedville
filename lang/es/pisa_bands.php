<?php

// FinHero Task 28, «Income tax in bands» (App\Services\Finhero\Pisa\TaxBands). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'El impuesto sobre la renta por tramos',
    'intro' => 'En el nivel Intermedio, el impuesto joven de Zedville es un impuesto sencillo, con un solo tipo igual para todos. Los adultos pagan el impuesto sobre la renta por tramos: la primera parte de los ingresos está libre de impuestos, y cada tipo se aplica solo a la parte de los ingresos que cae dentro de su tramo.',
    'help' => [
        'Parte libre de impuestos: los primeros 12.000 Ƶ de los ingresos de cada persona no pagan impuestos, aunque gane más.',
        'Divide los ingresos en tramos y aplica cada tipo solo a la parte que cae dentro de su tramo.',
        'Ejemplo, 45.000 Ƶ: nada por los primeros 12.000 Ƶ; el 20 % de 28.000 Ƶ = 5.600 Ƶ; el 35 % de los últimos 5.000 Ƶ = 1.750 Ƶ. Impuesto: 7.350 Ƶ.',
        'El tipo medio es todo el impuesto ÷ todos los ingresos: 7.350 Ƶ ÷ 45.000 Ƶ ≈ 16 %. Siempre es más bajo que el tipo más alto que pagas.',
        'Una subida de sueldo solo paga el tipo del tramo en el que cae, así que siempre te quedas con una parte: cobrar más nunca hace que te quede menos dinero.',
        'En la vida real: lo que te retienen de la nómina es un pago por adelantado. La declaración calcula el impuesto de verdad: te devuelve lo que pagaste de más o te pide lo que falta. En España, el IRPF también se calcula por tramos.',
    ],
    'questions' => [
        [
            'text' => 'Leo gana 12.500 Ƶ este año. ¿Sobre qué parte de sus ingresos paga el impuesto sobre la renta?',
            'options' => ['Solo sobre 500 Ƶ: los primeros 12.000 Ƶ están libres de impuestos', 'Sobre los 12.500 Ƶ, porque gana más de 12.000 Ƶ', 'Sobre nada: sus ingresos son pequeños', 'Sobre 12.000 Ƶ'],
            'why' => 'Los primeros 12.000 Ƶ de cada persona están libres de impuestos, aunque gane más. Leo solo paga por 12.500 Ƶ − 12.000 Ƶ = 500 Ƶ, al 20 %: 100 Ƶ.',
            'alt' => 'Impuesto sobre la renta de los adultos en Zedville, en tres tramos: hasta 12.000 Ƶ, el 0 % (libre de impuestos); de 12.000 Ƶ a 40.000 Ƶ, el 20 %; más de 40.000 Ƶ, el 35 %.',
        ],
        [
            'text' => 'Mia gana 20.000 Ƶ este año. ¿Cuánto paga de impuesto sobre la renta?',
            'options' => ['Paga 1.600 Ƶ', 'Paga 4.000 Ƶ', 'Paga 8.000 Ƶ', 'Paga 2.400 Ƶ'],
            'why' => 'Los primeros 12.000 Ƶ están libres de impuestos. Los otros 20.000 Ƶ − 12.000 Ƶ = 8.000 Ƶ están en el tramo del 20 %: el 20 % de 8.000 Ƶ = 1.600 Ƶ.',
            'alt' => 'Impuesto sobre la renta de los adultos en Zedville, en tres tramos: hasta 12.000 Ƶ, el 0 % (libre de impuestos); de 12.000 Ƶ a 40.000 Ƶ, el 20 %; más de 40.000 Ƶ, el 35 %.',
        ],
        [
            'text' => 'Sara ganó 32.000 Ƶ este año. Durante el año le retuvieron 5.000 Ƶ de la nómina para Hacienda. ¿Qué dice su declaración?',
            'options' => ['Su impuesto es de 4.000 Ƶ, así que le devuelven 1.000 Ƶ', 'Su impuesto es de 6.400 Ƶ, así que paga 1.400 Ƶ más', 'Su impuesto es de 5.000 Ƶ: lo retenido es su impuesto', 'Su impuesto es de 4.000 Ƶ, así que paga 4.000 Ƶ más'],
            'why' => 'Su impuesto: 32.000 Ƶ − 12.000 Ƶ = 20.000 Ƶ en el tramo del 20 %, o sea, el 20 % de 20.000 Ƶ = 4.000 Ƶ. Ya pagó 5.000 Ƶ por adelantado, así que Hacienda le devuelve 5.000 Ƶ − 4.000 Ƶ = 1.000 Ƶ.',
            'alt' => 'Declaración de Sara (Hacienda): ingresos, 32.000 Ƶ; retenido durante el año, 5.000 Ƶ; el impuesto y lo que sale a devolver o a pagar, por calcular.',
        ],
        [
            'text' => 'Omar gana 60.000 Ƶ este año. ¿Cuánto paga de impuesto sobre la renta?',
            'options' => ['Paga 12.600 Ƶ', 'Paga 21.000 Ƶ', 'Paga 16.800 Ƶ', 'Paga 5.600 Ƶ'],
            'why' => 'Nada por los primeros 12.000 Ƶ. De 12.000 Ƶ a 40.000 Ƶ hay 28.000 Ƶ al 20 %: 5.600 Ƶ. Por encima de 40.000 Ƶ hay 20.000 Ƶ al 35 %: 7.000 Ƶ. En total: 5.600 Ƶ + 7.000 Ƶ = 12.600 Ƶ.',
            'alt' => 'Impuesto sobre la renta de los adultos en Zedville, en tres tramos: hasta 12.000 Ƶ, el 0 % (libre de impuestos); de 12.000 Ƶ a 40.000 Ƶ, el 20 %; más de 40.000 Ƶ, el 35 %.',
        ],
        [
            'text' => '¿Cuál es el tipo medio de Omar: todo su impuesto ÷ todos sus ingresos?',
            'options' => ['21 %', '35 %', '27,5 %', '20 %'],
            'why' => '12.600 Ƶ ÷ 60.000 Ƶ = 0,21, es decir, el 21 %. Es mucho más bajo que su tipo más alto, el 35 %, porque sus primeros 40.000 Ƶ pagan el 0 % y el 20 %.',
            'alt' => 'Impuesto sobre la renta de los adultos en Zedville, en tres tramos: hasta 12.000 Ƶ, el 0 % (libre de impuestos); de 12.000 Ƶ a 40.000 Ƶ, el 20 %; más de 40.000 Ƶ, el 35 %.',
        ],
        [
            'text' => 'A Omar le suben el sueldo 2.000 Ƶ al año. ¿Cuánto impuesto más paga?',
            'options' => ['700 Ƶ más', '420 Ƶ más', '400 Ƶ más', 'Ahora todos sus ingresos pagan el 35 %'],
            'why' => 'Los 2.000 Ƶ de más están todos por encima de 40.000 Ƶ, en el tramo del 35 %: el 35 % de 2.000 Ƶ = 700 Ƶ. El resto de sus ingresos paga lo mismo que antes. Se queda con 1.300 Ƶ de la subida: cobrar más nunca hace que te quede menos dinero.',
            'alt' => 'Impuesto sobre la renta de los adultos en Zedville, en tres tramos: hasta 12.000 Ƶ, el 0 % (libre de impuestos); de 12.000 Ƶ a 40.000 Ƶ, el 20 %; más de 40.000 Ƶ, el 35 %.',
        ],
    ],
];
