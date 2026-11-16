<?php

// FinHero Task 20, «Receipts and invoices» (App\Services\Finhero\Pisa\ReceiptsAndInvoices). Each question's right
// option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Tiques y facturas',
    'intro' => 'Un tique muestra lo que acabas de pagar. Una factura te pide que pagues algo que has comprado o un servicio que has recibido: aprende a leer los dos y a comprobar que no tienen errores.',
    'help' => [
        'Un tique de compra muestra lo que has comprado, el TOTAL y cuánto has entregado. El cambio es lo que entregas menos el total: 10,00 Ƶ − 6,50 Ƶ = 3,50 Ƶ.',
        'Guarda los tiques: demuestran lo que compraste y pagaste, y los necesitas para devolver o cambiar algo.',
        'Una factura te pide que pagues. Busca quién la envía, qué compraste, los gastos de envío, el total, lo que ya has pagado y la fecha límite de pago.',
        'Algunas facturas suman el IVA al final, como un % del total sin IVA (la base imponible): el 10 % de 30,00 Ƶ son 3,00 Ƶ, así que pagas 33,00 Ƶ.',
        'Comprueba cada línea antes de pagar. Si una está mal, cambian el total sin IVA, el IVA y el total: vuelve a calcularlos.',
        'En la vida real, cuenta el cambio antes de irte de la caja y pide el tique si no te lo dan.',
    ],
    'questions' => [
        [
            'text' => 'Mia compra material escolar en la Papelería Zedville. ¿Cuánto le cuesta la compra?',
            'options' => ['10,80 Ƶ en total', '20,00 Ƶ en total', '9,90 Ƶ en total', '5,40 Ƶ en total'],
            'why' => 'La línea TOTAL dice 10,80 Ƶ: 3,20 Ƶ + 5,40 Ƶ + 1,30 Ƶ + 0,90 Ƶ. Los 20,00 Ƶ son el dinero que entregó Mia.',
            'alt' => 'Un tique de la Papelería Zedville: cuaderno 3,20 Ƶ, estuche 5,40 Ƶ, barra de pegamento 1,30 Ƶ, regla 0,90 Ƶ. Total 10,80 Ƶ, pagado en efectivo 20,00 Ƶ.',
        ],
        [
            'text' => 'Mia ha pagado con un billete de 20 Ƶ. ¿Cuánto cambio le tienen que dar?',
            'options' => ['9,20 Ƶ de cambio', '10,80 Ƶ de cambio', '10,20 Ƶ de cambio', '30,80 Ƶ de cambio'],
            'why' => 'Cambio = lo que entrega − el total: 20,00 Ƶ − 10,80 Ƶ = 9,20 Ƶ.',
            'alt' => 'Un tique de la Papelería Zedville: cuaderno 3,20 Ƶ, estuche 5,40 Ƶ, barra de pegamento 1,30 Ƶ, regla 0,90 Ƶ. Total 10,80 Ƶ, pagado en efectivo 20,00 Ƶ.',
        ],
        [
            'text' => 'Dos días después, se rompe la cremallera del estuche de Mia. ¿Qué es lo mejor que puede hacer?',
            'options' => ['Volver a la tienda con el estuche y el tique', 'Comprar otro: una vez pagado, la tienda no puede hacer nada', 'Volver sin el tique: la tienda tiene que creerla', 'Tirar el tique: solo servía en la caja'],
            'why' => 'El tique demuestra qué compró Mia, dónde, cuándo y por cuánto. Un estuche que se rompe a los dos días es defectuoso: con el tique, la tienda puede repararlo, cambiarlo o devolverle el dinero.',
            'alt' => 'El estuche con la cremallera rota, junto a su tique: Papelería Zedville, 14 de mayo, estuche 5,40 Ƶ. Hoy es 16 de mayo.',
        ],
        [
            'text' => 'Leo pidió ropa de deporte a ZedSport, una tienda online. Unos días después le llegó esta factura. ¿Por qué se la ha enviado ZedSport?',
            'options' => ['Porque Leo tiene que pagar a ZedSport lo que pidió', 'Porque ZedSport tiene que pagar a Leo', 'Porque Leo ya lo ha pagado todo', 'Porque es un anuncio de ropa nueva'],
            'why' => 'Una factura pide al comprador que pague. «Ya pagado: 0,00 Ƶ» muestra que Leo todavía tiene que pagarle todo a ZedSport.',
            'alt' => 'Una factura de ZedSport a Leo Santos, del 2 de junio: 2 sudaderas a 20,00 Ƶ (40,00 Ƶ), 1 gorra 9,00 Ƶ, gastos de envío 5,00 Ƶ. Total sin IVA 54,00 Ƶ, IVA 10 %: 5,40 Ƶ, total 59,40 Ƶ, ya pagado 0,00 Ƶ. A pagar: 59,40 Ƶ, con fecha límite el 30 de junio.',
        ],
        [
            'text' => '¿Cuánto cobra ZedSport por el envío y hasta cuándo tiene Leo para pagar?',
            'options' => ['5,00 Ƶ, hasta el 30 de junio', '5,00 Ƶ, hasta el 2 de junio', '5,40 Ƶ, hasta el 30 de junio', '59,40 Ƶ, hasta el 30 de junio'],
            'why' => 'La línea de gastos de envío dice 5,00 Ƶ, y la última línea pone la fecha límite de pago: el 30 de junio. El 2 de junio es la fecha de la factura, y 5,40 Ƶ es el IVA.',
            'alt' => 'Una factura de ZedSport a Leo Santos, del 2 de junio: 2 sudaderas a 20,00 Ƶ (40,00 Ƶ), 1 gorra 9,00 Ƶ, gastos de envío 5,00 Ƶ. Total sin IVA 54,00 Ƶ, IVA 10 %: 5,40 Ƶ, total 59,40 Ƶ, ya pagado 0,00 Ƶ. A pagar: 59,40 Ƶ, con fecha límite el 30 de junio.',
        ],
        [
            'text' => 'A Leo solo le llegó una sudadera, pero la factura le cobra dos. Cuando ZedSport la corrija, ¿qué líneas cambian?',
            'options' => ['Las sudaderas, el total sin IVA, el IVA y el total', 'Solo las sudaderas y el total', 'Solo las sudaderas', 'Las sudaderas, los gastos de envío y el total'],
            'why' => 'Las sudaderas bajan a 20,00 Ƶ, así que también baja el total sin IVA. El IVA es el 10 % de ese total, así que cambia, y con él cambia el total a pagar. Los gastos de envío siguen igual.',
            'alt' => 'La factura de ZedSport con la línea de las sudaderas rodeada con un círculo: cobra 2 sudaderas, pero en el paquete llegaron 1 sudadera y 1 gorra.',
        ],
        [
            'text' => '¿Cuál debería ser el total correcto?',
            'options' => ['37,40 Ƶ a pagar', '39,40 Ƶ a pagar', '34,00 Ƶ a pagar', '31,90 Ƶ a pagar'],
            'why' => 'Con una sudadera: 20,00 Ƶ + 9,00 Ƶ + 5,00 Ƶ = 34,00 Ƶ sin IVA. El IVA es el 10 %: 3,40 Ƶ. Total: 34,00 Ƶ + 3,40 Ƶ = 37,40 Ƶ. Restar solo 20,00 Ƶ a 59,40 Ƶ da 39,40 Ƶ: se olvida de que el IVA también baja.',
            'alt' => 'La factura de ZedSport con la línea de las sudaderas rodeada con un círculo: cobra 2 sudaderas, pero en el paquete llegaron 1 sudadera y 1 gorra.',
        ],
    ],
];
