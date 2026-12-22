<?php

// The plan of the month: once a month, after the question of the day, the student
// chooses what they will do (App\Services\WantsPlanService, 2026-10-31).
return [
    'title' => 'Tu plan para :month',
    'subtitle' => '¿Qué vas a hacer este mes? Elige un plan. Es un deseo, así que lo pagas desde tu cuenta corriente.',
    'choose' => 'Elegir este plan',
    'choosing' => 'Guardando…',
    'cost_line' => ':cost :freq',
    'freq' => [
        '1' => 'una vez',
        '2' => 'cada dos sábados',
        '4' => 'cada sábado',
    ],
    'month_total' => 'Este mes: :n × :cost = :total',
    'today' => 'hoy',
    'and' => 'y',
    'day' => ':d',
    'on_day' => 'el :days de :month',
    'on_days' => 'los días :days de :month',
    'paid_on' => 'Lo pagas :dates.',
    'chosen_title' => '¡Buena elección!',
    'chosen_text' => 'Este mes: :name.',
    // not enough money: the payment waits ("cargo en cuenta", Banco de España; "nómina" as in the bank)
    'waiting_salary' => 'Tu nómina aún no ha llegado, así que hoy no hay suficiente dinero en tu cuenta corriente. Los :amount se cargarán en tu cuenta automáticamente cuando llegue tu nómina, :date.',
    'waiting_salary_soon' => 'Tu nómina aún no ha llegado, así que hoy no hay suficiente dinero en tu cuenta corriente. Los :amount se cargarán en tu cuenta automáticamente cuando llegue tu nómina.',
    'waiting_money' => 'Hoy no hay suficiente dinero en tu cuenta corriente. Los :amount se cargarán en tu cuenta automáticamente en cuanto haya suficiente, como muy tarde cuando llegue tu próxima nómina, :date.',
    'ok' => 'Vale',
    'error' => 'Algo ha fallado. Inténtalo de nuevo.',
    'bank_line' => 'Plan del mes: :name',
    'catch_up' => 'Los sábados que ya han pasado se pagan hoy.',
    'paid_today_amount' => 'Pagado hoy: :amount',
    'cost_once' => ':cost este mes',
    // from the Intermediate on the plan is optional: the money can be saved instead (2026-12-22)
    'subtitle_free' => '¿Qué vas a hacer este mes? Elige un plan o ahorra el dinero. Un plan es un deseo, así que lo pagas desde tu cuenta corriente.',
    'save' => 'Sin plan: lo ahorro',
    'save_text' => 'No es obligatorio elegir. Sin plan, te guardas al menos :amount para ahorrar.',
    'save_text_hy' => 'Sin plan, te guardas al menos :amount para ahorrar.',
    'saved_title' => 'Este mes, sin plan',
    'saved_text' => 'Te guardas al menos :amount. Pásalos a tu ahorro en el banco antes de gastarlos en otra cosa.',
    'saved_text_hy' => 'Te guardas al menos :amount: pásalos a tu ahorro en el banco.',
    // a new citizen's first month: it can wait until the last day (:date "on 31 December")
    'later' => 'Elegir otro día',
    'later_text' => 'Primero puedes conocer la ciudad. Si :date sigues sin plan, el ayuntamiento te cobrará una multa alta.',
    'later_text_hy' => 'Sin plan :date: multa alta del ayuntamiento.',
    // the plan of the month as an activity: its fine when it isn't chosen (MonthEndPenaltyService)
    'activity' => 'Plan del mes',
];
