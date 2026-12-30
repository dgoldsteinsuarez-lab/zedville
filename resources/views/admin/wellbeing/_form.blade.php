{{-- The form for an admin's own article or video ($post, a new or a saved WellbeingPost; $heading; $action). What an
     article or a video doesn't need stays hidden (data-for). --}}
@php
    $value = fn ($field) => old($field, $post->$field);
    $type = $value('type') === 'video' ? 'video' : 'article';
    $topics = ['financial' => 'Money and you', 'stress' => 'Stress and worries', 'lifestyle' => 'Healthy habits', 'general' => 'You and the others'];
@endphp
<style>
    .zwf { max-width: 860px; } .zwf-block { background: #fff; border: 1px solid #DCE6E2; border-radius: 14px; padding: 22px 24px; }
    .zwf .form-label { font-weight: 600; margin-bottom: 4px; } .zwf small { display: block; margin-top: 4px; font-size: 13.5px; color: #55645F; } .zwf [hidden] { display: none !important; }
</style>
<div class="container-fluid"><div class="zwf">
    <div class="zv-head"><div>
        <h1 class="zv-title">{{ $heading }}</h1>
        <p class="zv-what">The students find it in the Wellbeing Room, in the topic you choose.</p>
    </div></div>
    @if ($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <form action="{{ $action }}" method="POST" class="zwf-block" id="wellbeing-form">
        @csrf
        @if ($post->exists)@method('PUT')@endif
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label" for="wb-type">What is it?</label>
                <select id="wb-type" name="type" class="form-select"><option value="article" @selected($type === 'article')>An article or a page</option><option value="video" @selected($type === 'video')>A YouTube video</option></select>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="wb-topic">Topic</label>
                <select id="wb-topic" name="category" class="form-select" required>@foreach ($topics as $key => $label)<option value="{{ $key }}" @selected($value('category') === $key)>{{ $label }}</option>@endforeach</select>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="wb-language">For students who use Zedville in</label>
                <select id="wb-language" name="language" class="form-select"><option value="">Any language</option>@foreach ($languages as $code => $label)<option value="{{ $code }}" @selected($value('language') === $code)>{{ $label }}</option>@endforeach</select>
            </div>
            <div class="col-12">
                <label class="form-label" for="wb-title">Title</label>
                <input id="wb-title" name="title" class="form-control" maxlength="255" required value="{{ $value('title') }}">
                <small>Short, in the language of those students.</small>
            </div>
            <div class="col-12" data-for="video">
                <label class="form-label" for="wb-youtube">Address of the video on YouTube</label>
                <input id="wb-youtube" name="youtube_url" class="form-control" maxlength="500" value="{{ $value('youtube_url') }}" placeholder="https://youtu.be/…" @if ($type === 'video') required @endif>
                <small>On YouTube, press Share and copy the link. Watch the whole video before you add it.</small>
            </div>
            <div class="{{ $type === 'video' ? 'col-md-8' : 'col-12' }}" id="wb-about">
                <label class="form-label" for="wb-short"><span data-for="article">In one or two sentences</span><span data-for="video">Whose video is it?</span></label>
                <input id="wb-short" name="short_description" class="form-control" maxlength="400" required value="{{ $value('short_description') }}">
            </div>
            <div class="col-md-4" data-for="video">
                <label class="form-label" for="wb-length">How long is it?</label>
                <input id="wb-length" name="read_time" class="form-control" maxlength="20" value="{{ $value('read_time') }}" placeholder="4:36">
            </div>
            <div class="col-12" data-for="article">
                <label class="form-label" for="wb-text">Text</label>
                <textarea id="wb-text" name="content" class="form-control" rows="8" maxlength="8000">{{ $value('content') }}</textarea>
                <small>Leave it empty if the students read it on the page of the link.</small>
            </div>
            <div class="col-12" data-for="article">
                <label class="form-label" for="wb-link">Link to a page</label>
                <input id="wb-link" name="link_url" type="url" class="form-control" maxlength="500" value="{{ $value('link_url') }}" placeholder="https://…">
                <small>Better from a health service, UNICEF, the WHO, a helpline or a public body than from a shop or a blog.</small>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="wb-status">Do students see it?</label>
                <select id="wb-status" name="status" class="form-select"><option value="1" @selected((bool) $value('status'))>Yes</option><option value="0" @selected(!$value('status'))>Not yet</option></select>
            </div>
        </div>
        <div class="d-flex gap-2 mt-4"><button type="submit" class="btn btn-primary">Save</button><a href="{{ route('admin.wellbeing.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
    </form>
</div></div>
@push('scripts')
<script>
    (function () {
        const form = document.getElementById('wellbeing-form'), type = document.getElementById('wb-type');
        const show = () => {
            form.querySelectorAll('[data-for]').forEach((part) => { part.hidden = part.dataset.for !== type.value; });
            document.getElementById('wb-youtube').required = type.value === 'video';
            document.getElementById('wb-about').className = type.value === 'video' ? 'col-md-8' : 'col-12';
        };
        type.addEventListener('change', show);
        show();
    })();
</script>
@endpush
