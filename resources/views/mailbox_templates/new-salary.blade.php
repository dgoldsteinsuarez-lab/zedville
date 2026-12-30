{{-- The City Hall's letter when the salary changes (App\Services\NewSalary), rendered in the reader's language when the message is
     opened (App\Models\Mailbox). $month ('Y-m'): the first one with the new salary; $before, $after: a month's salary until then and
     from then on. Hybrid classes: the facts, without the why. --}}
@php
    $label = fn ($locale) => empty($month) ? '' : \Carbon\Carbon::createFromFormat('!Y-m', $month)->locale($locale)->isoFormat('MMMM'); // a hybrid class reads two
    [$before, $after] = [(float) ($before ?? 0), (float) ($after ?? 0)];
    $zeds = fn (float $amount) => \App\Support\Money::said($amount);
@endphp

<p><strong>{{ __('mail.dear', ['name' => $user->display_name]) }}</strong></p>
<p>{{ __('mail.new-salary.what', ['month' => $label, 'before' => $zeds($before), 'after' => $zeds($after)]) }}</p>
@unless (\App\Support\Hybrid::on())
    <p>{{ __('mail.new-salary.why') }}</p>
@endunless
<p>{{ __('mail.new-salary.' . ($after > $before ? 'more' : 'less'), ['extra' => $zeds(abs($after - $before))]) }}</p>
<p><a href="{{ route('bank.index') }}">{{ __('mail.new-salary.link') }}</a></p>
<br>
<p>{{ __('mail.sincerely') }}<br><strong>{{ __('mail.city_hall') }}</strong></p>
