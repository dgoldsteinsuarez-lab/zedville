<?php

// FinHero Task 26, «Insurance and the excess» (App\Services\Finhero\Pisa\InsuranceExcess). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'El seguro y la franquicia',
    'intro' => 'Con un seguro pagas un precio, la prima, y la aseguradora paga cuando algo sale mal, menos una parte que siempre pagas tú: la franquicia. Calcula quién paga qué en cada caso.',
    'help' => [
        'La prima es el precio del seguro. La pagas cada año o cada mes, aunque no pase nada.',
        'La franquicia es la parte de cada siniestro que pagas tú. La aseguradora paga el resto: en una reparación de 600 Ƶ con 100 Ƶ de franquicia, tú pagas 100 Ƶ y la aseguradora, 500 Ƶ.',
        'Si la reparación cuesta menos que la franquicia, la pagas entera y la aseguradora no paga nada.',
        'En los seguros médicos también suele haber copago: primero pagas la franquicia y luego un porcentaje del resto. Una factura de 1.000 Ƶ con 200 Ƶ de franquicia y un 20 % de copago: 200 Ƶ + 160 Ƶ = 360 Ƶ para ti.',
        'La prima depende del riesgo: quien tiene más probabilidades de dar un parte paga más. Un año sin partes suele traer un descuento en la prima del año siguiente (una bonificación).',
        'En la vida real: una franquicia más alta abarata la prima, pero guarda ahorros suficientes para pagarla si pasa algo.',
    ],
    'questions' => [
        [
            'text' => 'Elif tiene 17 años y va en moto. Contrata el seguro ZedSafe de la imagen. ¿Cuál es su prima?',
            'options' => ['360 Ƶ al año: el precio del seguro', '250 Ƶ: la parte de cada reparación que paga ella', '360 Ƶ: el dinero que la aseguradora le da cada año', '250 Ƶ al año: el precio del seguro'],
            'why' => 'La prima es el precio del seguro: 360 Ƶ al año, aunque no tenga ningún accidente. Los 250 Ƶ son la franquicia, la parte de cada reparación que paga ella.',
            'alt' => 'Seguro de moto ZedSafe: prima de 360 Ƶ al año para conductores de 16 a 18 años, franquicia de 250 Ƶ por siniestro, cubre accidentes y robo, y un 10 % menos de prima el año siguiente si no das partes.',
        ],
        [
            'text' => 'Elif choca contra un poste. Nadie se hace daño, pero la reparación cuesta 1.000 Ƶ. ¿Cuánto paga la aseguradora?',
            'options' => ['Paga 750 Ƶ', 'Paga 1.000 Ƶ', 'Paga 250 Ƶ', 'Paga 640 Ƶ'],
            'why' => 'Elif paga los primeros 250 Ƶ, la franquicia. La aseguradora paga el resto: 1.000 Ƶ − 250 Ƶ = 750 Ƶ. La prima (360 Ƶ) no se resta: ya la ha pagado.',
            'alt' => 'Dos facturas de reparación: el choque de Elif, 1.000 Ƶ, y el arañazo de Kai, 180 Ƶ. La franquicia de ZedSafe es de 250 Ƶ por siniestro.',
        ],
        [
            'text' => 'Kai tiene 16 años y el mismo seguro. Arreglar un arañazo de su moto cuesta 180 Ƶ. ¿Cuánto paga la aseguradora?',
            'options' => ['Nada: Kai paga los 180 Ƶ de su bolsillo', '180 Ƶ: todo', '250 Ƶ: la franquicia', '70 Ƶ'],
            'why' => 'La reparación cuesta menos que los 250 Ƶ de franquicia, así que Kai la paga entera y la aseguradora no paga nada. Dar parte solo sirve cuando el coste es mayor que la franquicia.',
            'alt' => 'Dos facturas de reparación: el choque de Elif, 1.000 Ƶ, y el arañazo de Kai, 180 Ƶ. La franquicia de ZedSafe es de 250 Ƶ por siniestro.',
        ],
        [
            'text' => 'Mira las primas de ZedSafe por edad. ¿Por qué los conductores de 16 a 18 años pagan más por asegurar la misma moto?',
            'options' => ['De media tienen más accidentes, así que la aseguradora espera pagar más por ellos', 'Suelen tener más dinero para gastar, así que la aseguradora puede pedirles más', 'Sus motos son más nuevas, así que repararlas cuesta más', 'Una ley obliga a los jóvenes a pagar más por el seguro'],
            'why' => 'Las aseguradoras fijan la prima según el riesgo: un grupo que tiene más accidentes le cuesta más a la aseguradora, así que paga una prima más alta. Con los años, y con menos accidentes, la prima baja: 360 Ƶ, luego 240 Ƶ y luego 150 Ƶ.',
            'alt' => 'Primas anuales de ZedSafe para la misma moto: 360 Ƶ para conductores de 16 a 18 años, 240 Ƶ de 19 a 24 y 150 Ƶ a partir de 25.',
        ],
        [
            'text' => 'Kai pagó él mismo la reparación del arañazo, así que este año no ha dado ningún parte. Con la bonificación de su póliza, ¿cuánto pagará de prima el año que viene, cuando tenga 17 años?',
            'options' => ['324 Ƶ al año', '36 Ƶ al año', '350 Ƶ al año', '396 Ƶ al año'],
            'why' => 'El 10 % de 360 Ƶ son 36 Ƶ. El año que viene paga 360 Ƶ − 36 Ƶ = 324 Ƶ. No dar parte de las reparaciones pequeñas le permite conservar la bonificación.',
            'alt' => 'Seguro de moto ZedSafe: prima de 360 Ƶ al año para conductores de 16 a 18 años, franquicia de 250 Ƶ por siniestro, cubre accidentes y robo, y un 10 % menos de prima el año siguiente si no das partes.',
        ],
        [
            'text' => 'En Zedville no hay sanidad pública: todo el mundo necesita un seguro médico. Con el Plan Básico del Ayuntamiento, te rompes un brazo y la factura del hospital es de 800 Ƶ. ¿Quién paga cuánto?',
            'options' => ['Tú pagas 590 Ƶ y la aseguradora, 210 Ƶ', 'Tú pagas 500 Ƶ y la aseguradora, 300 Ƶ', 'Tú pagas 240 Ƶ y la aseguradora, 560 Ƶ', 'Tú pagas 90 Ƶ y la aseguradora, 710 Ƶ'],
            'why' => 'Primero pagas la franquicia, 500 Ƶ. De los otros 300 Ƶ pagas el 30 %, el copago: 90 Ƶ. Pagas 500 Ƶ + 90 Ƶ = 590 Ƶ, y la aseguradora, 800 Ƶ − 590 Ƶ = 210 Ƶ. La prima de 30 Ƶ llega cada mes de todos modos.',
            'alt' => 'Plan Básico de salud del Ayuntamiento: prima de 30 Ƶ al mes, franquicia de 500 Ƶ por cada problema de salud y después un copago del 30 % del resto. Una factura por un brazo roto: 800 Ƶ.',
        ],
    ],
];
