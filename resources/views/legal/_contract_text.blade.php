{{-- The contract itself: the Commission's clauses, word for word, and the annexes filled in. It is kept like this when a school
     signs (App\Models\SchoolContract::sign), so it can't depend on anything outside. Expects $language, $facts and maybe $contract. --}}
@php
    $contract = $contract ?? null;
    $c = __('legal.contract');
    // a company signs through somebody, who is only named in the school's own copy
    $owner = \App\Models\LegalDetail::current();
    $signer = $owner->isCompany() && $contract ? [':signer_position' => $owner->signer_position, ':signer' => $owner->signer_name] : null;
    $h = fn (string $line) => \App\Support\Legal::html($line, $facts, $language);
    $blank = fn (?string $value, string $key) => $value ?: __("legal.blank.$key");
    $person = $contract?->signer_name ? implode(', ', array_filter([$contract->signer_name, $contract->signer_position, $contract->signer_email])) : null;
    $accepted = $contract?->isSigned() ? __('legal.contract.parties.accepted', ['name' => $contract->signer_name, 'position' => $contract->signer_position,
        'date' => \App\Support\Legal::date($contract->accepted_at, $language) . $contract->accepted_at->format(', H:i') . ' (UTC)']) : null;
@endphp
@foreach (\App\Support\Legal::clauses($language) as [$kind, $number, $line])
@switch($kind)
@case('s')<p class="lg-sec">{{ $line }}</p>@break
@case('c')<h2 id="c{{ $number }}">{{ __('legal.contract.clause', ['n' => $number]) }}. {{ $line }}</h2>@break
@case('h')<h3>{{ $number }}. {{ $line }}</h3>@break
@case('p')<p>{{ $line }}</p>@break
@default<p class="lg-{{ $kind }}"><span>{{ $number }}</span>{{ $line }}</p>
@endswitch
@endforeach
<h2 id="parties" class="lg-annex">{{ $c['parties']['title'] }}</h2>
<h3>{{ $c['parties']['controller'] }}</h3>
<table class="lg-table is-rows"><tbody>
    <tr><th scope="row">{{ $c['parties']['name'] }}</th><td>{{ $blank($contract?->school_name, 'signer') }}</td></tr>
    <tr><th scope="row">{{ $c['parties']['address'] }}</th><td>{{ $blank($contract?->school_address, 'signer') }}</td></tr>
    <tr><th scope="row">{{ $c['parties']['contact'] }}</th><td>{{ $blank($person, 'signer') }}</td></tr>
    <tr><th scope="row">{{ $c['parties']['dpo'] }}</th><td>{{ $h(':dpo') }}</td></tr>
    <tr><th scope="row">{{ $c['parties']['signed'] }}</th><td>{{ $blank($accepted, 'signer') }}</td></tr>
</tbody></table>
<h3>{{ $c['parties']['processor'] }}</h3>
<table class="lg-table is-rows"><tbody>
    <tr><th scope="row">{{ $c['parties']['name'] }}</th><td>{{ $h(':owner') }}</td></tr>
    <tr><th scope="row">{{ $c['parties']['address'] }}</th><td>{{ $h(':address') }}</td></tr>
    @foreach (['tax_id', 'registry'] as $detail)@if ($owner->$detail)<tr><th scope="row">{{ __("legal.notice.owner.$detail") }}</th><td>{{ $owner->$detail }}</td></tr>@endif @endforeach
    <tr><th scope="row">{{ $c['parties']['contact'] }}</th><td>{{ $h($signer ? strtr(':signer, :signer_position, :email', $signer) : ':email') }}</td></tr>
    <tr><th scope="row">{{ $c['parties']['signed'] }}</th><td>{{ $h($signer ? strtr($c['parties']['offered_for'], $signer) : $c['parties']['offered']) }}@if ($owner->isCompany() && !$signer) {{ $c['parties']['signer_in_copy'] }}@endif</td></tr>
</tbody></table>
@foreach (['processing', 'measures'] as $annex)
<h2 id="{{ $annex }}">{{ $c[$annex]['title'] }}</h2>
<table class="lg-table is-rows"><tbody>@foreach ($c[$annex]['rows'] as [$head, $cell])<tr><th scope="row">{{ $head }}</th><td>{{ $h($cell) }}</td></tr>@endforeach</tbody></table>
@endforeach
<h2 id="subprocessors">{{ $c['subprocessors']['title'] }}</h2>
<table class="lg-table"><thead><tr>@foreach ($c['subprocessors']['head'] as $head)<th scope="col">{{ $head }}</th>@endforeach</tr></thead>
<tbody>@foreach (\App\Support\Legal::subprocessors() as $company)<tr><td data-head="{{ $c['subprocessors']['head'][0] }}">{{ $company['name'] }}</td><td data-head="{{ $c['subprocessors']['head'][1] }}">{{ $company['address'] }}</td><td data-head="{{ $c['subprocessors']['head'][2] }}">@foreach ($company['does'] as $task){{ $c['subprocessors'][$task] }} @endforeach</td></tr>@endforeach</tbody></table>
<p>{{ $h($c['source']) }}</p>
