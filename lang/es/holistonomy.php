<?php

// Holistonomy (HolistonomyController, App\Support\Dominoes): 26 chains of the economy as dominoes. Each chain has
// its name and when it happened, five dominoes and two other endings (what falls | why, in one short sentence), and
// one that doesn't fall.
return [
    'name' => 'Holistonomía',
    'sub' => 'El efecto dominó de la economía',
    'lead' => 'En la economía todo está conectado: un cambio provoca otro.',
    'word' => 'Holístico + economía: mirar el conjunto, no una sola pieza.',
    'parts' => [
        'world' => 'El mundo',
        'firms' => 'Empresas e inventos',
        'choose' => 'Elegir bien',
        'future' => 'Pensar a largo plazo',
        'city' => 'Vivir juntos',
    ],
    'pick' => 'Elige un tema: verás un cambio y lo que provoca.',
    'found' => ':n de :all cadenas descubiertas',
    'groups' => [
        'food' => 'Comida y campo',
        'energy' => 'Energía y transporte',
        'tech' => 'Tecnología y moda',
        'money' => 'Dinero y gobierno',
        'mining' => 'Minería',
    ],
    'next' => '¿Qué provoca esto?',
    'yes' => '¡Sí!',
    'later' => 'Eso también pasa, pero más tarde. ¿Qué pasa antes?',
    'side' => '¡Buen ojo! Esto también pasa.',
    'no' => 'No, eso no pasa. Lee otra vez la última ficha.',
    'done' => '¡Has completado la cadena!',
    'path' => 'Empezó con «:a» y acabó con «:b».',
    'more' => 'Esto también pasa',
    'again' => 'Jugar otra vez',
    'other' => 'Elegir otra cosa',
    'case' => 'El detective',
    'case_text' => 'Estas son las dos últimas consecuencias. ¿Con qué empezó todo?',
    'case_yes' => '¡Caso resuelto! Empezó aquí.',
    'case_no' => 'No, no fue eso. Prueba con otra.',
    'case_see' => 'Ver la cadena',
    'case_new' => 'Otro caso',
    'real' => 'La mayoría de estas cadenas pasaron de verdad.',
    'chains' => [
        'gas' => [
            'name' => 'Gas', 'when' => 'Europa, 2021-2022',
            'falls' => [
                ['Falta gas', 'Llega menos gas de fuera.'],
                ['El abono cuesta más', 'Se fabrica con gas.'],
                ['Los agricultores abonan menos', 'Les sale demasiado caro.'],
                ['Crece menos maíz y trigo', 'Las plantas necesitan ese alimento.'],
                ['El pan y la carne cuestan más', 'Con el trigo se hace pan y el maíz alimenta a los animales.'],
            ],
            'also' => [
                ['Los refrescos se quedan sin burbujas', 'Su CO₂ sale de las fábricas de abono.'],
                ['Se siembra más soja', 'Casi no necesita ese abono.'],
            ],
            'stays' => 'El pan baja de precio',
        ],
        'coffee' => [
            'name' => 'Café', 'when' => 'Brasil, julio de 2021',
            'falls' => [
                ['Una helada quema los cafetos', 'El café no aguanta el hielo.'],
                ['Al año siguiente hay menos café', 'Un cafeto dañado tarda años en recuperarse.'],
                ['El café en grano cuesta más', 'Se pide el mismo café y hay menos.'],
                ['Tu taza de café cuesta más', 'La cafetería tiene que comprar ese grano.'],
                ['Algunas personas se pasan al té', 'Cuando algo sube, buscamos otra cosa.'],
            ],
            'also' => [
                ['Otros países cafeteros ganan más', 'Venden al precio nuevo, más alto.'],
                ['Mismo precio y menos café en el paquete', 'Este truco se llama reduflación.'],
            ],
            'stays' => 'Las cafeterías regalan el café',
        ],
        'cocoa' => [
            'name' => 'Cacao', 'when' => 'África Occidental, 2023-2024',
            'falls' => [
                ['La lluvia y una enfermedad dañan los árboles de cacao', 'De allí sale la mayor parte del cacao del mundo.'],
                ['La cosecha es mucho más pequeña', 'Los árboles enfermos dan menos fruto.'],
                ['El cacao llega a un precio récord', 'Todos los chocolateros quieren el poco que hay.'],
                ['El chocolate cuesta más', 'El cacao es su ingrediente principal.'],
                ['Las tabletas son más pequeñas', 'Las marcas no quieren subir mucho el precio.'],
            ],
            'also' => [
                ['Más galleta y menos cacao', 'La galleta y los rellenos son más baratos.'],
                ['Se plantan más árboles de cacao', 'En unos años habrá más cacao.'],
            ],
            'stays' => 'El chocolate baja de precio',
        ],
        'eggs' => [
            'name' => 'Huevos', 'when' => 'Estados Unidos, 2022-2023',
            'falls' => [
                ['La gripe aviar llega a las granjas', 'Las aves salvajes pasan el virus a las gallinas.'],
                ['Hay millones de gallinas menos', 'Las granjas tienen que frenar el virus.'],
                ['Hay muchos menos huevos', 'Una gallina joven tarda meses en poner.'],
                ['Los huevos cuestan mucho más', 'Casi todo el mundo los sigue comprando.'],
                ['Los pasteles cuestan más', 'Las pastelerías usan huevo en casi todo.'],
            ],
            'also' => [
                ['Vienen huevos de otros países', 'Los de casa no bastan.'],
                ['Se compran más legumbres y pollo', 'La gente busca otras proteínas.'],
            ],
            'stays' => 'La tortilla baja de precio',
        ],
        'bees' => [
            'name' => 'Abejas', 'when' => 'En todo el mundo',
            'falls' => [
                ['Mueren muchas abejas', 'Las dañan pesticidas, parásitos y enfermedades.'],
                ['Menos flores reciben polen', 'Las abejas lo llevan de flor en flor.'],
                ['Almendros y manzanos dan menos', 'Una flor sin polen no da fruto.'],
                ['Las almendras y las manzanas cuestan más', 'Hay menos para todos.'],
                ['La bebida de almendra cuesta más', 'Se hace con almendras.'],
            ],
            'also' => [
                ['Los agricultores alquilan colmenas', 'En California, los camiones llevan abejas a los almendros.'],
                ['Hay menos miel', 'Menos abejas hacen menos miel.'],
            ],
            'stays' => 'La fruta baja de precio',
        ],
        'oil' => [
            'name' => 'Petróleo', 'when' => 'Ha pasado muchas veces',
            'falls' => [
                ['El petróleo cuesta más', 'Los países que lo producen sacan menos.'],
                ['La gasolina cuesta más', 'Se hace con petróleo.'],
                ['Transportar las cosas cuesta más', 'Camiones, barcos y aviones gastan combustible.'],
                ['Casi todo cuesta un poco más', 'Lo que compras ha viajado hasta la tienda. Esto es inflación.'],
                ['El banco central sube los tipos de interés', 'Quiere frenar la inflación.'],
            ],
            'also' => [
                ['Más gente va en autobús', 'Cuesta menos que el coche.'],
                ['Volar cuesta más', 'Los aviones vuelan con combustible del petróleo.'],
            ],
            'stays' => 'Los paquetes viajan gratis',
        ],
        'suez' => [
            'name' => 'Barco de contenedores', 'when' => 'Canal de Suez, marzo de 2021',
            'falls' => [
                ['Un barco gigante bloquea el canal', 'Se queda atascado seis días.'],
                ['Cientos de barcos esperan', 'El otro camino da la vuelta a toda África.'],
                ['Todo llega con semanas de retraso', 'El viaje es más largo y faltan contenedores.'],
                ['Faltan muebles y ropa en las tiendas', 'Muchos vienen en esos barcos.'],
                ['Algunos precios suben', 'Hay menos que vender y el transporte costó más.'],
            ],
            'also' => [
                ['Algunas fábricas paran', 'Están esperando piezas.'],
                ['Las navieras ganan más', 'Cobran más por cada contenedor.'],
            ],
            'stays' => 'A las tiendas les sobran juguetes',
        ],
        'rhine' => [
            'name' => 'Río', 'when' => 'Alemania, 2018 y 2022',
            'falls' => [
                ['El río Rin lleva muy poca agua', 'El verano es muy seco.'],
                ['Los barcos cargan solo una parte', 'Si van llenos, tocan el fondo.'],
                ['Llevar combustible por el río cuesta más', 'Hacen falta más viajes para lo mismo.'],
                ['La gasolina cuesta más en el sur de Alemania', 'Allí llega menos combustible.'],
                ['Algunas fábricas producen menos', 'Sus materiales no llegan a tiempo.'],
            ],
            'also' => [
                ['La carga va en tren y en camión', 'Cuestan más que el barco.'],
                ['Algunas centrales dan menos electricidad', 'Se enfrían con el agua del río.'],
            ],
            'stays' => 'Los barcos van más rápido',
        ],
        'lithium' => [
            'name' => 'Litio', 'when' => 'Imagínatelo',
            'falls' => [
                ['Se descubre una gran mina de litio', 'Las baterías necesitan este metal.'],
                ['Años después, el litio cuesta menos', 'La mina ya funciona y hay mucho más.'],
                ['Las baterías cuestan menos', 'El litio es una parte importante de su coste.'],
                ['Los coches eléctricos cuestan menos', 'La batería es una de sus piezas más caras.'],
                ['Se compra menos gasolina', 'Más gente conduce un coche eléctrico.'],
            ],
            'also' => [
                ['Crece el pueblo de la mina', 'Llegan empleo y carreteras. Hay que cuidar el agua.'],
                ['Hay electricidad solar también de noche', 'Las baterías la guardan hasta entonces.'],
            ],
            'stays' => 'Las baterías cuestan más',
        ],
        'heat' => [
            'name' => 'Ola de calor', 'when' => 'Cualquier verano muy caluroso',
            'falls' => [
                ['Llega una ola de calor', 'Días de muchísimo calor, durante semanas.'],
                ['Todos encienden el aire acondicionado', 'Hace demasiado calor en casas y tiendas.'],
                ['Gastamos mucha más electricidad', 'Millones de aparatos funcionan a la vez.'],
                ['La electricidad cuesta más en las horas punta', 'Hay que encender centrales más caras.'],
                ['Algunas fábricas bajan el ritmo', 'A ese precio no les compensa.'],
            ],
            'also' => [
                ['Las centrales nucleares producen menos', 'Los ríos calientes las enfrían mal (Francia, 2022).'],
                ['Se agotan ventiladores y helados', 'Todo el mundo quiere refrescarse.'],
            ],
            'stays' => 'La electricidad es gratis',
        ],
        'chips' => [
            'name' => 'Chips', 'when' => 'En todo el mundo, 2021',
            'falls' => [
                ['La mejor fábrica de chips se para', 'Basta un terremoto o un apagón.'],
                ['Faltan chips', 'Casi nadie más sabe fabricarlos.'],
                ['Se hacen menos coches nuevos', 'Un coche lleva cientos de chips.'],
                ['Los coches usados cuestan más', 'Quien no encuentra uno nuevo busca uno usado.'],
                ['Las familias esperan para cambiar de coche', 'Están caros y tardan meses en llegar.'],
            ],
            'also' => [
                ['Las consolas se revenden más caras', 'Hay menos de las que se quieren comprar.'],
                ['La IA cuesta más', 'Sus centros de datos necesitan esos chips.'],
            ],
            'stays' => 'Sobran coches nuevos en las tiendas',
        ],
        'shares' => [
            'name' => 'Acciones', 'when' => 'Imagínatelo',
            'falls' => [
                ['Se va el fundador de una empresa de chips', 'Era quien unía a todos los equipos.'],
                ['Los inversores empiezan a dudar', '¿Quién dirigirá ahora la empresa?'],
                ['Las acciones de la empresa bajan', 'Su precio refleja lo que se espera que gane la empresa.'],
                ['Los fondos de inversión valen menos', 'Son dueños de una parte de la empresa.'],
                ['Algunos planes de pensiones valen menos', 'Ese dinero está invertido en los fondos.'],
            ],
            'also' => [
                ['Los proveedores piden contratos escritos', 'Con el fundador bastaba la palabra.'],
                ['Los clientes de la empresa diseñan sus propios chips', 'No quieren depender de ella.'],
            ],
            'stays' => 'Las acciones de la empresa llegan a un récord',
        ],
        'ai' => [
            'name' => 'Inteligencia artificial', 'when' => 'Ahora',
            'falls' => [
                ['Una IA hace en minutos el trabajo de días', 'Ha aprendido de millones de textos.'],
                ['Las empresas necesitan menos gente para esas tareas', 'La máquina hace una parte.'],
                ['Las empresas buscan personas que sepan revisar la IA', 'La IA se equivoca.'],
                ['Más gente hace cursos', 'Se preparan para los trabajos nuevos.'],
                ['Aparecen profesiones nuevas', 'Cada tecnología trae algunas.'],
            ],
            'also' => [
                ['Traducir cuesta menos', 'Se tarda mucho menos.'],
                ['Los centros de datos gastan más electricidad', 'Funcionan día y noche.'],
            ],
            'stays' => 'Ya nadie necesita estudiar',
        ],
        'trainers' => [
            'name' => 'Zapatillas', 'when' => 'En tu móvil',
            'falls' => [
                ['Alguien famoso lleva estas zapatillas', 'Le siguen millones de personas.'],
                ['Las zapatillas se hacen virales', 'Las redes extienden una moda en días.'],
                ['Las zapatillas se agotan', 'La marca hizo las de siempre.'],
                ['Se revenden por el doble de su precio', 'Hay más gente que las quiere que pares.'],
                ['La marca fabrica muchas más', 'Pero las fábricas tardan meses.'],
            ],
            'also' => [
                ['Aparecen copias falsas y estafas', 'Hay quien se aprovecha de las prisas.'],
                ['Las zapatillas acaban en las rebajas', 'La moda pasa y sobran pares.'],
            ],
            'stays' => 'La marca regala las zapatillas',
        ],
        'cotton' => [
            'name' => 'Algodón', 'when' => 'Cuando no llueve',
            'falls' => [
                ['La sequía arruina el algodón', 'El algodón necesita mucha agua.'],
                ['El algodón cuesta más', 'Hay menos.'],
                ['Las camisetas y los vaqueros cuestan más', 'Están hechos de algodón.'],
                ['Las marcas usan más poliéster', 'Es más barato y no crece en el campo.'],
                ['Hace falta más petróleo', 'El poliéster sale del petróleo.'],
            ],
            'also' => [
                ['Se vende más ropa de segunda mano', 'Cuesta menos.'],
                ['Otros países plantan algodón', 'En un año, su precio baja.'],
            ],
            'stays' => 'Los vaqueros bajan de precio',
        ],
        'rates' => [
            'name' => 'Tipos de interés', 'when' => 'Cuando los precios suben demasiado rápido',
            'falls' => [
                ['El banco central sube los tipos de interés', 'Quiere frenar la inflación.'],
                ['Préstamos e hipotecas cuestan más', 'Los bancos prestan a un interés más alto.'],
                ['Se venden menos casas y coches', 'Las cuotas son demasiado altas para muchos.'],
                ['Se construyen menos casas', 'Las constructoras venden menos y contratan menos.'],
                ['La inflación se frena', 'Con menos gasto, los precios suben más despacio.'],
            ],
            'also' => [
                ['Los ahorradores ganan más intereses', 'El banco paga más por su dinero.'],
                ['La moneda se hace más fuerte', 'Atrae dinero de fuera.'],
            ],
            'stays' => 'Los préstamos cuestan menos',
        ],
        'zed' => [
            'name' => 'El zed', 'when' => 'Zedland',
            'falls' => [
                ['El zed vale menos frente a otras monedas', 'Por ejemplo, porque bajan los tipos de interés.'],
                ['Los móviles y el combustible de fuera cuestan más', 'Se pagan con moneda extranjera.'],
                ['Las tiendas suben el precio de esos productos', 'A ellas también les cuestan más.'],
                ['Zedland es más barata para los turistas', 'Con su dinero compran más zeds.'],
                ['Los hoteles se llenan y contratan a gente', 'Vienen más turistas.'],
            ],
            'also' => [
                ['Zedland vende más en el extranjero', 'Allí sus productos son más baratos.'],
                ['Viajar fuera cuesta más', 'Allí tus zeds compran menos.'],
            ],
            'stays' => 'Los móviles de fuera cuestan menos',
        ],
        'sugar' => [
            'name' => 'Refrescos', 'when' => 'Reino Unido, 2018',
            'falls' => [
                ['Un impuesto a los refrescos con mucho azúcar', 'El gobierno quiere que se tome menos azúcar.'],
                ['Esos refrescos cuestan más', 'El fabricante suma el impuesto al precio.'],
                ['La gente compra menos refrescos', 'Cuando algo sube de precio, compramos menos.'],
                ['Los fabricantes quitan azúcar', 'Con menos azúcar no pagan el impuesto.'],
                ['La gente toma menos azúcar', 'Las mismas bebidas llevan menos.'],
            ],
            'also' => [
                ['El impuesto paga deporte en los colegios', 'El dinero es para todos.'],
                ['Se venden más agua y bebidas sin azúcar', 'No pagan el impuesto.'],
            ],
            'stays' => 'Los refrescos con azúcar cuestan menos',
        ],
        'wage' => [
            'name' => 'Salario mínimo', 'when' => 'En muchos países',
            'falls' => [
                ['Sube el salario mínimo', 'El sueldo más bajo tiene que dar para vivir.'],
                ['Cada empleado le cuesta más a la empresa', 'Paga más a quien cobraba el mínimo.'],
                ['Algunos restaurantes suben precios', 'Sus clientes pagan una parte del coste.'],
                ['Otros restaurantes ponen pantallas para pedir', 'Necesitan menos gente para lo mismo.'],
                ['Las tiendas venden más', 'Quien cobra el mínimo tiene más para gastar.'],
            ],
            'also' => [
                ['Algunas empresas pequeñas contratan menos', 'No pueden pagar más.'],
                ['La gente cambia menos de trabajo', 'Está más contenta con su sueldo.'],
            ],
            'stays' => 'Las empresas pagan menos a su gente',
        ],
        'wheat' => [
            'name' => 'Trigo', 'when' => 'Ucrania, 2022',
            'falls' => [
                ['La guerra bloquea los puertos', 'El trigo salía en barco.'],
                ['Llega mucho menos trigo al mundo', 'No puede salir del país.'],
                ['El trigo cuesta más en todas partes', 'Muchos países lo compraban allí.'],
                ['El pan y la pasta cuestan más', 'Están hechos de trigo.'],
                ['A algunas familias no les llega para comer', 'En los países pobres, la comida se lleva casi todo su dinero.'],
            ],
            'also' => [
                ['Otros países con trigo ganan más', 'Venden al precio nuevo, más alto.'],
                ['Algunos gobiernos ayudan a pagar el pan', 'Gastan más de su presupuesto.'],
            ],
            'stays' => 'La pasta baja de precio',
        ],
        'washers' => [
            'name' => 'Lavadoras', 'when' => 'Estados Unidos, 2018',
            'falls' => [
                ['Un impuesto a las lavadoras de fuera', 'Un arancel es un impuesto a lo que llega de otros países.'],
                ['Las lavadoras de fuera cuestan más', 'La tienda paga el impuesto y lo suma al precio.'],
                ['Las lavadoras hechas en el país también cuestan más', 'Con menos competencia, sus fábricas pueden cobrar más.'],
                ['Hasta las secadoras cuestan más', 'Se venden junto con las lavadoras.'],
                ['Cada empleo nuevo sale carísimo', 'Unos 1.800 empleos, y cada uno costó a los compradores unos 815.000 dólares al año.'],
            ],
            'also' => [
                ['Las fábricas contratan a más gente', 'Venden más lavadoras hechas en casa.'],
                ['El Estado recauda más', 'El impuesto se paga en la frontera.'],
            ],
            'stays' => 'Las lavadoras bajan de precio',
        ],
        'copper' => [
            'name' => 'Mina de cobre', 'when' => 'Panamá, noviembre de 2023',
            'falls' => [
                ['Cierra una gran mina de cobre', 'La Corte Suprema dice que su contrato va contra la Constitución.'],
                ['Miles de personas pierden su trabajo', 'La mina y sus proveedores daban empleo a unas 40.000.'],
                ['Panamá vende mucho menos a otros países', 'La mina era el 5 % de toda su economía.'],
                ['Baja la nota de crédito del país', 'Entran menos impuestos y quien le presta duda más.'],
                ['Pedir prestado le cuesta más al país', 'Quien le presta pide más interés.'],
            ],
            'also' => [
                ['Las fundiciones compiten por el cobre', 'Algunas de China producen menos (2024).'],
                ['Las tiendas de la zona venden menos', 'Los mineros eran sus clientes.'],
            ],
            'stays' => 'Entra más dinero de impuestos',
        ],
        'strike' => [
            'name' => 'Huelga de mineros', 'when' => 'Chile, 2017',
            'falls' => [
                ['Huelga en la mayor mina de cobre del mundo', 'Trabajadores y empresa no se ponen de acuerdo en el sueldo.'],
                ['La mina se para', 'Nadie saca el cobre.'],
                ['El cobre cuesta más', 'Los compradores temen que falte.'],
                ['La economía de Chile casi no crece', 'El cobre es lo que más vende fuera.'],
                ['La empresa y los trabajadores pierden dinero', 'A los 43 días vuelven con el contrato antiguo.'],
            ],
            'also' => [
                ['El precio vuelve a bajar pronto', 'Había mucho cobre guardado en los almacenes.'],
                ['Otras minas de cobre ganan más', 'Venden al precio nuevo, más alto.'],
            ],
            'stays' => 'La mina trabaja más rápido',
        ],
        'iron' => [
            'name' => 'Hierro', 'when' => 'Brasil, enero de 2019',
            'falls' => [
                ['Se rompe la presa de una mina de hierro', 'Mueren más de 270 personas. Era un tipo de presa barato y menos seguro.'],
                ['El gobierno prohíbe esas presas', 'La empresa tiene que parar varias minas.'],
                ['Sale mucho menos hierro de Brasil', 'La empresa era la mayor productora del mundo.'],
                ['El hierro cuesta mucho más', 'De 70 a más de 120 dólares la tonelada.'],
                ['Las minas de Australia ganan más', 'Venden el mismo hierro más caro.'],
            ],
            'also' => [
                ['Las acerías ganan menos', 'Su material principal cuesta más.'],
                ['La empresa paga por los daños', 'Unos 7.000 millones de dólares (2021).'],
            ],
            'stays' => 'El hierro baja de precio',
        ],
        'ecar' => [
            'name' => 'Coches eléctricos', 'when' => 'En todo el mundo, 2021-2023',
            'falls' => [
                ['Se venden muchos más coches eléctricos', 'Muchos gobiernos ayudan a comprarlos.'],
                ['Las fábricas de baterías necesitan más litio', 'Abrir una mina nueva lleva años.'],
                ['El litio cuesta diez veces más', 'Todos quieren el poco que hay.'],
                ['Se abren minas nuevas', 'A ese precio, el litio da mucho dinero.'],
                ['El precio del litio cae casi un 90 %', 'Todo el litio nuevo llega a la vez.'],
            ],
            'also' => [
                ['Las baterías cuestan más', 'Por primera vez desde 2010 (2022).'],
                ['Algunas minas cierran', 'A ese precio pierden dinero (2024).'],
            ],
            'stays' => 'Nadie quiere litio',
        ],
        'magnets' => [
            'name' => 'Imanes', 'when' => 'Suecia, enero de 2023',
            'falls' => [
                ['Se descubren tierras raras en Suecia', 'Con ellas se hacen los imanes de coches eléctricos y molinos de viento.'],
                ['La mina tardará de 10 a 15 años', 'Primero van los estudios y los permisos.'],
                ['Europa sigue comprando a China', 'China fabrica más del 90 % de estos imanes.'],
                ['China vende muchos menos imanes', 'Desde abril de 2025 hace falta un permiso.'],
                ['Algunas fábricas de coches paran', 'Cada coche lleva muchos imanes pequeños.'],
            ],
            'also' => [
                ['Una ley europea acelera algunas minas', 'Sus permisos tardan unos dos años (2024).'],
                ['Fábricas nuevas en Europa y Estados Unidos', 'Cuestan más, pero dependen menos de China.'],
            ],
            'stays' => 'Europa vende sus imanes a China',
        ],
    ],
];
