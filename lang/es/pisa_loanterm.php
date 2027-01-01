<?php

// FinHero Task 27, «Longer loan, more interest» (App\Services\Finhero\Pisa\LoanTerms). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Más plazo, más intereses',
    'intro' => 'Un préstamo a más meses tiene una cuota más pequeña, pero pagas intereses durante más tiempo, así que en total cuesta más. Mira el coste total antes de elegir y antes de cambiarte a otro préstamo.',
    'help' => [
        'Total devuelto = cuota × número de meses. Intereses = total devuelto − lo que te prestaron.',
        'Ejemplo con una TAE del 8 % y 1.000 Ƶ: a 6 meses, 170,44 Ƶ al mes × 6 = 1.022,64 Ƶ, o sea, 22,64 Ƶ de intereses; a 12 meses, 86,86 Ƶ al mes × 12 = 1.042,32 Ƶ, o sea, 42,32 Ƶ de intereses.',
        'Una cuota más pequeña no es un préstamo más barato: compara el coste total y la TAE, no la cuota.',
        'Para cambiarte a un préstamo más barato, suma todos sus costes (los intereses y las comisiones) y compáralos con lo que pagarías si te quedas.',
        'Antes de cambiarte, lee tu contrato: devolver un préstamo antes de tiempo puede tener una comisión (la comisión por cancelación anticipada).',
        'En la vida real: elige el plazo más corto con una cuota que puedas pagar cada mes sin problemas.',
    ],
    'questions' => [
        [
            'text' => 'Lucas pide un préstamo de 2.700 Ƶ para un equipo de música. El banco se lo ofrece a 12 o a 24 meses, con la misma TAE del 8 %. ¿Qué cuota mensual es más pequeña y por qué?',
            'options' => ['A 24 meses: 121,77 Ƶ, porque el préstamo se reparte en más meses', 'A 12 meses: 234,52 Ƶ, porque el préstamo es más corto', 'A 24 meses: 121,77 Ƶ, porque el banco cobra menos intereses en los préstamos largos', 'Son iguales, porque la TAE es la misma'],
            'why' => 'Los mismos 2.700 Ƶ se devuelven en 24 cuotas en vez de 12, así que cada una es más pequeña: 121,77 Ƶ frente a 234,52 Ƶ. La TAE es la misma: el banco no cobra menos intereses.',
            'alt' => 'Oferta de préstamo de 2.700 Ƶ con una TAE del 8 %. A 12 meses: 234,52 Ƶ al mes y 2.814,24 Ƶ devueltos en total. A 24 meses: 121,77 Ƶ al mes y 2.922,48 Ƶ devueltos en total.',
        ],
        [
            'text' => '¿Cuántos intereses paga Lucas en total si elige 24 meses?',
            'options' => ['222,48 Ƶ de intereses', '2.922,48 Ƶ de intereses', '432,00 Ƶ de intereses', '216,00 Ƶ de intereses'],
            'why' => '121,77 Ƶ × 24 = 2.922,48 Ƶ devueltos en total. Menos los 2.700 Ƶ que le prestaron: 222,48 Ƶ de intereses. Es menos que el 8 % de 2.700 Ƶ durante 2 años (432 Ƶ), porque cada mes debe un poco menos.',
            'alt' => 'Oferta de préstamo de 2.700 Ƶ con una TAE del 8 %. A 12 meses: 234,52 Ƶ al mes y 2.814,24 Ƶ devueltos en total. A 24 meses: 121,77 Ƶ al mes y 2.922,48 Ƶ devueltos en total.',
        ],
        [
            'text' => 'Lucas puede pagar como mucho 250 Ƶ al mes. ¿Qué plazo le conviene más?',
            'options' => ['12 meses: cabe en sus 250 Ƶ y cuesta 108,24 Ƶ menos de intereses', '24 meses: cabe en sus 250 Ƶ y cuesta 108,24 Ƶ menos de intereses', '12 meses: cabe en sus 250 Ƶ y cuesta 112,75 Ƶ menos de intereses', '24 meses: una cuota más pequeña siempre sale más barata al final'],
            'why' => 'A 12 meses: 2.814,24 Ƶ − 2.700 Ƶ = 114,24 Ƶ de intereses. A 24 meses: 222,48 Ƶ. Las dos cuotas caben en sus 250 Ƶ, pero a 12 meses cuesta 222,48 Ƶ − 114,24 Ƶ = 108,24 Ƶ menos. (112,75 Ƶ es solo la diferencia entre las cuotas).',
            'alt' => 'Oferta de préstamo de 2.700 Ƶ con una TAE del 8 %. A 12 meses: 234,52 Ƶ al mes y 2.814,24 Ƶ devueltos en total. A 24 meses: 121,77 Ƶ al mes y 2.922,48 Ƶ devueltos en total.',
        ],
        [
            'text' => 'Ana aún debe 5.000 Ƶ de un préstamo al 11 % anual y le quedan 2 años para pagarlo. Otro banco le ofrece un 7 % anual, con una comisión de apertura de 250 Ƶ que se paga una sola vez. Contando los intereses de forma sencilla, como en la imagen (cada año, el tipo × 5.000 Ƶ), ¿cuánto se ahorra si se cambia?',
            'options' => ['Se ahorra 150 Ƶ', 'Se ahorra 400 Ƶ', 'Se ahorra 200 Ƶ', 'Nada: cambiarse le cuesta 50 Ƶ más'],
            'why' => 'Si se queda: el 11 % de 5.000 Ƶ son 550 Ƶ al año, 1.100 Ƶ en 2 años. Si se cambia: el 7 % de 5.000 Ƶ son 350 Ƶ al año, 700 Ƶ en 2 años, más los 250 Ƶ de comisión: 950 Ƶ. Se ahorra 1.100 Ƶ − 950 Ƶ = 150 Ƶ, mucho menos de lo que hacen pensar los 4 puntos porcentuales de diferencia.',
            'alt' => 'Ana aún debe 5.000 Ƶ y le quedan 2 años. Su banco: 11 % de interés al año, sin comisión. Otro banco: 7 % al año y una comisión de 250 Ƶ, una sola vez. Cuenta sencilla: cada año, tipo × 5.000 Ƶ.',
        ],
        [
            'text' => 'Antes de cambiarse, ¿qué más debería comprobar Ana?',
            'options' => ['Si su banco cobra una comisión por devolver el préstamo antes de tiempo', 'Nada más: un tipo de interés más bajo siempre ahorra dinero', 'Solo que la nueva cuota sea más pequeña', 'Si el nuevo banco le hace un regalo al firmar'],
            'why' => 'Para cambiarse tiene que devolver antes de tiempo el préstamo antiguo, y muchos contratos cobran una comisión por eso. Una comisión escondida puede comerse el ahorro: hay que comparar el coste total de quedarse y de cambiarse, con todas las comisiones.',
            'alt' => 'Ana aún debe 5.000 Ƶ y le quedan 2 años. Su banco: 11 % de interés al año, sin comisión. Otro banco: 7 % al año y una comisión de 250 Ƶ, una sola vez. Cuenta sencilla: cada año, tipo × 5.000 Ƶ.',
        ],
        [
            'text' => 'Ana lee su contrato: devolver el préstamo antes de tiempo cuesta el 1 % de lo que aún debe. Contando también esta comisión, ¿cuánto se ahorra si se cambia?',
            'options' => ['Se ahorra 100,00 Ƶ', 'Se ahorra 150,00 Ƶ', 'Se ahorra 200,00 Ƶ', 'Se ahorra 148,50 Ƶ'],
            'why' => 'El 1 % de los 5.000 Ƶ que aún debe son 50 Ƶ. El ahorro era de 150 Ƶ: 150 Ƶ − 50 Ƶ = 100 Ƶ. Cambiarse sigue compensando, pero menos. (148,50 Ƶ sale de calcular el 1 % de otra cantidad).',
            'alt' => 'Parte del contrato de préstamo de Ana: «9. Reembolso anticipado. Comisión: 1 % del capital pendiente».',
        ],
    ],
];
