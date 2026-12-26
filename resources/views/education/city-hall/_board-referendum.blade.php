{{-- The city's referendum on the Education board, while it waits for the student ($referendumActivity, App\Services\ReferendumActivity::board) --}}
<a href="{{ $referendumActivity->url }}">
  <div class="blackboardFiled">
    <div style="font-size: var(--bb-text); text-align: center;">🗳️ {{ __('referendums.activity', ['question' => $referendumActivity->question]) }}</div>
    @if ($days = $bbDays($referendumActivity->until))<div class="bb-days">{{ $days }}</div>@endif
  </div>
</a>
