<?php

// The plan of the month: once a month, after the question of the day, the student
// chooses what they will do (App\Services\WantsPlanService, 2026-10-31).
return [
    'title' => 'Dein Plan für :month',
    'subtitle' => 'Was machst du diesen Monat? Wähle einen Plan. Er ist ein Wunsch, also zahlst du ihn von deinem Girokonto.',
    'choose' => 'Diesen Plan wählen',
    'choosing' => 'Wird gespeichert …',
    'cost_line' => ':cost :freq',
    'freq' => [
        '1' => 'einmal',
        '2' => 'jeden zweiten Samstag',
        '4' => 'jeden Samstag',
    ],
    'month_total' => 'Diesen Monat: :n × :cost = :total',
    'today' => 'heute',
    'and' => 'und',
    'day' => ':d.',
    'on_day' => 'am :days :month',
    'on_days' => 'am :days :month',
    'paid_on' => 'Du zahlst :dates.',
    'chosen_title' => 'Gute Wahl!',
    'chosen_text' => 'Diesen Monat: :name.',
    // not enough money: the payment waits ("abbuchen", "Gehaltseingang")
    'waiting_salary' => 'Dein Gehalt ist noch nicht eingegangen, deshalb ist heute nicht genug Geld auf deinem Girokonto. Die :amount werden automatisch abgebucht, wenn dein Gehalt :date eingeht.',
    'waiting_salary_soon' => 'Dein Gehalt ist noch nicht eingegangen, deshalb ist heute nicht genug Geld auf deinem Girokonto. Die :amount werden automatisch abgebucht, sobald dein Gehalt eingeht.',
    'waiting_money' => 'Heute ist nicht genug Geld auf deinem Girokonto. Die :amount werden automatisch abgebucht, sobald genug da ist, spätestens wenn dein nächstes Gehalt :date eingeht.',
    'ok' => 'OK',
    'error' => 'Etwas ist schiefgelaufen. Versuch es noch einmal.',
    'bank_line' => 'Monatsplan: :name',
    'catch_up' => 'Die schon vergangenen Samstage werden heute bezahlt.',
    'paid_today_amount' => 'Heute bezahlt: :amount',
    'cost_once' => ':cost diesen Monat',
    // from the Intermediate on the plan is optional: the money can be saved instead (2026-12-22)
    'subtitle_free' => 'Was machst du diesen Monat? Wähle einen Plan oder spare das Geld. Ein Plan ist ein Wunsch, also zahlst du ihn von deinem Girokonto.',
    'save' => 'Kein Plan: Ich spare',
    'save_text' => 'Du musst keinen Plan wählen. Ohne Plan bleiben dir mindestens :amount zum Sparen.',
    'save_text_hy' => 'Ohne Plan bleiben dir mindestens :amount zum Sparen.',
    'saved_title' => 'Diesen Monat kein Plan',
    'saved_text' => 'Dir bleiben mindestens :amount. Überweise das Geld in der Bank auf eins deiner Sparkonten, bevor du es für etwas anderes ausgibst.',
    'saved_text_hy' => 'Dir bleiben mindestens :amount: Überweise sie in der Bank auf eins deiner Sparkonten.',
    // a new citizen's first month: it can wait until the last day (:date "on 31 December")
    'later' => 'An einem anderen Tag wählen',
    'later_text' => 'Du kannst dir zuerst die Stadt ansehen. Wenn du :date noch keinen Plan hast, berechnet dir das Rathaus eine hohe Strafgebühr.',
    'later_text_hy' => 'Ohne Plan :date: hohe Strafgebühr des Rathauses.',
    // the plan of the month as an activity: its fine when it isn't chosen (MonthEndPenaltyService)
    'activity' => 'Monatsplan',
];
