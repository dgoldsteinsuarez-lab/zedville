{{-- Everything Zedville keeps about one person, to read, print or save as PDF (App\Http\Controllers\PersonalDataController) --}}
@php
    $t = fn (string $key, array $with = []) => __('personal_data.' . $key, $with);
    $read = fn ($value) => \App\Http\Controllers\PersonalDataController::readable($value);
    $label = fn (string $column) => str_replace('_', ' ', $column);
    $hidden = ['referendum_votes' => 'secret_votes', 'mood_logs' => 'own_moods'];
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $t('title', ['name' => $person->name]) }}</title>
    @include('partials.icons')
    @include('partials.fonts', ['of' => ['manrope']])
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #F2F7F5; color: #1C2B27; font: 500 15px/1.55 Manrope, system-ui, sans-serif; }
        a { color: #016950; }
        .pd { max-width: 1100px; margin: 0 auto; padding: 24px 20px 48px; }
        .pd-top { display: flex; flex-wrap: wrap; gap: 10px 18px; align-items: center; justify-content: space-between; margin-bottom: 18px; }
        .pd-langs { display: flex; gap: 4px; }
        .pd-langs a { padding: 6px 10px; border-radius: 8px; text-decoration: none; font-weight: 700; font-size: 13px; }
        .pd-langs a[aria-current] { background: #016950; color: #fff; }
        .pd-do { display: flex; flex-wrap: wrap; gap: 8px; }
        .pd-btn { border: 1.5px solid #016950; background: #fff; color: #016950; border-radius: 10px; padding: 9px 16px; font: inherit; font-weight: 700; cursor: pointer; text-decoration: none; }
        .pd-btn.is-main { background: #016950; color: #fff; }
        h1 { font-size: 26px; line-height: 1.25; margin: 0 0 6px; }
        .pd-lead { margin: 0 0 6px; max-width: 78ch; } .pd-lead.is-quiet { color: #4F615B; }
        .pd-toc { display: flex; flex-wrap: wrap; gap: 6px 18px; margin: 16px 0 0; padding: 0; list-style: none; font-weight: 700; }
        section { background: #fff; border: 1px solid #D5E3DE; border-radius: 14px; padding: 18px 20px; margin-top: 18px; }
        h2 { font-size: 19px; margin: 0 0 4px; }
        h3 { font-size: 15px; margin: 16px 0 6px; }
        .pd-pairs { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 8px 20px; margin: 0; }
        .pd-pairs dt { color: #4F615B; font-size: 12.5px; } .pd-pairs dd { margin: 0; overflow-wrap: anywhere; }
        .pd-scroll { overflow-x: auto; }
        table { border-collapse: collapse; width: 100%; font-size: 13px; }
        th, td { text-align: left; vertical-align: top; padding: 5px 10px 5px 0; border-bottom: 1px solid #E4EDEA; overflow-wrap: anywhere; min-width: 70px; max-width: 420px; }
        th { color: #4F615B; font-weight: 700; }
        .pd-note { color: #4F615B; margin: 0; }
        footer { margin-top: 22px; }
        @page { margin: 14mm; }
        @media print {
            body { background: #fff; font-size: 8.5pt; } .pd { padding: 0; max-width: none; } .pd-top, .pd-toc { display: none; }
            section { border: 0; border-top: 1px solid #999; border-radius: 0; padding: 10px 0 0; } h1 { font-size: 20px; } h2 { font-size: 15px; } h3 { font-size: 12px; break-after: avoid; }
            table { font-size: 7pt; } th, td { min-width: 0; padding-right: 6px; } tr { break-inside: avoid; } .pd-scroll { overflow: visible; }
        }
    </style>
</head>
<body>
<div class="pd">
    <div class="pd-top">
        <nav class="pd-langs">
            @foreach (config('zedville.languages') as $code => $language)
                <a href="{{ request()->fullUrlWithQuery(['lang' => $code]) }}" lang="{{ $code }}" title="{{ $language }}" @if (app()->getLocale() === $code) aria-current="true" @endif>{{ strtoupper($code) }}</a>
            @endforeach
        </nav>
        <div class="pd-do">
            <a class="pd-btn" href="{{ request()->fullUrlWithQuery(['file' => 1]) }}">{{ $t('file') }}</a>
            <button type="button" class="pd-btn is-main" onclick="window.print()">{{ $t('print') }}</button>
        </div>
    </div>

    <h1>{{ $t('title', ['name' => $person->name]) }}</h1>
    <p class="pd-lead is-quiet">{{ $t('made', ['date' => now()->locale(app()->getLocale())->isoFormat('LL'), 'school' => $school ?: '—']) }}</p>
    <p class="pd-lead">{{ $t('invented') }}</p>
    <p class="pd-lead is-quiet">{{ $t('columns') }}</p>
    <ul class="pd-toc">@foreach ($data as $section => $tables)<li><a href="#{{ $section }}">{{ $t('sections.' . $section) }}</a></li>@endforeach</ul>

    @foreach ($data as $section => $tables)
        <section id="{{ $section }}">
            <h2>{{ $t('sections.' . $section) }}</h2>
            @foreach ($tables as $table => $rows)
                <h3>{{ $t('tables.' . $table) }}</h3>
                @if (isset($rows[0]['how_many']))
                    <p class="pd-note">{{ $t('how_many', ['n' => $rows[0]['how_many']]) }}. {{ $t($hidden[$table]) }}</p>
                @elseif ($rows->count() === 1)
                    <dl class="pd-pairs">@foreach ($rows[0] as $column => $value)<div><dt>{{ $label($column) }}</dt><dd>{{ $read($value) }}</dd></div>@endforeach</dl>
                @else
                    <div class="pd-scroll"><table>
                        <thead><tr>@foreach (array_keys($rows[0]) as $column)<th scope="col">{{ $label($column) }}</th>@endforeach</tr></thead>
                        <tbody>@foreach ($rows as $row)<tr>@foreach ($row as $value)<td>{{ $read($value) }}</td>@endforeach</tr>@endforeach</tbody>
                    </table></div>
                @endif
            @endforeach
        </section>
    @endforeach

    <footer><p class="pd-lead">{{ $t('wrong') }} <a href="{{ route('privacy-policy', ['lang' => app()->getLocale()]) }}">{{ route('privacy-policy') }}</a></p></footer>
</div>
</body>
</html>
