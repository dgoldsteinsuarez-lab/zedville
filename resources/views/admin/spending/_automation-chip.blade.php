{{-- One activity of a month in the Automation. $code, $about ([name, minutes, kind]); with $field it can be
     changed: its name moves it between Required and Optional, × takes it out. --}}
<span class="za-chip za-{{ $about[2] }}" @isset($field) data-code="{{ $code }}" data-min="{{ $about[1] }}" data-kind="{{ $about[2] }}" @endisset>
    @isset($field)
        <input type="hidden" name="{{ $field }}[others][{{ $code }}]" value="{{ $position }}">
        <button type="button" class="za-move" title="Move to {{ $position === 'required' ? 'Optional' : 'Required' }}">{{ $about[0] }}</button><button type="button" class="za-x" title="Take it out" aria-label="Take out {{ $about[0] }}">×</button>
    @else
        {{ $about[0] }}
    @endisset
</span>
