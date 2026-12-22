<?php

// FinHero Task 5, "How much have I saved?" (resources/views/finhero/task-5.blade.php): the Intermediate's
// monthly look at what the student saved, which replaces the Needs, Wants & Savings Match.
return [
    'title' => '¿Cuánto he ahorrado?',
    'saved' => 'Este mes has ahorrado :amount: el :percent de tu sueldo.',
    'saved_none' => 'Este mes aún no has ahorrado nada.',
    'last' => 'El mes pasado, :amount (el :percent).',
    'share' => 'Cada mes, el día del sueldo, pasa a tu fondo el :percent de tu sueldo.',
    'change_share' => 'Cambiarlo en el banco',
    'q1' => '¿Qué te ha ayudado más este mes?',
    'q1_options' => [
        'Apartar dinero el día del sueldo',
        'Elegir un plan del mes barato, o ninguno',
        'Gastar menos en otras cosas',
        'Este mes no he podido ahorrar',
    ],
    'q2' => '¿Qué harás el mes que viene?',
    'q2_options' => [
        'Apartar un poco más para mi fondo',
        'Pasar dinero a mi cuenta remunerada',
        'Elegir un plan más barato, o ninguno',
        'Seguir igual',
    ],
    'choose_both' => 'Elige una respuesta en cada pregunta.',
    'finish' => 'Terminar',
    'done' => '¡Hecho! Vuelve el mes que viene a ver cuánto has ahorrado.',
];
