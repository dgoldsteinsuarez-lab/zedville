<?php

// Bell notifications of the bank, the mood and the badges, written from their source when shown (App\Support\NotificationText).
return [
    'salary_title' => 'Sueldo recibido',
    'money_received_title' => 'Dinero recibido',
    'payment_title' => 'Cargo en tu cuenta',
    'large_payment_title' => 'Cargo importante en tu cuenta',
    'credit_body' => ':description: se han ingresado :amount en tu cuenta corriente.',
    'debit_body' => ':description: se han cargado :amount en tu cuenta corriente.',
    'transfer_done_title' => 'Transferencia enviada',
    'transfer_done_body' => 'Tu transferencia de :amount a :name se ha enviado.',
    'transfer_scheduled_title' => 'Transferencia programada',
    'transfer_scheduled_body' => 'Tu transferencia de :amount a :name se enviará el :date.',
    'standing_order_body' => 'Tu transferencia periódica de :amount a :name empieza el :date.',
    // mood and badges (2026-10-30)
    'mood_title' => 'Ánimo guardado',
    'mood_body' => 'Hemos guardado tu ánimo de hoy: :mood.',
    'vote_title' => 'Voto guardado',
    'vote_body' => 'Hemos guardado tu voto en «:question». Es secreto.',
    'engagement_badge_title' => 'Insignia de Participación conseguida',
    'engagement_badge_body' => '¡Este mes has conseguido la insignia de Participación de nivel :badge!',
    'finhero_badge_title' => 'Insignia FinHero conseguida',
    'finhero_badge_body' => '¡Este mes has conseguido la insignia FinHero de nivel :badge!',
];
