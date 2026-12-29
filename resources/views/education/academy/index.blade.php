@extends('layouts.profile')

@section('title', __('academy.title'))

{{-- The Academy: the maths (App\Support\Maths), the IB course's graphs (App\Support\Graphs), the Language School (App\Support\Talks), the month's questions and what the level's curriculum has - only the
     boxes with something in them (AcademyController::index). --}}
@section('content')
@include('partials.story')
@php
    $icons = ['Exams' => '📝', 'Activities' => '🧩', 'Graphics' => '📊', 'Insurance' => '🛵', 'Credit' => '💳', 'Emergency Costs' => '🧰', 'Competition' => '🏪', 'Inflation' => '🎈', 'Voting' => '🗳️'];
    $cards = [[route('academy.maths'), '🧮', __('maths.title'), __('maths.card'), __('learning.count', ['n' => $mathsDone, 'all' => count($maths)]), 'is-green']];
    if ($graphs->count()) {
        // first of all for whoever does the IB course
        array_unshift($cards, [route('academy.graphs'), '📈', __('graphs.title'), __('graphs.card'), __('learning.count', ['n' => $graphs->where('done', true)->count(), 'all' => $graphs->count()]), 'is-sun']);
    }
    $cards[] = [route('academy.talks'), '💬', __('talks.title'), __('talks.card'), __('learning.count', ['n' => $talks->where('done', true)->count(), 'all' => $talks->count()]), 'is-blue'];
    if ($hasMonthlyQuestions) {
        $cards[] = [route('academy.monthly'), '📅', __('academy.monthly_title'), __('academy.monthly_card_text'), null, 'is-blue'];
    }
    foreach ($categories as $category) {
        $cards[] = [route('academy.category', $category), $icons[$category->name] ?? '📘', ct('curriculum', $category->name), null, trans_choice('academy.item_count', $category->items_count, ['count' => $category->items_count]), ''];
    }
@endphp
<div class="st za">
    <section class="st-part">
        @if ($gradeLevel)<span class="st-kicker">{{ __('academy.level', ['level' => $gradeLevel->name]) }}</span>@endif
        <h1 class="st-h">{{ __('academy.title') }}</h1>
        <div @class(['za-cards', 'is-many' => count($cards) > 4])>
            @foreach ($cards as [$url, $icon, $title, $text, $note, $tone])
                <a class="za-card {{ $tone }}" href="{{ $url }}">
                    <img src="{{ \App\Support\Icon::url($icon) }}" alt="">
                    <span><b>{{ $title }}</b>@if ($text)<span>{{ $text }}</span>@endif @if ($note)<i>{{ $note }}</i>@endif</span>
                </a>
            @endforeach
        </div>
    </section>
</div>
<style>
    .za .st-kicker { align-self: flex-start; } .st.za .st-h { margin-bottom: 18px; }
    .za-cards { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
    .za-card { display: flex; align-items: center; gap: 22px; min-height: 148px; padding: 20px 26px; border: 2px solid #DCE8E4; border-radius: 28px; background: linear-gradient(160deg, #F7FAF9, #EEF5F2); transition: transform .18s, border-color .18s, box-shadow .18s; }
    .za-card.is-green { background: linear-gradient(150deg, #DFF7EC, #E8F6FF); } .za-card.is-blue { background: linear-gradient(150deg, #E0F1FF, #EFF6FF); } .za-card.is-sun { background: linear-gradient(150deg, #FFF3D1, #FFF9EA); }
    .za-card:hover, .za-card:focus-visible { transform: translateY(-3px); border-color: #00A47D; box-shadow: 0 22px 38px -26px rgba(15, 42, 34, .6); }
    .za-card img { width: 92px; height: 92px; flex: none; object-fit: contain; transition: transform .25s cubic-bezier(.3, 1.7, .5, 1); } .za-card:hover img { transform: scale(1.08) rotate(-4deg); }
    .za-card > span { display: flex; flex-direction: column; align-items: flex-start; gap: 5px; min-width: 0; } .za-card b { font: 800 23px/1.2 "Manrope", "Open Sans", sans-serif; color: #0F2A22; } .za-card span span { font-size: 16px; line-height: 1.4; color: #33443E; }
    .za-card i { margin-top: 3px; padding: 3px 12px; border-radius: 99px; background: rgba(255, 255, 255, .85); font: 700 14px/1.4 "Manrope", "Open Sans", sans-serif; color: #016950; }
    /* five or six cards still fit on one screen */
    .za-cards.is-many { grid-template-columns: repeat(3, minmax(0, 1fr)); } .is-many .za-card { gap: 15px; min-height: 172px; padding: 18px; } .is-many .za-card img { width: 72px; height: 72px; } .is-many .za-card b { font-size: 20px; } .is-many .za-card span span { font-size: 15px; }
    @media (max-width: 1100px) { .za-cards.is-many { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 860px) { .za-cards, .za-cards.is-many { grid-template-columns: 1fr; gap: 12px; } .za-card { min-height: 0; gap: 14px; padding: 14px 16px; border-radius: 22px; } .za-card img { width: 62px; height: 62px; } .za-card b { font-size: 19px; } .za-card span span { font-size: 15px; } }
</style>
@endsection
