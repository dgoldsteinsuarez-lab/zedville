@php $owner = \App\Models\LegalDetail::current(); $labels = $text['owner']; @endphp
<h2>{{ $labels['title'] }}</h2>
@if ($owner->isComplete())
    @include('legal._rows', ['rows' => array_values(array_filter([[$labels['name'], ':owner'], [$labels['address'], ':address'], [$labels['country'], ':country'], [$labels['email'], ':email'],
        $owner->tax_id ? [$labels['tax_id'], $owner->tax_id] : null, $owner->registry ? [$labels['registry'], $owner->registry] : null]))])
@else
    <p>{{ $text['pending'] }} {{ $h(':email') }}</p>
@endif
@include('legal._terms')
