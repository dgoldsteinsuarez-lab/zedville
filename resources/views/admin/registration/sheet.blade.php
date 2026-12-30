<!DOCTYPE html>
<html lang="{{ $locale }}">
{{-- For the classroom's board, or to print: how to make an account, in the language of the class (App\Services\StudentRegistration::sheet). --}}
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <link href="{{ asset('libs/fonts/manrope.css') }}" rel="stylesheet">
    <style>
        * { box-sizing: border-box; } body { display: flex; flex-direction: column; justify-content: center; gap: 3.2vh; min-height: 100vh; margin: 0; padding: 4vh 6vw; background: #fff; font: 600 clamp(18px, 2.5vw, 38px)/1.3 "Manrope", sans-serif; color: #0F2A22; }
        h1 { margin: 0; font-size: 1.6em; font-weight: 800; color: #00805F; } ol { display: grid; gap: 2.6vh; margin: 0; padding: 0; list-style: none; } li { display: flex; align-items: flex-start; gap: .8em; }
        i { display: grid; place-items: center; flex: none; width: 1.7em; height: 1.7em; border-radius: 99px; background: #00805F; color: #fff; font-style: normal; font-weight: 800; } b { display: block; font-size: 1.35em; font-weight: 800; overflow-wrap: anywhere; } .is-code b { font-size: 2.2em; letter-spacing: .12em; }
        button { position: fixed; top: 18px; right: 18px; padding: 10px 20px; border: 2px solid #00805F; border-radius: 99px; background: #fff; font: 700 16px/1 "Manrope", sans-serif; color: #00805F; cursor: pointer; } @media print { button { display: none; } }
    </style>
</head>
<body>
    <button type="button" onclick="print()">{{ $print }}</button>
    <h1>{{ $title }}</h1>
    <ol>@foreach ($steps as [$say, $big])<li @class(['is-code' => $loop->index === 1])><i>{{ $loop->iteration }}</i><span>{{ $say }}@if ($big)<b>{{ $big }}</b>@endif</span></li>@endforeach</ol>
</body>
</html>
