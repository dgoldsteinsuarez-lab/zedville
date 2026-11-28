<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BankController;
use App\Http\Controllers\AutoDebitController;
use App\Http\Controllers\SavingsAccountController;

Route::get('/', [BankController::class, 'index'])->name('index');
Route::post('/', [BankController::class, 'store'])->name('store');
Route::get('/my-account', [BankController::class, 'my_account'])->name('my_account');
Route::get('/transfer', [BankController::class, 'transfer'])->name('transfer');
// the bank's activities on the Money Factory's engine (2026-11-16: "Who charged me this?")
Route::get('/activities/{slug}', [\App\Http\Controllers\MoneyFactoryController::class, 'activity'])->name('activity');
Route::post('/activities/{slug}/answers', [\App\Http\Controllers\MoneyFactoryController::class, 'activityAnswers'])->name('activity.answers');
Route::post('/transfer', [BankController::class, 'transfer_store'])->name('transfer_store');
Route::post('/beneficiary', [BankController::class, 'beneficiary_store'])->name('beneficiary_store');
Route::post('/beneficiary/{beneficiary}/delete', [BankController::class, 'beneficiary_delete'])->name('beneficiary_delete');
Route::post('/transfers/{transfer}/cancel', [BankController::class, 'transfer_cancel'])->name('transfer_cancel');
// the monthly donation to a charity (App\Services\DonationService)
Route::post('/donation', [BankController::class, 'donation_store'])->name('donation_store');
Route::post('/donation/change', [BankController::class, 'donation_change'])->name('donation_change');
// the Intermediate and after: the share of the salary for the Emergency Fund (App\Services\SaverService)
Route::post('/fund-percent', [BankController::class, 'fund_percent'])->name('fund_percent');
// The personal loan, from the Intermediate (App\Services\LoanService)
Route::get('/loans', [\App\Http\Controllers\LoanController::class, 'index'])->name('loans');
Route::post('/loans', [\App\Http\Controllers\LoanController::class, 'store'])->name('loans.store')->middleware('throttle:20,1');
Route::post('/loans/{loan}/cancel', [\App\Http\Controllers\LoanController::class, 'cancel'])->name('loans.cancel')->middleware('throttle:20,1');
Route::post('/loans/{loan}/pay-off', [\App\Http\Controllers\LoanController::class, 'payOff'])->name('loans.payoff')->middleware('throttle:20,1');
// The credit card, from the Intermediate (App\Services\CreditCardService)
Route::get('/credit-card', [\App\Http\Controllers\CreditCardController::class, 'index'])->name('card');
Route::post('/credit-card', [\App\Http\Controllers\CreditCardController::class, 'store'])->name('card.store')->middleware('throttle:20,1');
Route::post('/credit-card/mode', [\App\Http\Controllers\CreditCardController::class, 'mode'])->name('card.mode')->middleware('throttle:20,1');

//Route::get('/pay-bills', [BankController::class, 'pay_bills'])->name('pay_bills');
//Route::post('/pay-bills', [BankController::class, 'storepaybill'])->name('storepaybill');
Route::get('/pay-bills', [BankController::class, 'pay_bills'])->name('pay_bills');
Route::post('/store-pay-bill', [BankController::class, 'store_pay_bill'])->name('store_pay_bill');
//Route::post('/pay-bills', [BankController::class, 'storepaybill'])->name('bank.storepaybill');

Route::get('/statements', [BankController::class, 'bank_statements'])->name('bank_statements');
// the pay slip: gross pay, what is withheld, net pay (2026-11-15: "nómina en el banco")
Route::get('/payslip', [\App\Http\Controllers\PayslipController::class, 'index'])->name('payslip');
Route::get('/view-statements/{year}/{month}', [BankController::class, 'viewStatement'])->name('viewStatement');
Route::get('/help', [BankController::class, 'help'])->name('help');
Route::get('/manage-payee', [BankController::class, 'manage_payee'])->name('manage_payee');
Route::get('/schedule-transfers', [BankController::class, 'schedule_transfers'])->name('schedule_transfers');
Route::get('/recurring-payment', [BankController::class, 'recurring_payment'])->name('recurring_payment');
Route::get('/payment-history', [BankController::class, 'payment_history'])->name('payment_history');
Route::get('/direct-deposite', [BankController::class, 'direct_deposite'])->name('direct_deposite');
Route::get('/direct-deposite-message', [BankController::class, 'direct_deposite_message'])->name('direct_deposite_message');
Route::post('/authorize-direct-deposit', [BankController::class, 'authorize_direct_deposit'])->name('authorize_direct_deposit');
Route::get('/auto-debit-authorization-form', [AutoDebitController::class, 'auto_debit_authorization_form'])->name('auto_debit_authorization_form');
Route::get('/auto-debit-authorization-message', [AutoDebitController::class, 'auto_debit_authorization_message'])->name('auto_debit_authorization_message');
Route::post('/store-auto-debit-authorization-form', [AutoDebitController::class, 'store_auto_debit_authorization_form'])->name('store_auto_debit_authorization_form');
Route::get('/consumer-survey-message', [BankController::class, 'consumer_survey_message'])->name('consumer_survey_message');


Route::get('/eletricity-auto-debit', [AutoDebitController::class, 'eletricity_auto_debit'])->name('eletricity_auto_debit');
Route::get('/internet-auto-debit', [AutoDebitController::class, 'internet_auto_debit'])->name('internet_auto_debit');
Route::get('/school-auto-debit', [AutoDebitController::class, 'school_auto_debit'])->name('school_auto_debit');
Route::get('/water-auto-debit', [AutoDebitController::class, 'water_auto_debit'])->name('water_auto_debit');
Route::post('/store-direct-deposite', [BankController::class, 'store_direct_deposite'])->name('store_direct_deposite');
Route::post('/store-auto-debit', [AutoDebitController::class, 'store_auto_debit'])->name('store_auto_debit');

Route::get('/banks-statement', [BankController::class, 'bank_statement_show'])->name('bank_statement_show');
Route::post('/emengercy-fund-account', [SavingsAccountController::class, 'emengercyfundaccount'])->name('emengercyfundaccount');
Route::post('/money-market-amount', [SavingsAccountController::class, 'moneymarketamount'])->name('moneymarketamount');
// (No penalty page: it charged the month-end penalty on each visit of the last
// day. The penalty is automatic - penalty:apply, or the last-day login.)
Route::post('/update-pin', [BankController::class, 'updatePin'])->name('updatePin');

//Route::get('/banks-account/create', [BankController::class, 'create'])->name('banks.create');
//Route::post('/banks-account', [BankController::class, 'store'])->name('banks.store');
//Route::get('/banks-account/{id}', [BankController::class, 'show'])->name('banks.show');
//Route::get('/banks-account/{id}/edit', [BankController::class, 'edit'])->name('banks.edit');
//Route::put('/banks-account/{id}', [BankController::class, 'update'])->name('banks.update');
//Route::delete('/banks-account/{id}', [BankController::class, 'destroy'])->name('banks.destroy');
