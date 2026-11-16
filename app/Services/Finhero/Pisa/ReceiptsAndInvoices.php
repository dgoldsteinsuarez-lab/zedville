<?php

namespace App\Services\Finhero\Pisa;

/**
 * FinHero Task 20, «Tiques y facturas» (Daniel, 2026-11-15: "crear actividades tipo FinHero para estas
 * preguntas de PISA ... de diferentes niveles con ayuda al final, con las imágenes correspondientes"): a till
 * receipt (the total, the money given, the change, why to keep it), an invoice (who sends it and why, the
 * delivery, the VAT, what is already paid, the date to pay by) and checking it for a mistake, when the VAT must
 * be worked out again. PISA 2012's "Invoice" unit (the practice's "The Nimbus Sportswear Invoice" and "The
 * Invoice Mistake"), "Kai's Corner Shop Receipt", and question 7 of the final exam.
 */
class ReceiptsAndInvoices extends PisaTask
{
    public const SLUG = 'receipts';

    public const QUESTIONS = [
        ['pisa' => 1, 'image' => 'receipt'],
        ['pisa' => 1, 'image' => 'receipt'],
        ['pisa' => 2, 'image' => 'return'],
        ['pisa' => 2, 'image' => 'invoice'],
        ['pisa' => 2, 'image' => 'invoice'],
        ['pisa' => 4, 'image' => 'check'],
        ['pisa' => 5, 'image' => 'check'],
    ];
}
