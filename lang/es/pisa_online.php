<?php

// FinHero Task 29, «Shop safely online» (App\Services\Finhero\Pisa\ShopSafelyOnline). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Compra con seguridad en internet',
    'intro' => 'Comprar por internet es rápido, pero hay tiendas falsas y costes ocultos. Aprende a reconocer una página segura, a pagar con seguridad y a leer la letra pequeña.',
    'help' => [
        'Antes de escribir los datos de tu tarjeta, mira la barra de direcciones: la dirección tiene que empezar por https y mostrar un candado. Así, los datos viajan cifrados.',
        'El candado no demuestra que una tienda sea de fiar: las tiendas falsas también pueden tenerlo. Fíjate en las otras señales: un precio demasiado bueno para ser verdad, la falta de dirección y de teléfono, una cuenta atrás que te mete prisa.',
        'Compra solo desde tu propio móvil u ordenador, en casa. Un ordenador público, como el de un cibercafé, puede grabar todo lo que escribes.',
        'Paga con una plataforma de pago conocida o con una tarjeta virtual: la tienda nunca ve el número de tu tarjeta. Ninguna tienda ni ningún banco te pide nunca el PIN.',
        'Lee la letra pequeña. «Solo 1,50 Ƶ» puede significar 1,50 Ƶ cada día: en un mes de 30 días, 30 × 1,50 Ƶ = 45,00 Ƶ.',
        'Si has escrito los datos de tu tarjeta en una página falsa, llama enseguida a tu banco para bloquear la tarjeta: Universal Bank, 900 555 010.',
    ],
    'questions' => [
        [
            'text' => 'Kai está comprando unas botas de fútbol por internet. ¿Qué señal indica que esta página de pago es segura?',
            'options' => ['La dirección empieza por https y tiene un candado', 'El botón de pagar es grande y verde', 'La página también pide el PIN de la tarjeta', 'El precio está escrito en letras grandes'],
            'why' => 'El https y el candado indican que los datos viajan cifrados entre Kai y la tienda. El color de un botón no demuestra nada, y ninguna tienda pide nunca el PIN.',
            'alt' => 'Una página de pago. En la barra de direcciones, un candado y https://www.zedshop.zv/pago. Botas de fútbol, 45,00 Ƶ. Pagar con: tarjeta, ZedPay (plataforma de pago) o transferencia. Una casilla para el número de tarjeta y un botón: Pagar 45,00 Ƶ.',
        ],
        [
            'text' => 'Kai está en un cibercafé y quiere pagar allí las botas con su tarjeta. ¿Qué es lo más seguro?',
            'options' => ['Esperar y pagar en casa, desde su propio móvil u ordenador', 'Pagar allí: la página de la tienda tiene candado', 'Pagar allí y guardar la tarjeta en ese ordenador para la próxima vez', 'Pagar allí y cerrar el navegador al terminar'],
            'why' => 'Un ordenador público puede tener un programa oculto que graba todo lo que escribes, aunque la página tenga candado: el candado protege la conexión, no el ordenador. Kai debe pagar desde su propio dispositivo.',
            'alt' => 'Un cibercafé con una fila de ordenadores públicos. En una pantalla se ve la página de pago de una tienda, con un candado.',
        ],
        [
            'text' => 'Ya en casa, Kai paga las botas. ¿Qué forma de pago es la más segura para él?',
            'options' => ['ZedPay, una plataforma de pago conocida: la tienda nunca ve el número de su tarjeta', 'Escribir el número de su tarjeta y también su PIN', 'Enviar a la tienda una foto de su tarjeta por mensaje', 'Una transferencia por adelantado a una tienda que no conoce'],
            'why' => 'Con una plataforma de pago conocida (o con una tarjeta virtual de su banco), la tienda nunca recibe el número real de su tarjeta. Ninguna tienda necesita su PIN, una foto de una tarjeta es fácil de robar y una transferencia a una tienda desconocida es difícil de recuperar.',
            'alt' => 'Una página de pago. En la barra de direcciones, un candado y https://www.zedshop.zv/pago. Botas de fútbol, 45,00 Ƶ. Pagar con: tarjeta, ZedPay (plataforma de pago) o transferencia. Una casilla para el número de tarjeta y un botón: Pagar 45,00 Ƶ.',
        ],
        [
            'text' => 'Lina ve este anuncio en una web de juegos y envía CHISTE. Nunca envía BAJA. ¿Cuánto paga por los 10 primeros días?',
            'options' => ['20,00 Ƶ en total', '2,00 Ƶ en total', '18,00 Ƶ en total', '12,00 Ƶ en total'],
            'why' => 'La letra pequeña dice 2,00 Ƶ al día, no 2,00 Ƶ una sola vez: 10 días × 2,00 Ƶ = 20,00 Ƶ. 2,00 Ƶ es solo lo que paga el primer día.',
            'alt' => 'Un anuncio: «¡Un chiste en tu móvil cada día! Solo 2,00 Ƶ*. Envía CHISTE al 55 210». La letra pequeña: «*2,00 Ƶ al día hasta que envíes BAJA al 55 210».',
        ],
        [
            'text' => '¿Cuál es la lección más importante de este anuncio?',
            'options' => ['Leer la letra pequeña antes de aceptar: ahí puede esconderse el coste real', 'El precio en letras grandes es siempre lo que pagas en total', 'Apuntarse por SMS siempre es gratis', 'Una oferta barata no puede costar mucho, aunque te olvides de ella'],
            'why' => 'Las letras grandes decían «solo 2,00 Ƶ», pero la letra pequeña decía 2,00 Ƶ cada día. En un mes de 30 días son 30 × 2,00 Ƶ = 60,00 Ƶ, hasta que Lina envíe BAJA.',
            'alt' => 'Un anuncio: «¡Un chiste en tu móvil cada día! Solo 2,00 Ƶ*. Envía CHISTE al 55 210». La letra pequeña: «*2,00 Ƶ al día hasta que envíes BAJA al 55 210».',
        ],
        [
            'text' => 'Nora encuentra esta tienda. Su página tiene candado. ¿Qué señales indican que probablemente es una tienda falsa?',
            'options' => ['Un precio demasiado bajo, la falta de dirección y de teléfono, y una cuenta atrás que le mete prisa', 'Ninguna: el candado demuestra que la tienda es de fiar', 'Solo la cuenta atrás: en rebajas, los descuentos grandes son normales', 'El candado y el https: las tiendas de verdad no los usan'],
            'why' => 'Unas zapatillas a 18,00 Ƶ en vez de 120,00 Ƶ (un 85 % de descuento), ninguna dirección ni teléfono para reclamar y un reloj que le mete prisa para pagar: juntas, estas señales indican una tienda falsa. El candado solo indica que la conexión está cifrada: las tiendas falsas también pueden tenerlo.',
            'alt' => 'La página de una tienda. En la barra de direcciones, un candado y https://zedsneakers-outlet.zv. Zapatillas a 18,00 Ƶ en vez de 120,00 Ƶ: un 85 % de descuento. La oferta termina en 04:59. Contacto: ni dirección ni teléfono.',
        ],
    ],
];
