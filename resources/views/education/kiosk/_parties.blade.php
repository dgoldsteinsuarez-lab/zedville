{{-- The two parties, with the same space and the same questions for each: what they believe, what it would cost and their weak point. --}}
<div class="zy-parties">
    @foreach (App\Support\Kiosk::PARTIES as $party => [$paper, , $sign])
        <article class="zy-party is-{{ $party }}">
            <header><x-icon3d :e="$sign" /><div><h3>{{ __("kiosk.parties.$party.name") }}</h3><p>{{ __("kiosk.parties.$party.motto") }}</p></div></header>
            <dl>
                @foreach (['taxes', 'state', 'says', 'weak'] as $row)<div><dt>{{ __("kiosk.label.$row") }}</dt><dd>{{ __("kiosk.parties.$party.$row") }}</dd></div>@endforeach
                <div><dt>{{ __('kiosk.label.paper') }}</dt><dd><span class="zy-paper is-{{ $paper }}">{{ __("kiosk.papers.$paper") }}</span></dd></div>
            </dl>
        </article>
    @endforeach
</div>
@once
<style>
    .zy-parties { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; } .zy-party { padding: 13px 20px 12px; border: 1px solid #DCE5E1; border-top: 7px solid #D9701E; border-radius: 18px; background: #fff; box-shadow: 0 16px 34px -28px rgba(15, 42, 34, .6); } .zy-party.is-solidarity { border-top-color: #5B4BC4; }
    .zy-party header { display: flex; align-items: center; gap: 13px; margin-bottom: 6px; } .zy-party header img { width: 42px; height: 42px; flex: none; } .st .zy-party h3 { margin: 0; font: 800 21px/1.15 "Manrope", "Open Sans", sans-serif; color: #0F2A22; text-transform: none; } .st .zy-party header p { margin: 1px 0 0; font: 700 16px/1.3 "Open Sans", sans-serif; color: #33443E; }
    .zy-party dl { margin: 0; } .zy-party dl > div { display: grid; grid-template-columns: 116px minmax(0, 1fr); gap: 12px; padding: 5px 0; border-top: 1px solid #EDF2F0; } .zy-party dt { font: 700 14.5px/1.4 "Open Sans", sans-serif; color: #55665F; } .zy-party dd { margin: 0; font-size: 16px; line-height: 1.35; color: #1F302A; }
    .is-hybrid .zy-party { padding: 9px 15px 8px; } .is-hybrid .zy-party header { margin-bottom: 3px; } .is-hybrid .zy-party header img { width: 34px; height: 34px; } .st.is-hybrid .zy-party h3 { font-size: 18px; } .st.is-hybrid .zy-party header p { font-size: 14px; } .is-hybrid .zy-party dl > div { padding: 3px 0; } .is-hybrid .zy-party dd { font-size: 14px; line-height: 1.28; } .is-hybrid .zy-party dt { font-size: 13.5px; }
    @media (max-width: 900px) { .zy-parties { grid-template-columns: 1fr; } .zy-party dl > div { grid-template-columns: 96px minmax(0, 1fr); } }
</style>
@endonce
