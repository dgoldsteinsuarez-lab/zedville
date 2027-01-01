{{-- An address that doesn't exist or can't be opened, in the visitor's language (App\Exceptions\Handler::speak). Laravel's own
     pages for each code - 401, 403, 404, 429, 500, 503 - extend this one. --}}
@php
    $code = isset($exception) && method_exists($exception, 'getStatusCode') ? $exception->getStatusCode() : 500;
    $which = match (true) {
        in_array($code, [401, 402, 403], true) => 403,
        in_array($code, [429, 503], true) => $code,
        $code < 500 => 404,
        default => 500,
    };
    // in one language, also for a class with two
    $say = fn (string $key) => \App\Support\Hybrid::without(fn () => __("layout.error_page.{$key}"));
    // the staff has no tutor to ask, and its refusals say why themselves
    $text = $which === 403 && auth()->check() && (int) auth()->user()->role !== 4 ? $exception->getMessage() : $say("{$which}.text");
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $say("{$which}.title") }} · Zedville</title>
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; background: #F3F7F6; color: #16302B; font: 17px/1.5 system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif; }
        main { box-sizing: border-box; width: min(520px, 92vw); padding: 40px 32px; text-align: center; background: #fff; border: 1px solid #D2DDDB; border-radius: 16px; }
        img { height: 24px; }
        h1 { margin: 26px 0 8px; font-size: 26px; line-height: 1.25; }
        p { margin: 0; }
        a.ze-back { display: inline-block; margin-top: 24px; padding: 11px 22px; border-radius: 10px; background: #0B6B57; color: #fff; font-weight: 600; text-decoration: none; }
        a.ze-back:hover, a.ze-back:focus-visible { background: #084F41; }
        small { display: block; margin-top: 22px; font-size: 14px; color: #5C6F6B; }
    </style>
</head>
<body>
    <main>
        <img src="{{ asset('asset/front/images/logo.svg') }}" alt="Zedville">
        <h1>{{ $say("{$which}.title") }}</h1>
        @if ($text !== '')<p>{{ $text }}</p>@endif
        @if ($which !== 503)
            <a class="ze-back" href="{{ url('/') }}">{{ $say('back') }}</a>
        @endif
        <small>{{ $code }}</small>
    </main>
</body>
</html>
