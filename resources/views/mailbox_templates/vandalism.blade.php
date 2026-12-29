{{-- What was broken at a student's home after their class voted against the city's repairs (App\Services\BrokenWindows),
     rendered in the reader's language when the letter is opened (App\Models\Mailbox). $effect: its id. What it costs and
     how it is paid; why it has probably happened - the theory is debated, so it never says it is certain -; and what the
     yes would have cost. Hybrid classes: the facts, without the why. --}}
@php
    $one = \App\Models\VandalismEffect::find($effect ?? 0);
    $expense = $one?->emergency_id ? \App\Models\Emergency::find($one->emergency_id) : null;
    $fee = \App\Services\BrokenWindows::FEE;
@endphp
@if ($one)
    <p><strong>{{ __('mail.dear', ['name' => $user->display_name]) }}</strong></p>
    <p><strong>{{ __('emergency.kinds.' . $one->kind . '.title') }}.</strong> {{ __('emergency.kinds.' . $one->kind . '.text') }}</p>
    <p>{{ $expense
        ? \App\Support\Hybrid::text('mail.vandalism.choose', fn ($l) => ['amount' => zeds($one->amount), 'date' => $expense->due_on->copy()->locale($l)->isoFormat('LL'), 'activity' => __('emergency.title', [], $l)])
        : __('mail.vandalism.taken', ['amount' => zeds($one->amount)]) }}</p>
    @if ($expense)<p><a href="{{ route('emergency.show') }}">{{ __('emergency.title') }}</a></p>@endif
    @unless (\App\Support\Hybrid::on())
        <p><strong>{{ __('mail.vandalism.why_title') }}</strong><br>{{ __('mail.vandalism.why') }} {{ __('mail.vandalism.maybe') }}</p>
    @endunless
    <p>{{ __('mail.vandalism.compare', ['fee' => zeds($fee), 'more' => zeds($one->amount - $fee)]) }}</p>
    <br>
    <p>{{ __('mail.sincerely') }}<br><strong>{{ __('mail.vandalism.sign') }}</strong></p>
@endif
