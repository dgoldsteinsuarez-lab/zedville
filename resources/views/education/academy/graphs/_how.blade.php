{{-- What the student sees after answering: right or not yet, the button to go on and what there was to see in the graph;
     for a number, how it is worked out. A hybrid class gets the numbers without the explanation. Expects $question and $right. --}}
<div class="zq-marked"><p @class(['zq-mark', 'is-right' => $right])>{{ $right ? '✓ ' . __('maths.right') : __('maths.wrong') }}</p><button type="button" class="st-btn" data-go>{{ __('learning.next') }}</button></div>
@if ($question['how'])<div class="zq-how">{!! $question['how'] !!}</div>
@elseif (!\App\Support\Hybrid::on())<p class="zq-why">{{ $question['why'] }}</p>@endif
