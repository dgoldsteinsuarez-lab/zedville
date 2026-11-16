<?php

// FinHero Task 24, «Read your bank statement» (App\Services\Finhero\Pisa\ReadTheStatement). Each question's
// right option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Lee tu extracto bancario',
    'intro' => 'Tu extracto bancario recoge todo el dinero que ha entrado en tu cuenta, todo el que ha salido y cuánto te queda. Léelo cada mes: te dice en qué se va tu dinero y cuánto pagas en comisiones.',
    'help' => [
        'El saldo es el dinero que hay en la cuenta. Saldo inicial + ingresos − cargos = saldo final.',
        'Ingresos: el sueldo, los intereses y el dinero que te envían. Cargos: los pagos, las transferencias y las comisiones.',
        'Una comisión suele ir en una línea aparte, justo después de la operación por la que se cobra. Busca todas las líneas de comisión y súmalas: 3 comisiones de 2,00 Ƶ = 6,00 Ƶ.',
        'Para saber el saldo después de nuevos movimientos, parte del último saldo: 500,00 Ƶ + 200,00 Ƶ de ingreso − 50,00 Ƶ de cargo − 1,00 Ƶ de comisión = 649,00 Ƶ.',
        'Si pagas una comisión por cada transferencia, hacer menos transferencias pero más grandes sale más barato: una comisión al mes en vez de cuatro.',
        'Revisa tu extracto cada mes: verás cuánto te cuesta cada servicio y detectarás cualquier pago que no hayas hecho. Las comisiones de tu banco están en su web y en sus oficinas.',
    ],
    'questions' => [
        [
            'text' => 'Este es el extracto de Sara del mes de marzo. ¿Cuánto dinero tiene en su cuenta al final del mes?',
            'options' => ['Tiene 2.447,20 Ƶ', 'Tiene 1.150,40 Ƶ', 'Tiene 2.562,80 Ƶ', 'Tiene 2,80 Ƶ'],
            'why' => 'El saldo final, abajo, es el dinero que hay en la cuenta al terminar el mes: 2.447,20 Ƶ. 1.150,40 Ƶ era el saldo inicial, al empezar, y 2.562,80 Ƶ es todo el dinero que ha entrado.',
            'alt' => 'Extracto de Universal Bank de marzo, cuenta corriente de Sara. Saldo inicial: 1.150,40 Ƶ. Los días 4, 11, 18 y 25 de marzo: un ingreso de 640,00 Ƶ de sueldo y dos cargos, una transferencia de 90,00 Ƶ a Tom y una comisión de 1,50 Ƶ. El 15 de marzo, un cargo de 900,00 Ƶ de alquiler; el 31 de marzo, un ingreso de 2,80 Ƶ de intereses. Total de ingresos: 2.562,80 Ƶ; total de cargos: 1.266,00 Ƶ. Saldo final: 2.447,20 Ƶ.',
        ],
        [
            'text' => 'Cada semana, Sara envía 90,00 Ƶ a su hermano Tom, y su banco le cobra una comisión por cada transferencia. ¿Cuánto pagó en comisiones por transferencia en marzo?',
            'options' => ['6,00 Ƶ en comisiones', '1,50 Ƶ en comisiones', '4,50 Ƶ en comisiones', '360,00 Ƶ en comisiones'],
            'why' => 'Hay 4 líneas de «Comisión por transferencia» de 1,50 Ƶ: 4 × 1,50 Ƶ = 6,00 Ƶ. 360,00 Ƶ es el dinero que envió a Tom (4 × 90,00 Ƶ), no las comisiones.',
            'alt' => 'Extracto de Universal Bank de marzo, cuenta corriente de Sara. Saldo inicial: 1.150,40 Ƶ. Los días 4, 11, 18 y 25 de marzo: un ingreso de 640,00 Ƶ de sueldo y dos cargos, una transferencia de 90,00 Ƶ a Tom y una comisión de 1,50 Ƶ. El 15 de marzo, un cargo de 900,00 Ƶ de alquiler; el 31 de marzo, un ingreso de 2,80 Ƶ de intereses. Total de ingresos: 2.562,80 Ƶ; total de cargos: 1.266,00 Ƶ. Saldo final: 2.447,20 Ƶ.',
        ],
        [
            'text' => '¿Qué significa la línea «Intereses» del 31 de marzo?',
            'options' => ['El banco le pagó a Sara 2,80 Ƶ por el dinero que tiene en la cuenta', 'El banco le cobró a Sara una comisión de 2,80 Ƶ', 'Sara pagó 2,80 Ƶ de intereses de un préstamo', 'Tom le devolvió 2,80 Ƶ a Sara'],
            'why' => 'Los 2,80 Ƶ están en la columna «Ingresos»: entraron en la cuenta de Sara. Los intereses son lo que el banco te paga por tener tu dinero en él. Con un préstamo es al revés: los intereses los pagas tú.',
            'alt' => 'Las últimas líneas del extracto de Sara: el 25 de marzo, una transferencia de 90,00 Ƶ a Tom y una comisión de 1,50 Ƶ, en la columna «Cargos»; el 31 de marzo, 2,80 Ƶ de intereses, en la columna «Ingresos».',
        ],
        [
            'text' => 'A Sara le pagan el sueldo cada semana. ¿Cuánto cobró de sueldo en marzo?',
            'options' => ['2.560,00 Ƶ de sueldo', '640,00 Ƶ de sueldo', '2.562,80 Ƶ de sueldo', '2.447,20 Ƶ de sueldo'],
            'why' => 'Hay 4 líneas de «Sueldo» de 640,00 Ƶ: 4 × 640,00 Ƶ = 2.560,00 Ƶ. El total de la columna «Ingresos», 2.562,80 Ƶ, incluye también los 2,80 Ƶ de intereses.',
            'alt' => 'Extracto de Universal Bank de marzo, cuenta corriente de Sara. Saldo inicial: 1.150,40 Ƶ. Los días 4, 11, 18 y 25 de marzo: un ingreso de 640,00 Ƶ de sueldo y dos cargos, una transferencia de 90,00 Ƶ a Tom y una comisión de 1,50 Ƶ. El 15 de marzo, un cargo de 900,00 Ƶ de alquiler; el 31 de marzo, un ingreso de 2,80 Ƶ de intereses. Total de ingresos: 2.562,80 Ƶ; total de cargos: 1.266,00 Ƶ. Saldo final: 2.447,20 Ƶ.',
        ],
        [
            'text' => 'El 1 de abril, Sara cobra su sueldo de 640,00 Ƶ y envía a Tom los 90,00 Ƶ de siempre. No hace ningún otro pago. ¿Cuánto dinero tiene en su cuenta al final del 1 de abril? Recuerda lo que cuesta cada transferencia.',
            'options' => ['Tiene 2.995,70 Ƶ', 'Tiene 2.997,20 Ƶ', 'Tiene 2.355,70 Ƶ', 'Tiene 3.177,20 Ƶ'],
            'why' => 'Parte del saldo final de marzo: 2.447,20 Ƶ + 640,00 Ƶ − 90,00 Ƶ − 1,50 Ƶ (la comisión de la transferencia) = 2.995,70 Ƶ, su nuevo saldo. Sin la comisión te saldría 2.997,20 Ƶ.',
            'alt' => 'Extracto de Universal Bank de marzo, cuenta corriente de Sara. Saldo inicial: 1.150,40 Ƶ. Los días 4, 11, 18 y 25 de marzo: un ingreso de 640,00 Ƶ de sueldo y dos cargos, una transferencia de 90,00 Ƶ a Tom y una comisión de 1,50 Ƶ. El 15 de marzo, un cargo de 900,00 Ƶ de alquiler; el 31 de marzo, un ingreso de 2,80 Ƶ de intereses. Total de ingresos: 2.562,80 Ƶ; total de cargos: 1.266,00 Ƶ. Saldo final: 2.447,20 Ƶ.',
        ],
        [
            'text' => 'Sara envía a Tom 90,00 Ƶ cuatro veces al mes, como en marzo. Quiere pagar mucho menos en comisiones y seguir enviándole 360,00 Ƶ al mes. ¿Qué debería hacer y cuánto se ahorraría en un año?',
            'options' => ['Enviar 360,00 Ƶ una vez al mes: se ahorra 54,00 Ƶ al año', 'Enviar 360,00 Ƶ una vez al mes: se ahorra 72,00 Ƶ al año', 'Enviar 45,00 Ƶ dos veces por semana: se ahorra 54,00 Ƶ al año', 'Enviar 360,00 Ƶ una vez al mes: se ahorra 4,50 Ƶ al año'],
            'why' => 'Según las comisiones de su cuenta, cada transferencia cuesta 1,50 Ƶ, sea cual sea el importe. Ahora paga 4 comisiones al mes: 6,00 Ƶ. Si envía el dinero una vez al mes, paga 1: 1,50 Ƶ. Se ahorra 4,50 Ƶ al mes × 12 = 54,00 Ƶ al año. Dos veces por semana serían más comisiones, no menos.',
            'alt' => 'Universal Bank, comisiones de la cuenta de Sara: cada transferencia enviada cuesta 1,50 Ƶ, sea cual sea el importe; el dinero que entra y el extracto mensual son gratis.',
        ],
    ],
];
