{{-- the page being seen (App\Support\AdminMap): from it come the menu that is open, the line at the top and the title --}}
@php
    $adminUser = auth()->user();
    $adminHere = \App\Support\AdminMap::here($adminUser);
    $adminTab = $adminHere?->own
        ? e($adminHere->name . ($adminHere->level && $adminHere->key !== 'level' ? ' · ' . $adminHere->level->name : ''))
        : View::yieldContent('title', 'Admin');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="content-type" content="text/html" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="author" content="text/html" />

    <meta name="theme-color" content="#222">
    <meta name="msapplication-navbutton-color" content="#222">
    <meta name="apple-mobile-web-app-status-bar-style" content="#222">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{!! $adminTab !!} – Zedville</title>
    <link sizes='57x57' href={{ asset('asset/admin/images/favicon.png') }} rel='apple-touch-icon'>
    <link sizes='114x114' href={{ asset('asset/admin/images/favicon.png') }} rel='apple-touch-icon'>
    <link sizes='72x72'   href={{ asset('asset/admin/images/favicon.png') }}   rel='apple-touch-icon'>
    <link sizes='144x144' href={{ asset('asset/admin/images/favicon.png') }} rel='apple-touch-icon'>
    <link sizes='60x60'   href={{ asset('asset/admin/images/favicon.png') }}   rel='apple-touch-icon'>
    <link sizes='120x120' href={{ asset('asset/admin/images/favicon.png') }} rel='apple-touch-icon'>
    <link sizes='76x76'   href={{ asset('asset/admin/images/favicon.png') }}   rel='apple-touch-icon'>
    <link sizes='152x152' href={{ asset('asset/admin/images/favicon.png') }} rel='apple-touch-icon'>
    <link sizes='180x180' href={{ asset('asset/admin/images/favicon.png') }} rel='apple-touch-icon'>
    <link sizes='192x192' href={{ asset('asset/admin/images/favicon.png') }} rel='icon' type='image/png'>
    <link sizes='160x160' href={{ asset('asset/admin/images/favicon.png') }} rel='icon' type='image/png'>
    <link sizes='96x96'   href={{ asset('asset/admin/images/favicon.png') }}   rel='icon' type='image/png'>
    <link sizes='16x16'   href={{ asset('asset/admin/images/favicon.png') }}   rel='icon' type='image/png'>
    <link sizes='32x32'   href={{ asset('asset/admin/images/favicon.png') }}   rel='icon' type='image/png'>
    <link href="{{ asset('asset/admin/css/theme_plugin.css') }}?ver={{ rand(111, 999) }}" rel="stylesheet" />
    <link href="{{ asset('asset/admin/css/theme_style.css') }}?ver={{ rand(111, 999) }}" rel="stylesheet" />
    <link href="{{ asset('asset/admin/css/zv-admin.css') }}?ver={{ filemtime(public_path('asset/admin/css/zv-admin.css')) }}" rel="stylesheet" />
    <style>
.toast-message {
    white-space: nowrap !important;
}
</style>
    @stack('styles')
    @include('partials.icons')
</head>
<body class="themeAdmin aside-fixed header-fixed">
    {{-- before anything is drawn, so the menu doesn't jump: folded only for whoever folded it (public/asset/admin/js/zv-admin.js) --}}
    <script>try { if (localStorage.getItem('zvMenu') === 'folded') document.body.classList.add('zv-folded'); } catch (e) {}</script>
    <div class="pageLoader" id="pageLoad">
        <div class="whitePage"></div>
    </div>
    <section class="d-flex flex-column flex-root">
        <div class="d-flex flex-row flex-column-fluid page">
            <aside class="zva" id="themeAside">
                <a href="{{ url('admin/dashboard') }}" class="zva-logo" title="Dashboard">
                    <img alt="Zedville" src="{{ asset('asset/admin/images/logo.svg') }}" />
                    <img alt="Zedville" src="{{ asset('asset/admin/images/shortlogo.svg') }}" />
                </a>
                @include('layouts.partials.admin-menu', ['user' => $adminUser, 'here' => $adminHere])
            </aside>
            <button type="button" class="zv-shade" id="menuShade" aria-label="Close the menu" tabindex="-1"></button>
            <section class="d-flex flex-column flex-row-fluid themeWrapper">
                @include('layouts.admin-header-top', ['user' => $adminUser])
                <section class="bodyContent pall-30 d-flex flex-column flex-column-fluid">
                    <div class="d-flex flex-column-fluid">
                        <div class="container-fluid p-0">

@include('partials.impersonation-banner')
@include('partials.password-help')

@unless (request()->routeIs('admin.dashboard'))
    @include('layouts.partials.admin-trail', ['user' => $adminUser, 'here' => $adminHere])
@endunless
@if ($adminHere?->own && !View::hasSection('own_title'))
    @include('layouts.partials.admin-title', ['user' => $adminUser, 'page' => $adminHere])
@endif

     @yield('content')

   
                </div>
            </div>
            </section>
        </section>
    </div>
</section>



<script src="{{ asset('asset/admin/js/themePlugin.js') }}?ver={{ rand(111, 999) }}" type="text/javascript"></script>
<!-- <script src="{{ asset('asset/admin/js/ckeditor.js') }}?ver={{ rand(111, 999) }}"></script> -->
<script src="{{ asset('asset/admin/js/themeScript.js') }}?ver={{ rand(111, 999) }}" type="text/javascript"></script>
<script src="{{ asset('asset/admin/js/zv-admin.js') }}?ver={{ filemtime(public_path('asset/admin/js/zv-admin.js')) }}"></script>
<!-- Toastr CSS -->
<link rel="stylesheet" href="{{ asset('libs/toastr/toastr-2.1.3.min.css') }}">
<script src="{{ asset('libs/jquery/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('libs/toastr/toastr-2.1.3.min.js') }}"></script>

<script>
    //ALl Message timeour
    setTimeout(function() {
        const msg = document.getElementById('success-message');
        if (msg) {
            msg.style.transition = 'opacity 0.5s ease';
            msg.style.opacity = '0';
            setTimeout(() => msg.remove(), 500); // remove after fade out
        }
    }, 3000);
    //Delete data url
    document.querySelectorAll('.deleteBtn').forEach(button => {
    button.addEventListener('click', function() {
        const url = this.getAttribute('data-url');
        const form = document.getElementById('modalDeleteForm');
        form.setAttribute('action', url);
    });
});
@if(Session::has('success'))
        toastr.success("{{ Session::get('success') }}", "Success", {
            positionClass: "toast-top-right"
        });
    @endif

    @if(Session::has('error'))
        toastr.error("{{ Session::get('error') }}", "Error", {
            positionClass: "toast-top-right"
        });
    @endif

    @if ($errors->any())
        toastr.error("{{ $errors->first() }}", "Error", {
            positionClass: "toast-top-right"
        });
    @endif

    @if(Session::has('warning'))
        toastr.warning("{{ Session::get('warning') }}", "Warning", {
            positionClass: "toast-top-right"
        });
    @endif

    @if(Session::has('info'))
        toastr.info("{{ Session::get('info') }}", "Info", {
            positionClass: "toast-top-right"
        });
    @endif
</script>
@stack('scripts')
</body>
</html>