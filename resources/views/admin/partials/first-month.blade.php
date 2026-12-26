{{-- A class's first month in Zedville (App\Models\SchoolClass::beginIn): with its school year, or in the middle of it. $id: the field's. --}}
<div class="form-group mab-20">
    <label for="{{ $id }}" class="form-label">Its Month 1 in Zedville</label>
    <select class="form-control" name="first_month" id="{{ $id }}">
        <option value="">With its school year</option>
        @for ($i = -5; $i <= 8; $i++)
            @php $month = now()->startOfMonth()->addMonths($i); @endphp
            <option value="{{ $month->format('Y-m') }}">{{ $month->format('F Y') }}</option>
        @endfor
    </select>
    <small class="text-muted">For a class that begins later, in February for example: its questions begin with Month 1 then. The next school year it goes with its school again. The automation puts it by itself.</small>
</div>
