<?php

// FinHero Task 23, «Contracts and safe giving» (App\Services\Finhero\Pisa\ContractsAndGiving). Each question's
// right option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Contratos y donaciones seguras',
    'intro' => 'Quien firma un contrato tiene que cumplirlo hasta que termine, aunque deje de usar lo que paga. Y cuando das dinero a una ONG, eliges una forma segura de hacerlo.',
    'help' => [
        'Quien firma un contrato tiene que cumplirlo. Que otra persona prometa pagar no cambia quién debe pagar.',
        'Lo que cuesta un contrato en total: la cuota mensual × el número de meses + lo que pagas al empezar. Por ejemplo: 12,00 Ƶ × 18 meses = 216,00 Ƶ, más 30,00 Ƶ al empezar = 246,00 Ƶ.',
        'Devolver lo que te dieron, como un móvil, no termina el contrato. El contrato dice cómo darse de baja antes de tiempo y cuánto cuesta.',
        'Antes de cambiarte a una oferta más barata, súmalo todo: lo que cuesta la baja del contrato antiguo + las cuotas nuevas. Compáralo con lo que aún te queda por pagar del antiguo.',
        'Dona a una ONG solo a través de su web oficial, que buscas tú, o con una transferencia o una transferencia periódica a la cuenta que aparece allí.',
        'Nunca des el número de tu tarjeta, los 3 números de detrás ni tu PIN a alguien que te llama. Si ya lo hiciste, llama enseguida a tu banco para bloquear la tarjeta.',
    ],
    'questions' => [
        [
            'text' => 'Nora firma este contrato con un gimnasio. ¿Quién tiene que pagar la cuota mensual?',
            'options' => ['Nora, porque lo ha firmado', 'El gimnasio, porque redactó el contrato', 'Nadie, los meses que Nora no vaya', 'Cualquiera que vaya al gimnasio con Nora'],
            'why' => 'Quien firma un contrato se compromete a cumplirlo. Nora lo ha firmado, así que paga 20,00 Ƶ cada mes durante 12 meses, también los meses que no vaya.',
            'alt' => 'Un contrato de gimnasio a nombre de Nora Lind: 20,00 Ƶ al mes durante 12 meses, firmado por Nora.',
        ],
        [
            'text' => 'Leo es demasiado joven para firmar un contrato de móvil, así que su padre, Omar, ha firmado este por él. Leo prometió pagar él mismo las facturas, pero lleva dos meses sin pagarlas. ¿Quién tiene que pagar a ZedMobile?',
            'options' => ['Omar, porque firmó el contrato', 'Leo, porque es quien usa el móvil', 'La tienda que vendió el móvil', 'Nadie, porque Leo es demasiado joven'],
            'why' => 'Omar firmó, así que el cliente de ZedMobile es él, y es él quien tiene que pagar. La promesa de Leo es algo entre Leo y su padre, no con ZedMobile.',
            'alt' => 'Resumen del contrato de ZedMobile: cliente Omar Reyes, permanencia de 24 meses, 15,00 Ƶ al mes, 49,00 Ƶ por el móvil al firmar, 50,00 Ƶ por la baja anticipada y la firma de Omar.',
        ],
        [
            'text' => 'Leo ya no quiere el móvil, así que lo devuelve en la tienda de ZedMobile. ¿Se acaba así el contrato?',
            'options' => ['No: el contrato sigue, y hay que pagar las cuotas mensuales', 'Sí: sin móvil, no hay nada que pagar', 'Sí, si el móvil todavía funciona', 'No, pero a partir de ahora la tienda paga las cuotas'],
            'why' => 'Devolver el móvil no termina el contrato. Omar firmó por 24 meses: paga 15,00 Ƶ cada mes hasta el final, o 50,00 Ƶ por darse de baja antes, como dice el contrato.',
            'alt' => 'En el mostrador de ZedMobile, Leo le da el móvil al dependiente y dice: «¡Devuelvo el móvil!».',
        ],
        [
            'text' => 'Mia quiere donar 5,00 Ƶ cada mes a ZedPaws, una ONG de protección animal. ¿Qué forma es segura?',
            'options' => ['Una transferencia periódica desde su banco a la cuenta que aparece en la web oficial de ZedPaws', 'Dar el número de su tarjeta a la persona de ZedPaws que la llama por teléfono', 'Pagar con el enlace de un SMS que firma ZedPaws', 'Una transferencia a la cuenta que aparece en una publicación muy compartida en las redes sociales'],
            'why' => 'Lo seguro es donar a través de la web oficial de la ONG, que buscas tú, o con una transferencia o una transferencia periódica a la cuenta que aparece allí. Una llamada, un SMS o una publicación pueden usar el nombre de la ONG sin ser de ella. Así donas a tu ONG en Zedville: con una transferencia periódica desde Universal Bank.',
            'alt' => 'La web oficial de ZedPaws, www.zedpaws.zv: para donar, una transferencia a su cuenta ZV41 2000 7310.',
        ],
        [
            'text' => 'Vuelve a mirar el contrato de Omar. ¿Cuánto le cuesta el contrato entero: las 24 cuotas mensuales y el móvil?',
            'options' => ['409,00 Ƶ en total', '360,00 Ƶ en total', '64,00 Ƶ en total', '1.176,00 Ƶ en total'],
            'why' => '24 meses × 15,00 Ƶ = 360,00 Ƶ. Más 49,00 Ƶ por el móvil al firmar: 360,00 Ƶ + 49,00 Ƶ = 409,00 Ƶ. Fíjate en el total, no solo en la cuota mensual.',
            'alt' => 'Resumen del contrato de ZedMobile: cliente Omar Reyes, permanencia de 24 meses, 15,00 Ƶ al mes, 49,00 Ƶ por el móvil al firmar, 50,00 Ƶ por la baja anticipada y la firma de Omar.',
        ],
        [
            'text' => 'Elif recibe esta llamada. ¿Qué debería hacer?',
            'options' => ['Decir que no y colgar. Si quiere donar, lo hace ella misma en la web oficial de ZedPaws', 'Dar el número de su tarjeta, pero no los 3 números de detrás', 'Dar los datos de su tarjeta, porque ZedPaws es una ONG de verdad', 'Preguntar cómo se llama quien llama y después darle los datos de su tarjeta'],
            'why' => 'Cualquiera puede decir que llama de una ONG. Con el número de tu tarjeta y los 3 números de detrás, podrían sacarte dinero una y otra vez. Cuelga y dona solo a través de la web oficial de la ONG, que buscas tú. Si ya diste tus datos, llama a tu banco para bloquear la tarjeta.',
            'alt' => 'Una llamada de un número desconocido. Quien llama dice: «¡Hola! Te llamo de ZedPaws, la ONG de protección animal. ¿Puedes donar 20,00 Ƶ hoy?». Y después: «Solo dime el número de tu tarjeta y los 3 números de detrás».',
        ],
        [
            'text' => 'A Omar le quedan 6 meses de permanencia con ZedMobile. TalkZed le ofrece una tarifa más barata. En estos 6 meses, ¿qué le sale más barato y cuánto?',
            'options' => ['Seguir con el contrato: 14,00 Ƶ menos', 'Cambiarse a TalkZed: 36,00 Ƶ menos', 'Cambiarse a TalkZed: 6,00 Ƶ menos cada mes', 'Cuestan lo mismo'],
            'why' => 'Seguir: 6 × 15,00 Ƶ = 90,00 Ƶ. Cambiarse: 50,00 Ƶ por la baja anticipada + 6 × 9,00 Ƶ = 104,00 Ƶ. Seguir le cuesta 104,00 Ƶ − 90,00 Ƶ = 14,00 Ƶ menos. Sin los 50,00 Ƶ, cambiarse parecería 36,00 Ƶ más barato. Lo mejor: esperar 6 meses y cambiarse sin pagar nada.',
            'alt' => 'El contrato de Omar con ZedMobile: 15,00 Ƶ al mes, le quedan 6 meses, 50,00 Ƶ por la baja anticipada. La nueva oferta de TalkZed: 9,00 Ƶ al mes, sin permanencia.',
        ],
    ],
];
