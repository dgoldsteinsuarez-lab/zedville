{{-- The Tax Office's letter with the Intermediate's automatic tax return (App\Services\YouthTax::fileDue), rendered in
     the reader's language when the message is opened (App\Models\Mailbox). $year, $income, $withheld, $due, $refund.
     Hybrid classes: the facts, without the why. --}}
@php
    $pct = fn (float $share) => \App\Services\PriceRise::pct($share * 100, false);
@endphp

<p><strong>{{ __('mail.dear', ['name' => $user->display_name]) }}</strong></p>
<p>{{ __('mail.tax-return.done', ['year' => $year]) }}</p>
<ul>
    <li>{{ __('mail.tax-return.income', ['amount' => zeds((float) $income)]) }}</li>
    <li>{{ __('mail.tax-return.withheld', ['rate' => $pct(\App\Services\YouthTax::WITHHELD), 'amount' => zeds((float) $withheld)]) }}</li>
    <li>{{ __('mail.tax-return.due', ['rate' => $pct(\App\Services\YouthTax::RATE), 'amount' => zeds((float) $due)]) }}</li>
</ul>
<p><strong>{{ (float) $refund > 0 ? __('mail.tax-return.refund', ['amount' => zeds((float) $refund)]) : __('mail.tax-return.nothing') }}</strong></p>
@unless (\App\Support\Hybrid::on())
    <p>{{ __('mail.tax-return.why') }}</p>
@endunless
<br>
<p>{{ __('mail.sincerely') }}<br><strong>{{ __('mail.tax-return.sign') }}</strong></p>
