<?php

// «Rutas del comercio»: una tienda pide un producto y hay que comprar sus partes por el mundo (App\Support\TradeRoutes).
// _hy: lo que lee una clase híbrida, en los dos idiomas, en vez del texto más largo.
return [
    'pick' => '¿Qué quieres fabricar?',
    'pick_sub' => 'Compra sus partes por el mundo y haz que lleguen a tiempo.',
    'names' => ['lipstick' => 'Un pintalabios', 'spread' => 'Una crema de cacao', 'jeans' => 'Unos vaqueros', 'phone' => 'Un móvil'],

    // el encargo
    'order' => 'Te llama una tienda',
    'want' => ['lipstick' => 'Necesito :thousand pintalabios', 'spread' => 'Necesito :thousand botes de crema de cacao', 'jeans' => 'Necesito :hundred vaqueros', 'phone' => 'Necesito un móvil nuevo'],
    'pays' => 'Paga',
    'limit' => 'Plazo',
    'factory' => ['lipstick' => 'Fábrica en Italia', 'spread' => 'Fábrica en Canadá', 'jeans' => 'Tela y costura en Bangladés', 'phone' => 'Montaje en la India'],
    'you' => 'Tú compras las partes. Lo que sobre es para ti.',
    'you_hy' => 'Compra las partes: lo que sobra es para ti.',
    'begin' => 'Empezar',

    // cada parte
    'part' => 'Parte :n de :all',
    'parts' => ['wax' => 'Cera de carnauba', 'red' => 'Rojo carmín', 'tube' => 'Tubo de plástico', 'cocoa' => 'Cacao', 'sugar' => 'Azúcar', 'nuts' => 'Avellanas', 'cotton' => 'Algodón', 'dye' => 'Tinte azul', 'zip' => 'Cremallera', 'chip' => 'Chip', 'screen' => 'Pantalla', 'magnets' => 'Imanes'],
    'about' => [
        'wax' => 'Evita que la barra se derrita.', 'red' => 'Sale de un insecto que vive en los cactus.', 'tube' => 'Es la parte más cara.',
        'cocoa' => 'Solo crece cerca del ecuador, con calor y mucha lluvia.', 'cocoa_hy' => 'Solo crece cerca del ecuador.', 'sugar' => '¡Es casi la mitad del bote!', 'nuts' => 'Le dan el sabor.',
        'cotton' => 'Bangladés compra casi todo el suyo en otros países.', 'cotton_hy' => 'Bangladés compra casi todo el suyo en otros países.', 'dye' => 'Es índigo, el azul de los vaqueros.', 'zip' => 'Mira las letras de la tuya.',
        'chip' => 'Es el cerebro del móvil.', 'screen' => 'Corea del Sur y China fabrican casi todas.', 'magnets' => 'Hacen que el móvil suene y vibre.',
    ],
    'where' => '¿Dónde compras? Toca y compara.',
    'where_hy' => 'Toca un país y compara.',
    'where_one' => 'Solo hay un lugar. Tócalo para ver el viaje.',
    'where_one_hy' => 'Toca el país para ver el viaje.',
    'why' => [
        'wax' => ['BR' => 'Su palmera solo crece aquí.'],
        'red' => ['PE' => 'El que más produce del mundo.', 'MX' => 'Aquí ya lo usaban los aztecas.', 'ES' => 'El más cercano y el más caro.'],
        'tube' => ['CN' => 'El más barato y el más lejano.', 'TR' => 'Ni caro ni lejos.', 'DE' => 'Al lado, pero con sueldos altos.'],
        'cocoa' => ['CI' => 'El país que más cultiva.', 'GH' => 'Su vecino, casi al mismo precio.', 'EC' => 'Un cacao con mucho aroma.'],
        'sugar' => ['BR' => 'El país que más azúcar vende.', 'MX' => 'Más cerca y más rápido.'],
        'nuts' => ['TR' => 'Dos de cada tres del mundo son de aquí.', 'US' => 'Crecen casi todas en Oregón.', 'IT' => 'Las del Piamonte son famosas.'],
        'cotton' => ['BR' => 'El país que más algodón vende.', 'BJ' => 'Es lo que más vende este país.', 'IN' => 'Está al lado.'],
        'dye' => ['CN' => 'Índigo hecho en una fábrica.', 'IN' => 'Índigo de una planta, como antes.'],
        'zip' => ['CN' => 'La más barata.', 'JP' => 'Las fabrica YKK: ¿lo pone en la tuya?'],
        'chip' => ['KR' => 'Más barato, pero un día más.', 'TW' => 'Hace 7 de cada 10 de los más avanzados.'],
        'screen' => ['CN' => 'Más barata, pero un día más.', 'KR' => 'Más cara, pero llega antes.'],
        'magnets' => ['CN' => 'Hace 94 de cada 100 del mundo.', 'JP' => 'Uno de los pocos países que también los hacen.'],
    ],
    'buy' => 'Comprar',

    // siempre a la vista: el dinero y el calendario
    'days' => ':n días',
    'one_day' => '1 día',
    'day' => 'Día :n',
    'shop' => 'La tienda paga',
    'left' => 'Para ti',
    'arrives' => 'Llega',

    // todo comprado
    'ready' => '¡Todo comprado!',
    'slowest' => 'Las partes viajan a la vez: hay que esperar a la más lenta.',
    'change' => 'Toca una parte para cambiarla.',
    'on_time' => 'Llega el día :n, a tiempo.',
    'late' => 'Llega :n días tarde: te pagan un :less menos.',
    'late_one' => 'Llega un día tarde: te pagan un :less menos.',
    'cancel' => 'Llega :n días tarde: la tienda ya no lo quiere.',
    'send' => 'Hacer el pedido',

    // lo que sale mal
    'news' => '¡Última hora!',
    'event' => ['lipstick' => '¡Un barco bloquea el canal de Suez!', 'spread' => '¡Una helada en Turquía!', 'jeans' => '¡La India deja de vender su algodón!', 'phone' => '¡China pide un permiso para vender imanes!'],
    'event_say' => [
        'lipstick' => 'Tus tubos tienen que dar la vuelta a África: 12 días más.', 'spread' => 'Se pierde un tercio de las avellanas y suben en todo el mundo.',
        'jeans' => 'Lo guarda para sus propias fábricas. Nadie sabe hasta cuándo.', 'jeans_hy' => 'Nadie sabe hasta cuándo.',
        'phone' => 'El permiso tarda unos 45 días, y tu móvil necesita un imán de :one.', 'phone_hy' => 'El permiso tarda unos 45 días.',
    ],
    'safe' => [
        'lipstick' => 'Tus tubos no pasan por allí. Comprar cerca te costó más, y hoy te protege.', 'lipstick_hy' => 'Tus tubos no pasan por allí.',
        'jeans' => 'Tu algodón no viene de la India: sigue su camino.', 'phone' => 'Tus imanes vienen de Japón. Pagaste :two más, y hoy tu móvil sigue adelante.', 'phone_hy' => 'Tus imanes vienen de Japón.',
    ],
    'do' => '¿Qué haces?',
    'choices' => [
        'lipstick' => ['wait' => 'Esperar al barco', 'plane' => 'Enviar los tubos en avión'], 'spread' => ['pay' => 'Pagar el nuevo precio', 'fewer' => 'Poner menos avellanas'],
        'jeans' => ['wait' => 'Esperar a la India', 'recycled' => 'Usar algodón reciclado'], 'phone' => ['wait' => 'Esperar el permiso', 'design' => 'Diseñar un móvil sin imanes'],
    ],
    'buy_in' => ['BR' => 'Comprar en Brasil', 'JP' => 'Comprar en Japón', 'TR' => 'Comprar en Turquía', 'US' => 'Comprar en Estados Unidos'],
    'unknown' => '¿Qué día?',
    'then' => [
        'lipstick' => ['wait' => 'Es lo más barato, pero la tienda no espera.', 'switch' => 'Cuesta más y llega antes.', 'plane' => 'Vuela por encima del problema: rápido, pero caro.'],
        'spread' => ['pay' => 'Ganas menos, pero sabe igual.', 'switch' => 'Allí también han subido, pero menos.', 'fewer' => 'Hoy ganas más. Si tus clientes lo notan, mañana no vuelven.', 'fewer_hy' => 'Hoy ganas más, pero quizá tus clientes lo noten.'],
        'jeans' => ['wait' => 'Has tenido suerte: solo duró una semana.', 'switch' => 'Más días en el mar, pero llega.', 'recycled' => 'Se hace allí mismo, con ropa vieja.'],
        'phone' => ['wait' => 'El móvil entero espera una parte de :one.', 'switch' => 'Solo :two más, y el móvil sigue adelante.', 'design' => 'Buena idea para el año que viene, no para hoy.'],
    ],
    'real' => [
        'lipstick' => 'En marzo de 2021 el barco Ever Given bloqueó el canal durante seis días. Más de 400 barcos tuvieron que esperar.',
        'spread' => 'En 2025 heló en Turquía. Las avellanas pasaron de 8 a 18 dólares el kilo. En 2026 el precio volvió a bajar.',
        'jeans' => 'La India lo hizo el 5 de marzo de 2012. Bangladés le compraba casi la mitad de su algodón. Una semana después volvió a venderlo.',
        'phone' => 'En mayo de 2025 una fábrica de coches de Ford paró una semana porque no tenía imanes.',
    ],
    'watch' => 'Ver el viaje',

    // el viaje y lo que queda
    'trip' => 'Tu pedido está en camino',
    'making' => 'La fábrica trabaja',
    'earn' => '¡Ganas :zeds!',
    'lose' => 'Pierdes :zeds',
    'rows' => ['pays' => 'La tienda paga', 'late' => 'Por llegar tarde', 'work' => 'La fábrica', 'parts' => 'Las partes', 'event' => 'El imprevisto'],
    'best' => 'Se podían ganar :zeds. ¿Lo intentas otra vez?',
    'best_hy' => 'Se podían ganar :zeds.',
    'most' => 'No se podía ganar más.',

    // un solo país
    'alone' => ['lipstick' => '¿Y si Italia lo hiciera todo?', 'spread' => '¿Y si Canadá lo hiciera todo?', 'jeans' => '¿Y si Estados Unidos lo hiciera todo?', 'phone' => '¿Y si Estados Unidos lo hiciera todo?'],
    'ask' => ['time' => '¿Cuánto tardaría?', 'money' => '¿Cuánto costaría?'],
    'guess' => ['days' => '40 días', 'months' => '4 meses', 'years' => '2 años'],
    'world' => 'Comprando por el mundo',
    'only' => ['lipstick' => 'Solo Italia', 'spread' => 'Solo Canadá', 'jeans' => 'Solo Estados Unidos', 'phone' => 'Solo Estados Unidos'],
    'time' => ['lipstick' => '4 meses', 'spread' => '6 años', 'jeans' => '5 meses', 'phone' => 'más de 3 años'],
    'how' => [
        'lipstick' => 'Habría que criar los insectos, probar otra cera y hacer el molde de los tubos.', 'lipstick_hy' => 'Habría que criar insectos y hacer moldes.',
        'spread' => 'El cacao necesitaría un invernadero con calefacción. Y un avellano tarda seis años en dar fruto.', 'spread_hy' => 'El cacao necesitaría un invernadero con calefacción.',
        'jeans' => 'El algodón cuesta igual en Texas. Lo caro es coser: allí se cobra mucho más.', 'jeans_hy' => 'Lo caro es coser: allí se cobra mucho más.',
        'phone' => 'Habría que construir fábricas nuevas. Solo la de chips tarda 38 meses.', 'phone_hy' => 'Habría que construir fábricas nuevas.',
    ],
    'real_alone' => [
        'lipstick' => 'En 2009 un estudiante fabricó él solo una tostadora, desde el hierro hasta el plástico. Tardó nueve meses y gastó 1.187 libras. En la tienda costaba 4.',
        'spread' => 'En 1776 el economista Adam Smith lo dijo del vino: con invernaderos, Escocia también podría hacerlo, pero costaría 30 veces más.',
        'jeans' => 'Una fábrica de Oklahoma hace allí sus vaqueros: cada uno le cuesta más de 66 dólares. El que cose en Bangladés lo vende a 40.',
        'phone' => 'En 2025 un experto lo calculó para un iPhone hecho solo en Estados Unidos: 3.500 dólares, y no 1.000.',
    ],

    // lo que uno se lleva
    'idea' => [
        'chain' => '¿Barato y lejos, o caro y cerca?', 'special' => 'Cada país vende lo que mejor le sale', 'absolute' => 'Cada país vende lo que mejor le sale',
        'labour' => 'El algodón cuesta casi igual en todas partes', 'comparative' => 'El algodón cuesta casi igual en todas partes', 'neck' => 'Una parte de :one puede parar un móvil de :whole',
    ],
    'idea_say' => [
        'chain' => 'Muchas empresas compran en dos sitios, por si uno falla.',
        'special' => 'Canadá compra el cacao donde crece. Hacerlo todo en casa saldría unas cinco veces más caro.', 'special_hy' => 'Hacerlo todo en casa saldría unas cinco veces más caro.',
        'absolute' => 'Canadá compra el cacao donde crece. Hacerlo todo en casa saldría unas cinco veces más caro.', 'absolute_hy' => 'Hacerlo todo en casa saldría unas cinco veces más caro.',
        'labour' => 'Lo que cambia es lo que cobra quien cose. Eso da trabajo en Bangladés y ropa barata en todo el mundo, pero muchos sueldos son muy bajos.', 'labour_hy' => 'Lo que cambia es lo que cobra quien cose.',
        'comparative' => 'Lo que cambia es lo que cobra quien cose. Eso da trabajo en Bangladés y ropa barata en todo el mundo, pero muchos sueldos son muy bajos.', 'comparative_hy' => 'Lo que cambia es lo que cobra quien cose.',
        'neck' => 'Por eso las empresas buscan más de un vendedor para lo que no puede faltar.', 'neck_hy' => 'Por eso es mejor tener más de un vendedor.',
    ],
    'term' => ['chain' => 'Cadena de suministro', 'special' => 'Especialización', 'absolute' => 'Ventaja absoluta', 'labour' => 'Coste laboral', 'comparative' => 'Ventaja comparativa', 'neck' => 'Cuello de botella'],
    'term_say' => [
        'chain' => 'Todo el camino de un producto, desde sus partes hasta la tienda.', 'special' => 'Dedicarse a lo que uno hace mejor y comprar lo demás.',
        'absolute' => 'Hacer algo con menos recursos que los demás.', 'labour' => 'Lo que cuestan las personas que hacen un producto.',
        'comparative' => 'Dedicarse a aquello por lo que se renuncia a menos. En Estados Unidos, una hora de costura deja sin hacer cosas que valen más.', 'comparative_hy' => 'Dedicarse a aquello por lo que se renuncia a menos.',
        'neck' => 'El punto más estrecho, que frena todo lo demás.',
    ],
    'other' => 'Otro producto',
    'approx' => 'Los precios son aproximados.',

    'places' => ['BD' => 'Bangladés', 'BJ' => 'Benín', 'BR' => 'Brasil', 'CA' => 'Canadá', 'CI' => 'Costa de Marfil', 'CN' => 'China', 'DE' => 'Alemania', 'EC' => 'Ecuador', 'ES' => 'España', 'GH' => 'Ghana', 'IN' => 'India', 'IT' => 'Italia', 'JP' => 'Japón', 'KR' => 'Corea del Sur', 'MX' => 'México', 'PE' => 'Perú', 'TR' => 'Turquía', 'TW' => 'Taiwán', 'US' => 'Estados Unidos'],
    'alt' => [
        'call' => 'Una tendera llama por teléfono desde su tienda, con las estanterías vacías.', 'full' => 'Un repartidor trae las cajas y la tendera celebra: la tienda está llena.', 'late' => 'La tienda sigue vacía. Los clientes preguntan y la tendera mira hacia ellos junto a un reloj.',
        'suez' => 'Un barco enorme, atravesado en el canal de Suez. Los demás esperan en fila.', 'frost' => 'Un agricultor con avellanas en las manos, entre avellanos cubiertos de hielo.', 'cotton' => 'Un guardia cierra el paso a una compradora. Detrás hay un almacén lleno de algodón.',
        'magnet' => 'Una cadena de montaje parada: a los móviles les falta una pieza redonda y la caja está vacía.', 'alone_lipstick' => 'Un chico espera junto a un reloj de arena, entre cactus llenos de insectos rojos.',
        'alone_spread' => 'Árboles de cacao en un invernadero con calefacción, en medio de la nieve.', 'alone_jeans' => 'Una persona cose sola unos vaqueros. La etiqueta marca 66 dólares.', 'alone_phone' => 'Una fábrica de móviles a medio construir, con grúas y una excavadora.',
    ],
];
