@extends('layouts.front')

@section('title', __('login.contact_page.title'))

@section('content')
{{-- Only the address: the old form sent nothing. The address is ZEDVILLE_CONTACT_EMAIL in .env (config/zedville.php). --}}
@php($email = config('zedville.contact_email'))
<section class="registerSection xl:my-20 lg:my-16 md:my-12 sm:my-10 my-8">
    <div class="container mx-auto px-4">
        <div class="pageHeading text-center max-w-[560px] mx-auto">
            <h1 class="themeHeading text-[28px] lg:text-[32px] xl:text-[48px] font-semibold leading-tight mb-8">{{ __('login.contact_page.title') }}</h1>
            <p class="text-base xl:text-lg leading-snug mb-10">{{ __('login.contact_page.text') }}</p>
            @if ($email)
                <a href="mailto:{{ $email }}" class="themeBtn inline-flex items-center justify-center gap-2">{{ __('login.contact_page.button') }}</a>
                <p class="text-base mt-6"><a href="mailto:{{ $email }}" class="underline">{{ $email }}</a></p>
            @else
                <p class="text-base font-semibold">{{ __('login.contact_page.soon') }}</p>
            @endif
            <p class="text-base mt-10">{{ __('login.contact_page.student') }}</p>
        </div>
    </div>
</section>
@endsection
