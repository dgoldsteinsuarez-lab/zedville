<?php

// FinHero Task 21, «Sales and discounts» (App\Services\Finhero\Pisa\Discounts). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Rebajas y descuentos',
    'intro' => 'En rebajas, los precios bajan un porcentaje o una cantidad fija. Calcula lo que vas a pagar de verdad antes de elegir.',
    'help' => [
        'Empieza por el 10 %: el 10 % de 30,00 Ƶ son 3,00 Ƶ. Entonces el 20 % son 6,00 Ƶ, y el 5 %, 1,50 Ƶ.',
        'Precio rebajado = precio − descuento: con un 20 % de descuento, 30,00 Ƶ − 6,00 Ƶ = 24,00 Ƶ.',
        'Para comparar un «20 % de descuento» con «5 Ƶ de descuento», calcula el precio final en cada caso: compara los precios, no los números de los carteles.',
        '«2.ª unidad a mitad de precio»: suma los dos precios y divide entre 2. Dos de 10,00 Ƶ cuestan 10,00 Ƶ + 5,00 Ƶ = 15,00 Ƶ, es decir, 7,50 Ƶ cada una: un 25 % de descuento, no un 50 %.',
        'Dos porcentajes seguidos no se suman: el segundo se calcula sobre el precio nuevo.',
        'Un descuento solo te ahorra dinero si de todos modos necesitabas lo que compras. En la UE, el precio anterior de una rebaja tiene que ser el más bajo que tuvo la tienda en los 30 días anteriores.',
    ],
    'questions' => [
        [
            'text' => 'En rebajas, la mochila tiene un 50 % de descuento. ¿Cuál es su precio rebajado?',
            'options' => ['Cuesta 20,00 Ƶ', 'Cuesta 30,00 Ƶ', 'Cuesta 35,00 Ƶ', 'Cuesta 10,00 Ƶ'],
            'why' => 'El 50 % es la mitad: la mitad de 40,00 Ƶ son 20,00 Ƶ.',
            'alt' => 'Dos etiquetas de rebajas: una mochila de 40,00 Ƶ con un 50 % de descuento y una chaqueta de 60,00 Ƶ con un 15 % de descuento.',
        ],
        [
            'text' => 'La chaqueta cuesta 60,00 Ƶ y está rebajada un 15 %. ¿Cuál es el precio rebajado?',
            'options' => ['Cuesta 51,00 Ƶ', 'Cuesta 45,00 Ƶ', 'Cuesta 54,00 Ƶ', 'Cuesta 9,00 Ƶ'],
            'why' => 'El 10 % de 60,00 Ƶ son 6,00 Ƶ y el 5 %, 3,00 Ƶ, así que el 15 % son 9,00 Ƶ. Precio rebajado: 60,00 Ƶ − 9,00 Ƶ = 51,00 Ƶ.',
            'alt' => 'Dos etiquetas de rebajas: una mochila de 40,00 Ƶ con un 50 % de descuento y una chaqueta de 60,00 Ƶ con un 15 % de descuento.',
        ],
        [
            'text' => 'Los mismos auriculares están rebajados en dos tiendas. Tienda A: 80,00 Ƶ con un 20 % de descuento. Tienda B: 75,00 Ƶ con 15,00 Ƶ de descuento. ¿Dónde salen más baratos?',
            'options' => ['En la tienda B, por 4,00 Ƶ', 'En la tienda A, por 4,00 Ƶ', 'Cuestan lo mismo', 'En la tienda A, porque 20 es más que 15'],
            'why' => 'Tienda A: el 20 % de 80,00 Ƶ son 16,00 Ƶ, así que cuestan 80,00 Ƶ − 16,00 Ƶ = 64,00 Ƶ. Tienda B: 75,00 Ƶ − 15,00 Ƶ = 60,00 Ƶ. En la tienda B salen 4,00 Ƶ más baratos.',
            'alt' => 'Los mismos auriculares en dos tiendas: en la tienda A, 80,00 Ƶ con un 20 % de descuento; en la tienda B, 75,00 Ƶ con 15,00 Ƶ de descuento.',
        ],
        [
            'text' => 'Las camisetas cuestan 12,00 Ƶ cada una y la segunda unidad está a mitad de precio. Nora compra dos. ¿Cuánto paga y cuánto le cuesta de verdad cada una?',
            'options' => ['18,00 Ƶ en total: 9,00 Ƶ cada una', '12,00 Ƶ en total: 6,00 Ƶ cada una', '24,00 Ƶ en total: 12,00 Ƶ cada una', '18,00 Ƶ en total: 6,00 Ƶ cada una'],
            'why' => 'La primera cuesta 12,00 Ƶ y la segunda, 6,00 Ƶ: 18,00 Ƶ en total. 18,00 Ƶ ÷ 2 = 9,00 Ƶ cada una, es decir, un 25 % de descuento en cada camiseta, no un 50 %.',
            'alt' => 'Camisetas a 12,00 Ƶ cada una, con un cartel: 2.ª unidad a mitad de precio.',
        ],
        [
            'text' => 'Un videojuego cuesta 50,00 Ƶ. En enero, su precio sube un 10 %. En julio, baja un 10 %. ¿Cuánto cuesta en julio?',
            'options' => ['Cuesta 49,50 Ƶ', 'Cuesta 50,00 Ƶ', 'Cuesta 45,00 Ƶ', 'Cuesta 55,00 Ƶ'],
            'why' => 'Sube un 10 %: 50,00 Ƶ + 5,00 Ƶ = 55,00 Ƶ. Luego, el 10 % de 55,00 Ƶ son 5,50 Ƶ: 55,00 Ƶ − 5,50 Ƶ = 49,50 Ƶ. El segundo 10 % se calcula sobre un precio más alto, así que es más de 5,00 Ƶ.',
            'alt' => 'Un videojuego: 50,00 Ƶ ahora, un 10 % más en enero y un 10 % menos en julio.',
        ],
        [
            'text' => 'Unas zapatillas cuestan 70,00 Ƶ. La etiqueta dice 20 % de descuento, y en caja hay un 10 % más de descuento sobre el precio rebajado. ¿Cuánto paga Kai y qué descuento es en total?',
            'options' => ['50,40 Ƶ: un 28 % de descuento', '49,00 Ƶ: un 30 % de descuento', '56,00 Ƶ: un 20 % de descuento', '63,00 Ƶ: un 10 % de descuento'],
            'why' => 'Con el 20 %: 70,00 Ƶ − 14,00 Ƶ = 56,00 Ƶ. Luego, el 10 % de 56,00 Ƶ son 5,60 Ƶ: 56,00 Ƶ − 5,60 Ƶ = 50,40 Ƶ. Kai se ahorra 19,60 Ƶ, que es el 28 % de 70,00 Ƶ, no el 30 %.',
            'alt' => 'Unas zapatillas de 70,00 Ƶ con una etiqueta del 20 % de descuento, y un cartel en la caja: 10 % de descuento extra.',
        ],
    ],
];
