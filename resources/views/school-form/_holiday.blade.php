{{-- One school holiday in the form: its name, first and last day. Expects $i and $holiday (empty for a new row). --}}
<div class="sf-holiday" data-holiday>
    <div class="sf-f"><label for="h{{ $i }}-name">{{ __('school_form.school.holiday_name') }}</label><input id="h{{ $i }}-name" name="school[holidays][{{ $i }}][name]" value="{{ $holiday['name'] ?? '' }}" maxlength="80" list="sf-holiday-names" placeholder="{{ __('school_form.school.holiday_names')[0] }}" autocomplete="off"></div>
    <div class="sf-f"><label for="h{{ $i }}-first">{{ __('school_form.school.holiday_first') }}</label><input id="h{{ $i }}-first" name="school[holidays][{{ $i }}][start_date]" type="date" value="{{ $holiday['start_date'] ?? '' }}"></div>
    <div class="sf-f"><label for="h{{ $i }}-last">{{ __('school_form.school.holiday_last') }}</label><input id="h{{ $i }}-last" name="school[holidays][{{ $i }}][end_date]" type="date" value="{{ $holiday['end_date'] ?? '' }}"></div>
    <button type="button" class="sf-x" data-remove-holiday aria-label="{{ __('school_form.school.holiday_remove') }}" title="{{ __('school_form.school.holiday_remove') }}">×<span> {{ __('school_form.school.holiday_remove') }}</span></button>
</div>
