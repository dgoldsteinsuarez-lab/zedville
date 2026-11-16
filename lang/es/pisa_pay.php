<?php

// FinHero Task 22, «Gross and net pay» (App\Services\Finhero\Pisa\GrossAndNet). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Sueldo bruto y neto',
    'intro' => 'El salario bruto es lo que ganas antes de que te descuenten nada. El salario neto es lo que llega a tu cuenta después de las deducciones, como el impuesto sobre la renta.',
    'help' => [
        'El salario bruto es lo que ganas antes de las deducciones. Si cobras por horas: horas × precio por hora, así que 20 horas × 9,00 Ƶ = 180,00 Ƶ.',
        'Las deducciones se restan del salario bruto antes de que lo cobres: el impuesto sobre la renta y las cotizaciones a la Seguridad Social.',
        'Salario neto = salario bruto − deducciones: 1.000,00 Ƶ − 150,00 Ƶ = 850,00 Ƶ. El neto es el dinero que llega a tu cuenta.',
        'Para ver una deducción en %, divídela entre el salario bruto: 150,00 Ƶ ÷ 1.000,00 Ƶ = 0,15, es decir, el 15 %.',
        'Si cambia tu salario bruto y las deducciones siguen siendo el mismo %, vuelve a calcularlas sobre el nuevo bruto.',
        'En la vida real, revisa cada nómina (las horas, el bruto y las deducciones) y guárdala: para alquilar un piso o pedir un préstamo suelen pedirte las últimas nóminas. En España, el impuesto aparece en la nómina como «retención de IRPF».',
    ],
    'questions' => [
        [
            'text' => 'El salario bruto de Ana es de 2.400,00 Ƶ y sus deducciones son de 600,00 Ƶ. ¿Cuál es su salario neto?',
            'options' => ['Salario neto: 1.800,00 Ƶ', 'Salario neto: 3.000,00 Ƶ', 'Salario neto: 2.400,00 Ƶ', 'Salario neto: 600,00 Ƶ'],
            'why' => 'Salario neto = salario bruto − deducciones: 2.400,00 Ƶ − 600,00 Ƶ = 1.800,00 Ƶ.',
            'alt' => 'El sueldo de Ana: su salario bruto es de 2.400,00 Ƶ; 600,00 Ƶ son deducciones y el resto es su salario neto.',
        ],
        [
            'text' => 'Sara trabaja en el Zedville Café. ¿Qué línea de su nómina es una deducción?',
            'options' => ['Las cotizaciones a la Seguridad Social', 'El salario bruto', 'El salario neto', 'Las horas trabajadas'],
            'why' => 'Las cotizaciones a la Seguridad Social se restan de su salario bruto, igual que el impuesto sobre la renta. El bruto es lo que gana antes de las deducciones, y el neto, lo que le queda.',
            'alt' => 'La nómina de marzo de Sara en el Zedville Café: 160 horas a 10,00 Ƶ, salario bruto 1.600,00 Ƶ, impuesto sobre la renta −192,00 Ƶ, cotizaciones a la Seguridad Social −128,00 Ƶ, total deducciones −320,00 Ƶ, salario neto 1.280,00 Ƶ.',
        ],
        [
            'text' => 'Omar trabaja en una cafetería 5 horas, 3 tardes a la semana, a 8,00 Ƶ la hora. Además, recibe unos 60,00 Ƶ de propinas a la semana. ¿Cuánto dinero recibe en una semana?',
            'options' => ['180,00 Ƶ a la semana', '120,00 Ƶ a la semana', '100,00 Ƶ a la semana', '124,00 Ƶ a la semana'],
            'why' => '5 horas × 3 tardes = 15 horas. 15 × 8,00 Ƶ = 120,00 Ƶ de sueldo, más 60,00 Ƶ de propinas: 180,00 Ƶ.',
            'alt' => 'La semana de Omar: 5 horas el viernes, el sábado y el domingo por la tarde, a 8,00 Ƶ la hora, y unos 60,00 Ƶ de propinas.',
        ],
        [
            'text' => '¿Qué porcentaje del salario bruto de Sara se va en el impuesto sobre la renta?',
            'options' => ['12 %', '15 %', '20 %', '8 %'],
            'why' => '192,00 Ƶ ÷ 1.600,00 Ƶ = 0,12, es decir, el 12 %. El 15 % sale de dividir entre el salario neto, y el 20 % son todas sus deducciones.',
            'alt' => 'La nómina de marzo de Sara en el Zedville Café: 160 horas a 10,00 Ƶ, salario bruto 1.600,00 Ƶ, impuesto sobre la renta −192,00 Ƶ, cotizaciones a la Seguridad Social −128,00 Ƶ, total deducciones −320,00 Ƶ, salario neto 1.280,00 Ƶ.',
        ],
        [
            'text' => 'Desde el Intermedio, el impuesto joven de Zedville retiene el 2 % de tu sueldo cada día de cobro. Tu sueldo es de 3.952,40 Ƶ. ¿Cuánto se retiene y cuánto te queda?',
            'options' => ['Se retienen 79,05 Ƶ: te quedan 3.873,35 Ƶ', 'Se retienen 7,90 Ƶ: te quedan 3.944,50 Ƶ', 'Se retienen 790,48 Ƶ: te quedan 3.161,92 Ƶ', 'Se retienen 79,05 Ƶ: te quedan 4.031,45 Ƶ'],
            'why' => 'El 2 % de 3.952,40 Ƶ es 3.952,40 Ƶ × 0,02 = 79,05 Ƶ (redondeado). 3.952,40 Ƶ − 79,05 Ƶ = 3.873,35 Ƶ.',
            'alt' => 'Tu cuenta corriente de Universal Bank el día de cobro: abono de nómina +3.952,40 Ƶ y después el impuesto joven (retención del 2 %).',
        ],
        [
            'text' => 'El mes que viene, el salario bruto de Sara sube a 1.800,00 Ƶ y sus deducciones siguen siendo el mismo porcentaje de su bruto. ¿Cuál será su salario neto?',
            'options' => ['Salario neto: 1.440,00 Ƶ', 'Salario neto: 1.480,00 Ƶ', 'Salario neto: 1.584,00 Ƶ', 'Salario neto: 1.800,00 Ƶ'],
            'why' => 'Sus deducciones son 320,00 Ƶ ÷ 1.600,00 Ƶ = el 20 % de su bruto. El 20 % de 1.800,00 Ƶ son 360,00 Ƶ, así que su neto será 1.800,00 Ƶ − 360,00 Ƶ = 1.440,00 Ƶ. Con 1.480,00 Ƶ se mantienen las deducciones de antes.',
            'alt' => 'La nómina de marzo de Sara en el Zedville Café: 160 horas a 10,00 Ƶ, salario bruto 1.600,00 Ƶ, impuesto sobre la renta −192,00 Ƶ, cotizaciones a la Seguridad Social −128,00 Ƶ, total deducciones −320,00 Ƶ, salario neto 1.280,00 Ƶ.',
        ],
    ],
];
