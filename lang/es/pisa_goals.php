<?php

// FinHero Task 25, «Reach your savings goal» (App\Services\Finhero\Pisa\SavingsGoal). Each question's
// right option comes first: the page mixes them for each student. 'alt' describes its picture.
return [
    'title' => 'Alcanza tu meta de ahorro',
    'intro' => 'Para alcanzar una meta de ahorro, tienes que saber cuánto has ahorrado, cuánto te falta y cuánto puedes apartar cada semana o cada mes. Así puedes calcular cuánto tiempo vas a tardar.',
    'help' => [
        'Total ahorrado: suma lo que ahorraste cada mes. Media: divide el total entre el número de meses.',
        'Lo que te falta: el precio de tu meta − lo que ya tienes ahorrado.',
        'El tiempo que necesitas: lo que te falta ÷ lo que ahorras cada mes (o cada semana). Si no sale exacto, redondea hacia arriba: un mes más.',
        'Ejemplo: una meta de 300,00 Ƶ, 120,00 Ƶ ahorrados y 40,00 Ƶ al mes: (300,00 Ƶ − 120,00 Ƶ) ÷ 40,00 Ƶ = 4,5, así que 5 meses.',
        'Con un trabajo: lo que ganas en una semana = horas × lo que cobras por hora + propinas. Si ahorras una parte: el 25 % de 80,00 Ƶ = 20,00 Ƶ a la semana.',
        'Ahorra primero: aparta tu ahorro el día que cobras, antes de gastar. Una meta con precio y fecha es más fácil de alcanzar.',
    ],
    'questions' => [
        [
            'text' => 'Lucas está ahorrando para una bici. El gráfico muestra cuánto ahorró cada mes. ¿En qué mes ahorró más?',
            'options' => ['En mayo', 'En junio', 'En marzo', 'En enero'],
            'why' => 'Mayo tiene la barra más alta: 65,00 Ƶ, más que cualquier otro mes.',
            'alt' => 'Gráfico de barras de lo que ahorró Lucas cada mes: enero 35,00 Ƶ, febrero 25,00 Ƶ, marzo 40,00 Ƶ, abril 30,00 Ƶ, mayo 65,00 Ƶ y junio 45,00 Ƶ.',
        ],
        [
            'text' => '¿Cuánto ha ahorrado Lucas en total en estos seis meses?',
            'options' => ['240,00 Ƶ en total', '65,00 Ƶ en total', '200,00 Ƶ en total', '40,00 Ƶ en total'],
            'why' => 'Suma las seis barras: 35 + 25 + 40 + 30 + 65 + 45 = 240, es decir, 240,00 Ƶ.',
            'alt' => 'Gráfico de barras de lo que ahorró Lucas cada mes: enero 35,00 Ƶ, febrero 25,00 Ƶ, marzo 40,00 Ƶ, abril 30,00 Ƶ, mayo 65,00 Ƶ y junio 45,00 Ƶ.',
        ],
        [
            'text' => '¿Cuánto ahorró Lucas de media cada mes?',
            'options' => ['40,00 Ƶ al mes', '48,00 Ƶ al mes', '45,00 Ƶ al mes', '240,00 Ƶ al mes'],
            'why' => 'Media = total ÷ número de meses: 240,00 Ƶ ÷ 6 = 40,00 Ƶ al mes. Si divides entre 5 (48,00 Ƶ), te dejas un mes.',
            'alt' => 'Gráfico de barras de lo que ahorró Lucas cada mes: enero 35,00 Ƶ, febrero 25,00 Ƶ, marzo 40,00 Ƶ, abril 30,00 Ƶ, mayo 65,00 Ƶ y junio 45,00 Ƶ.',
        ],
        [
            'text' => 'La bici que quiere Lucas cuesta 420,00 Ƶ. A partir de ahora ahorra 45,00 Ƶ cada mes. ¿Cuántos meses más necesita para comprarla?',
            'options' => ['4 meses', '10 meses', '5 meses', '3 meses'],
            'why' => 'Le faltan 420,00 Ƶ − 240,00 Ƶ = 180,00 Ƶ. 180,00 Ƶ ÷ 45,00 Ƶ = 4 meses. Si olvidas lo que ya tiene ahorrado, te salen 10 meses.',
            'alt' => 'La meta de Lucas: una bici de 420,00 Ƶ.',
        ],
        [
            'text' => 'Kai trabaja en una cafetería dos tardes a la semana. Mira los datos de su trabajo. ¿Cuánto gana en una semana, con las propinas?',
            'options' => ['90,00 Ƶ a la semana', '72,00 Ƶ a la semana', '54,00 Ƶ a la semana', '108,00 Ƶ a la semana'],
            'why' => '2 tardes × 4 horas = 8 horas. 8 × 9,00 Ƶ = 72,00 Ƶ. Más 18,00 Ƶ de propinas: 72,00 Ƶ + 18,00 Ƶ = 90,00 Ƶ.',
            'alt' => 'El trabajo de Kai en el Café Luna: 2 tardes a la semana, 4 horas cada tarde, 9,00 Ƶ por hora y 18,00 Ƶ de propinas a la semana.',
        ],
        [
            'text' => 'Kai ahorra el 40 % de todo lo que gana cada semana, propinas incluidas. ¿Cuántas semanas necesita para ahorrar 720,00 Ƶ para un viaje?',
            'options' => ['20 semanas', '25 semanas', '8 semanas', '10 semanas'],
            'why' => 'Gana 90,00 Ƶ a la semana y ahorra el 40 %: 90,00 Ƶ × 40 ÷ 100 = 36,00 Ƶ. 720,00 Ƶ ÷ 36,00 Ƶ = 20 semanas. Sin las propinas, solo ahorraría 28,80 Ƶ a la semana y necesitaría 25 semanas.',
            'alt' => 'El trabajo de Kai en el Café Luna: 2 tardes a la semana, 4 horas cada tarde, 9,00 Ƶ por hora y 18,00 Ƶ de propinas a la semana.',
        ],
    ],
];
