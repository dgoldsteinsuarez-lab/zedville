@extends('layouts.admin')

@section('title', 'Wellbeing Room')

{{-- Admin > City and shops > Wellbeing Room (Admin\WellbeingController). Daniel, 2026-12-25: "puedes poner artículos, sobre
     los respectivos temas, y vídeos, de páginas fiables de internet y vídeos en YouTube, enlaces, de fuentes fiables". --}}
@section('content')
@include('partials.poster-styles')
@php
    $name = ['financial' => 'Money and you', 'stress' => 'Stress and worries', 'lifestyle' => 'Healthy habits', 'general' => 'You and the others'];
    $total = $topics->sum(fn ($has) => count($has['articles']) + count($has['videos']));
@endphp
<style>
    .zwa { max-width: 1240px; } .zwa h3 { font-size: 19px; font-weight: 700; margin: 0 0 4px; } .zwa-text { max-width: 88ch; line-height: 1.55; font-size: 15px; }
    .zwa-block { background: #fff; border: 1px solid #DCE6E2; border-radius: 14px; padding: 20px 22px; margin-bottom: 20px; }
    .zwa-head { display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: space-between; gap: 10px 20px; }
    .zwa-topic img { width: 30px; height: 30px; object-fit: contain; } .zwa-head { margin-bottom: 16px; }
    .zwa-items { display: grid; grid-template-columns: repeat(auto-fill, minmax(196px, 1fr)); gap: 20px 18px; }
    .zwa-item { display: flex; flex-direction: column; align-items: flex-start; font-size: 14px; line-height: 1.4; } .zwa-item b { font-size: 14.5px; line-height: 1.3; }
    .zwa-item .zp { width: 100%; border-radius: 8px; box-shadow: 0 2px 8px rgba(30, 40, 35, .22); }
    .zwa-cover { position: relative; display: grid; place-items: center; width: 100%; aspect-ratio: 7 / 10; border-radius: 8px; background: radial-gradient(circle at 26% 18%, var(--light), var(--strong) 78%); box-shadow: 0 2px 8px rgba(30, 40, 35, .22); } .zwa-cover img { width: 52%; } .zwa-cover em { position: absolute; right: 8px; bottom: 8px; padding: 1px 8px; border-radius: 99px; background: rgba(15, 25, 22, .82); color: #fff; font-size: 13px; font-style: normal; font-weight: 700; }
    .zwa-item p { margin: 8px 0 8px; } .zwa-item form { margin-top: auto; } .zwa-item.is-off .zp, .zwa-item.is-off .zwa-cover { filter: grayscale(1); opacity: .45; }
    .zwa table { margin: 14px 0 0; } .zwa td { vertical-align: middle; } .zwa-actions { display: flex; justify-content: flex-end; gap: 6px; }
</style>
<div class="container-fluid zwa">
    <p class="zwa-text">Four topics, each with short articles to read and try and with videos. Zedville's own are always there, in the four languages; what you add comes first in its topic.</p>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <section class="zwa-block">
        <div class="zwa-head">
            <div><h3>Your own articles and videos</h3><p class="text-muted zwa-text mb-0">A page you trust, a video, a text by the school counsellor…</p></div>
            <a href="{{ route('admin.wellbeing.create') }}" class="btn btn-primary">Add one</a>
        </div>
        @if ($posts->isNotEmpty())
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Title</th><th>Topic</th><th>Kind</th><th>For</th><th>Students see it</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($posts as $post)
                            <tr>
                                <td><b>{{ $post->title }}</b><br><span class="text-muted">{{ \Illuminate\Support\Str::limit($post->short_description, 90) }}</span></td>
                                <td>{{ $name[$post->category] ?? '—' }}</td>
                                <td>{{ $post->type === 'video' ? 'Video' : 'Article' }}</td>
                                <td>{{ $languages[$post->language] ?? 'Everyone' }}</td>
                                <td>{{ $post->status ? 'Yes' : 'Not yet' }}</td>
                                <td>
                                    <div class="zwa-actions">
                                        <a href="{{ route('admin.wellbeing.edit', $post->id) }}" class="btn btn-sm btn-outline-primary">Change</a>
                                        <form action="{{ route('admin.wellbeing.destroy', $post->id) }}" method="POST" onsubmit="return confirm(@js('Delete “' . $post->title . '”? This can\'t be undone.'))">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-outline-danger">Delete</button></form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section class="zwa-block" id="all">
        <div class="zwa-head">
            <div><h3>Zedville's own: {{ $total }}</h3><p class="text-muted zwa-text mb-0">Each article says what its source says; open the source to check it. A video comes from YouTube only when the student presses play. If you don't want one, take it out.</p></div>
            <form method="GET" action="#all" class="d-flex align-items-center gap-2">
                <label for="wellbeing-language" class="form-label mb-0">See them in</label>
                <select id="wellbeing-language" name="lang" class="form-select form-select-sm" style="width: auto" onchange="this.form.submit()">@foreach ($languages as $code => $label)<option value="{{ $code }}" @selected($code === $language)>{{ $label }}</option>@endforeach</select>
            </form>
        </div>
        @foreach ($topics as $topic => $has)
            @php [$icon, $light, $strong] = \App\Support\Wellbeing::TOPICS[$topic]; @endphp
            <details class="zv-fold" id="topic-{{ $topic }}">
            <summary class="zwa-topic"><img src="{{ \App\Support\Icon::url($icon) }}" alt=""><strong>{{ $name[$topic] }}</strong>
                <span class="zv-fold-say">{{ count($has['articles']) }} {{ \Illuminate\Support\Str::plural('article', count($has['articles'])) }} and {{ count($has['videos']) }} {{ \Illuminate\Support\Str::plural('video', count($has['videos'])) }}</span></summary>
            <div class="zv-fold-in">
            <div class="zwa-items" style="--light: {{ $light }}; --strong: {{ $strong }}">
                @foreach (['article' => $has['articles'], 'video' => $has['videos']] as $type => $items)
                    @foreach ($items as $item)
                        @php $on = !in_array("$type:{$item['key']}", $off, true); @endphp
                        <div class="zwa-item {{ $on ? '' : 'is-off' }}">
                            @if ($type === 'article')
                                <x-poster :poster="$item['poster']" />
                                <p><a href="{{ $item['url'] }}" target="_blank" rel="noopener noreferrer">{{ $item['source'] }} ↗</a></p>
                            @else
                                <div class="zwa-cover"><img src="{{ $item['icon'] }}" alt="" loading="lazy"><em>{{ $item['length'] }}</em></div>
                                <p><b>{{ $item['title'] }}</b><br><a href="{{ $item['watch'] }}" target="_blank" rel="noopener noreferrer">{{ $item['channel'] }} ↗</a>@if ($item['subtitled'])<br><span class="text-muted">In {{ ['en' => 'English', 'es' => 'Spanish', 'fr' => 'French', 'de' => 'German'][$item['spoken']] }}, with subtitles</span>@endif</p>
                            @endif
                            <form action="{{ route('admin.wellbeing.switch') }}" method="POST">
                                @csrf
                                <input type="hidden" name="item" value="{{ $type }}:{{ $item['key'] }}"><input type="hidden" name="topic" value="{{ $topic }}"><input type="hidden" name="on" value="{{ $on ? 0 : 1 }}">
                                <button type="submit" class="btn btn-sm {{ $on ? 'btn-outline-secondary' : 'btn-primary' }}">{{ $on ? 'Take out' : 'Put it back' }}</button>
                            </form>
                        </div>
                    @endforeach
                @endforeach
            </div>
            </div>
            </details>
        @endforeach
    </section>
</div>
@endsection
