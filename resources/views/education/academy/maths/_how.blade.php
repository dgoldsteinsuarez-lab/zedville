{{-- What the student sees after answering: right or not yet, the button to go on (always in sight) and how it is
     worked out. Expects $exercise and $right. --}}
<div class="zm-marked"><p @class(['zm-mark', 'is-right' => $right])>{{ $right ? '✓ ' . __('maths.right') : __('maths.wrong') }}</p><button type="button" class="st-btn" data-go>{{ $right ? __('learning.next') : __('maths.another') }}</button></div>
@foreach ($exercise['how'] as $draw) @include('education.academy.maths._draw') @endforeach
