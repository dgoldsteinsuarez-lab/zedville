<?php

// FinHero Task 22, «Gross and net pay» (App\Services\Finhero\Pisa\GrossAndNet). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Sueldo bruto y neto',
    'intro' => 'El salario bruto es lo que ganas antes de que te descuenten nada. El salario neto es lo que llega a tu cuenta después de las deducciones, como el impuesto sobre la renta.',
    'help' => [
        'El salario bruto es lo que ganas antes de las deducciones. Si cobras por horas: horas × precio por hora, así que 20 horas × 9 Ƶ = 180 Ƶ.',
        'Las deducciones se restan del salario bruto antes de que lo cobres: el impuesto sobre la renta y las cotizaciones a la Seguridad Social.',
        'Salario neto = salario bruto − deducciones: 1.000 Ƶ − 150 Ƶ = 850 Ƶ. El neto es el dinero que llega a tu cuenta.',
        'Para ver una deducción en %, divídela entre el salario bruto: 150 Ƶ ÷ 1.000 Ƶ = 0,15, es decir, el 15 %.',
        'Si cambia tu salario bruto y las deducciones siguen siendo el mismo %, vuelve a calcularlas sobre el nuevo bruto.',
        'En la vida real, revisa cada nómina (las horas, el bruto y las deducciones) y guárdala: para alquilar un piso o pedir un préstamo suelen pedirte las últimas nóminas. En España, el impuesto aparece en la nómina como «retención de IRPF».',
    ],
    'questions' => [
        [
            'text' => 'El salario bruto de Ana es de 2.400 Ƶ y sus deducciones son de 600 Ƶ. ¿Cuál es su salario neto?',
            'options' => ['Salario neto: 1.800 Ƶ', 'Salario neto: 3.000 Ƶ', 'Salario neto: 2.400 Ƶ', 'Salario neto: 600 Ƶ'],
            'why' => 'Salario neto = salario bruto − deducciones: 2.400 Ƶ − 600 Ƶ = 1.800 Ƶ.',
            'alt' => 'El sueldo de Ana: su salario bruto es de 2.400 Ƶ; 600 Ƶ son deducciones y el resto es su salario neto.',
        ],
        [
            'text' => 'Sara trabaja en el Zedville Café. ¿Qué línea de su nómina es una deducción?',
            'options' => ['Las cotizaciones a la Seguridad Social', 'El salario bruto', 'El salario neto', 'Las horas trabajadas'],
            'why' => 'Las cotizaciones a la Seguridad Social se restan de su salario bruto, igual que el impuesto sobre la renta. El bruto es lo que gana antes de las deducciones, y el neto, lo que le queda.',
            'alt' => 'La nómina de marzo de Sara en el Zedville Café: 160 horas a 10 Ƶ, salario bruto 1.600 Ƶ, impuesto sobre la renta −192 Ƶ, cotizaciones a la Seguridad Social −128 Ƶ, total deducciones −320 Ƶ, salario neto 1.280 Ƶ.',
        ],
        [
            'text' => 'Omar trabaja en una cafetería 3 tardes a la semana, 5 horas cada tarde, a 8 Ƶ la hora. Además, recibe unos 60 Ƶ de propinas a la semana. ¿Cuánto dinero recibe en una semana?',
            'options' => ['180 Ƶ a la semana', '120 Ƶ a la semana', '100 Ƶ a la semana', '124 Ƶ a la semana'],
            'why' => '5 horas × 3 tardes = 15 horas. 15 × 8 Ƶ = 120 Ƶ de sueldo, más 60 Ƶ de propinas: 180 Ƶ.',
            'alt' => 'La semana de Omar: 5 horas cada tarde, el viernes, el sábado y el domingo, a 8 Ƶ la hora, y unos 60 Ƶ de propinas.',
        ],
        [
            'text' => '¿Qué porcentaje del salario bruto de Sara se va en el impuesto sobre la renta?',
            'options' => ['12 %', '15 %', '20 %', '8 %'],
            'why' => '192 Ƶ ÷ 1.600 Ƶ = 0,12, es decir, el 12 %. El 15 % sale de dividir entre el salario neto, y el 20 % son todas sus deducciones.',
            'alt' => 'La nómina de marzo de Sara en el Zedville Café: 160 horas a 10 Ƶ, salario bruto 1.600 Ƶ, impuesto sobre la renta −192 Ƶ, cotizaciones a la Seguridad Social −128 Ƶ, total deducciones −320 Ƶ, salario neto 1.280 Ƶ.',
        ],
        [
            'text' => 'Desde el nivel Intermedio, el impuesto joven de Zedville retiene el 2 % de tu sueldo cada día de cobro. Con un sueldo de 3.950 Ƶ, ¿cuánto se retiene y cuánto te queda?',
            'options' => ['Se retienen 79 Ƶ: te quedan 3.871 Ƶ', 'Se retienen 7,90 Ƶ: te quedan 3.942,10 Ƶ', 'Se retienen 790 Ƶ: te quedan 3.160 Ƶ', 'Se retienen 79 Ƶ: te quedan 4.029 Ƶ'],
            'why' => 'El 2 % de 3.950 Ƶ es 3.950 Ƶ × 0,02 = 79 Ƶ. 3.950 Ƶ − 79 Ƶ = 3.871 Ƶ.',
            'alt' => 'Una cuenta corriente de Universal Bank el día de cobro: abono de nómina +3.950 Ƶ y después el impuesto joven (retención del 2 %).',
        ],
        [
            'text' => 'El mes que viene, el salario bruto de Sara sube a 1.800 Ƶ y sus deducciones siguen siendo el mismo porcentaje de su bruto. ¿Cuál será su salario neto?',
            'options' => ['Salario neto: 1.440 Ƶ', 'Salario neto: 1.480 Ƶ', 'Salario neto: 1.584 Ƶ', 'Salario neto: 1.800 Ƶ'],
            'why' => 'Sus deducciones son 320 Ƶ ÷ 1.600 Ƶ = el 20 % de su bruto. El 20 % de 1.800 Ƶ son 360 Ƶ, así que su neto será 1.800 Ƶ − 360 Ƶ = 1.440 Ƶ. Si dejas las deducciones de antes, te salen 1.480 Ƶ.',
            'alt' => 'La nómina de marzo de Sara en el Zedville Café: 160 horas a 10 Ƶ, salario bruto 1.600 Ƶ, impuesto sobre la renta −192 Ƶ, cotizaciones a la Seguridad Social −128 Ƶ, total deducciones −320 Ƶ, salario neto 1.280 Ƶ.',
        ],
    ],
];
