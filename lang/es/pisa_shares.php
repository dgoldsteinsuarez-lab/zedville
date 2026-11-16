<?php

// FinHero Task 30, «What is a share?» (App\Services\Finhero\Pisa\WhatIsAShare). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => '¿Qué es una acción?',
    'intro' => 'Una acción es una pequeña parte de una empresa, y su precio sube y baja. Aprende a leer el gráfico del precio de una acción, a calcular una ganancia o una pérdida y por qué conviene repartir el riesgo.',
    'help' => [
        'Una acción es una pequeña parte de una empresa. Si tienes acciones, eres accionista: uno de sus propietarios.',
        'El precio de una acción (su cotización) cambia cada día: sube cuando mucha gente quiere comprarla y baja cuando mucha gente quiere venderla. Un gráfico de líneas muestra cómo ha cambiado.',
        'Ganancia o pérdida = (precio de venta − precio de compra) × número de acciones. Por ejemplo: 10 acciones compradas a 15,00 Ƶ y vendidas a 18,00 Ƶ: (18,00 Ƶ − 15,00 Ƶ) × 10 = 30,00 Ƶ de ganancia.',
        'Cambio en % = cambio ÷ precio inicial × 100. De 40,00 Ƶ a 44,00 Ƶ: 4,00 Ƶ ÷ 40,00 Ƶ = 0,10 = 10 %. Divide siempre entre el precio del principio.',
        'Un precio que ha subido puede bajar: que haya subido antes no garantiza que siga subiendo. En una cuenta de ahorro, el dinero que metes no baja; con acciones, puedes perder parte de él.',
        'No pongas todos los huevos en la misma cesta: reparte tu dinero entre varias empresas de sectores distintos, e invierte solo dinero que no vayas a necesitar pronto.',
    ],
    'questions' => [
        [
            'text' => 'Omar compra una acción de ZedTech. ¿Qué ha comprado?',
            'options' => ['Una pequeña parte de la empresa ZedTech', 'Un préstamo a ZedTech, que la empresa le devolverá con intereses', 'Un vale para comprar productos de ZedTech más baratos', 'Una cuenta de ahorro en ZedTech con un interés fijo'],
            'why' => 'Una acción es una pequeña parte de una empresa. Con su acción, Omar es uno de los propietarios de ZedTech, un accionista: si a la empresa le va bien, su acción puede valer más; si le va mal, menos.',
            'alt' => 'La app de inversiones de Omar, Mis acciones: ZedTech, 1 acción, precio 20,00 Ƶ.',
        ],
        [
            'text' => 'El gráfico muestra el precio de una acción de ZedTech a final de cada mes. ¿A final de qué mes estuvo más alto el precio?',
            'options' => ['Abril', 'Junio', 'Febrero', 'Marzo'],
            'why' => 'Abril es el punto más alto de la línea: 32,00 Ƶ por acción.',
            'alt' => 'Gráfico de líneas del precio de una acción de ZedTech a final de cada mes: enero 20,00 Ƶ, febrero 24,00 Ƶ, marzo 18,00 Ƶ, abril 32,00 Ƶ, mayo 26,00 Ƶ, junio 25,00 Ƶ.',
        ],
        [
            'text' => 'Ana compró 10 acciones de ZedTech a final de enero y las vendió todas a final de abril. ¿Cuánto ganó? (Sin contar comisiones.)',
            'options' => ['Ganó 120,00 Ƶ', 'Ganó 12,00 Ƶ', 'Ganó 320,00 Ƶ', 'Ganó 520,00 Ƶ'],
            'why' => 'Vendió a 32,00 Ƶ y compró a 20,00 Ƶ: 12,00 Ƶ más por acción. 10 acciones × 12,00 Ƶ = 120,00 Ƶ.',
            'alt' => 'Gráfico de líneas del precio de una acción de ZedTech a final de cada mes: enero 20,00 Ƶ, febrero 24,00 Ƶ, marzo 18,00 Ƶ, abril 32,00 Ƶ, mayo 26,00 Ƶ, junio 25,00 Ƶ.',
        ],
        [
            'text' => 'Leo compró 10 acciones de ZedTech a final de abril y las vendió todas a final de junio. ¿Ganó o perdió dinero, y cuánto?',
            'options' => ['Perdió 70,00 Ƶ', 'Ganó 70,00 Ƶ', 'Perdió 7,00 Ƶ', 'Ganó 250,00 Ƶ'],
            'why' => 'Compró a 32,00 Ƶ y vendió a 25,00 Ƶ: 7,00 Ƶ menos por acción. 10 acciones × 7,00 Ƶ = 70,00 Ƶ de pérdida. El precio de una acción también puede bajar.',
            'alt' => 'Gráfico de líneas del precio de una acción de ZedTech a final de cada mes: enero 20,00 Ƶ, febrero 24,00 Ƶ, marzo 18,00 Ƶ, abril 32,00 Ƶ, mayo 26,00 Ƶ, junio 25,00 Ƶ.',
        ],
        [
            'text' => '¿En qué porcentaje cambió el precio de una acción de final de enero a final de junio?',
            'options' => ['Subió un 25 %', 'Subió un 5 %', 'Subió un 20 %', 'Subió un 125 %'],
            'why' => 'De 20,00 Ƶ a 25,00 Ƶ, subió 5,00 Ƶ. 5,00 Ƶ ÷ 20,00 Ƶ = 0,25 = 25 %. Divide siempre entre el precio del principio.',
            'alt' => 'Gráfico de líneas del precio de una acción de ZedTech a final de cada mes: enero 20,00 Ƶ, febrero 24,00 Ƶ, marzo 18,00 Ƶ, abril 32,00 Ƶ, mayo 26,00 Ƶ, junio 25,00 Ƶ.',
        ],
        [
            'text' => '¿Qué afirmación sobre las acciones de ZedTech es VERDADERA?',
            'options' => ['El precio bajó algunos meses: una acción puede valer menos de lo que pagaste por ella', 'El precio seguirá subiendo, porque subió de enero a junio', 'Las acciones siempre dan más que una cuenta de ahorro', 'El precio nunca bajó del precio de enero'],
            'why' => 'La línea baja en marzo, mayo y junio: en marzo estaba a 18,00 Ƶ, por debajo de los 20,00 Ƶ de enero. Que el precio haya subido no garantiza que siga subiendo, y las acciones pueden dar más que una cuenta de ahorro, pero con ellas también puedes perder dinero.',
            'alt' => 'Gráfico de líneas del precio de una acción de ZedTech a final de cada mes: enero 20,00 Ƶ, febrero 24,00 Ƶ, marzo 18,00 Ƶ, abril 32,00 Ƶ, mayo 26,00 Ƶ, junio 25,00 Ƶ.',
        ],
        [
            'text' => 'Sara tiene 300,00 Ƶ para comprar acciones. ¿Qué opción reparte mejor el riesgo?',
            'options' => ['100,00 Ƶ en cada una: ZedTech, ZedFood y ZedPower', 'Los 300,00 Ƶ en ZedTech, porque su precio subió', '150,00 Ƶ en ZedTech y 150,00 Ƶ en ZedPhone', 'Los 300,00 Ƶ en la empresa con la acción más barata'],
            'why' => 'Tres empresas de tres sectores distintos: si a una le va mal, las otras pueden compensarlo. ZedTech y ZedPhone son las dos de tecnología, así que a menudo suben y bajan a la vez. No pongas todos los huevos en la misma cesta.',
            'alt' => 'Empresas de Zedville y el precio de una acción: ZedTech (tecnología) 25,00 Ƶ, ZedPhone (tecnología) 30,00 Ƶ, ZedFood (alimentación) 10,00 Ƶ, ZedPower (energía) 50,00 Ƶ.',
        ],
    ],
];
