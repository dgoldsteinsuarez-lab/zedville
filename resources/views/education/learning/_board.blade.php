{{-- One activity of App\Support\Learning on the Education board: $event, the class's calendar event --}}
<a href="{{ \App\Support\Learning::url($event->title) }}">
  <div class="blackboardFiled">
    <div style="font-size: var(--bb-text); text-align: center;">{{ \App\Support\Learning::title($event->title) }}</div>
    @if ($days = $bbDays($event->end->copy()->subDay()))<div class="bb-days">{{ $days }}</div>@endif
  </div>
</a>
