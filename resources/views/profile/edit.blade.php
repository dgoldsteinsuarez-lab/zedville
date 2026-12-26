@extends('layouts.profile')

@section('title', 'Dashboard')

@section('content')
<div class="zv-settings-title flex flex-col items-start justify-between pb-3 space-y-4 lg:items-center lg:space-y-0 lg:flex-row">
    <h1 class="text-xl font-bold whitespace-nowrap ">{{ __('profile.account_settings') }}</h1>
</div>
<div class="grid grid-cols-1 gap-5 mt-2">
    <div class="themeTabspills">
        <div class="w-full">
            <!-- Tabs Header -->
            <div class="flex menus overborderleftright border-b border-[#D2DDDB]">
                <button class="tabitems tab-button" data-tab="tab1">
                    {{ __('profile.profile') }}
                </button>
                <button class="tabitems tab-button" data-tab="tab2">
                    {{ __('profile.password') }}
                </button>
                <button class="tabitems tab-button" data-tab="tab3">
                    {{ __('citizen.profile.step') }}
                </button>
                <button class="tabitems tab-button" data-tab="tab4">
                    {{ __('profile.closet') }}
                </button>
                <button class="tabitems tab-button" data-tab="tab5">
                    {{ __('profile.badges') }}
                </button>
                @if (\App\Services\CityMood::asks(auth()->user()))
                <button class="tabitems tab-button" data-tab="tab6">
                    {{ __('profile.my_mood') }}
                </button>
                @endif
                <button class="tabitems tab-button" data-tab="tab7">
                    {{ __('layout.notifications') }}
                </button>
                @if(auth()->user()->isStudent())
                <button class="tabitems tab-button" data-tab="tab8">
                    {{ __('profile.autopilot') }}
                </button>
                @endif
            </div>

            <!-- Tabs Content -->
            <div class="zv-settings tailCard py-6 lg:py-10 px-6 lg:px-8 max-w-[900px] w-full mt-4 border border-[#D2DDDB] rounded-lg" x-data="{ changeImageModal: false, moodMeater: false }">
                <div id="tab1" class="tab-content active">
                    @include('profile.partials.update-profile-information-form')
                </div>
                <div id="tab2" class="tab-content">
                    @include('profile.partials.update-password-form')
                </div>
                <div id="tab3" class="tab-content">
                    @if($ConsumersurveyExists)
                    @include('profile.partials.surveys-results')
                    @else
                    @include('profile.partials.surveys')
                    @endif
                </div>
                <div id="tab4" class="tab-content">
                    @include('profile.partials.closet')
                </div>
                <div id="tab5" class="tab-content">
                    @include('profile.partials.student-badges')
                </div>
                @if (\App\Services\CityMood::asks(auth()->user()))
                <div id="tab6" class="tab-content">
                    @include('profile.partials.my-mood')
                </div>
                @endif
                <div id="tab7" class="tab-content">
                    @include('profile.partials.notification-settings')
                </div>
                @if(auth()->user()->isStudent())
                <div id="tab8" class="tab-content">
                    @include('profile.partials.autopilot')
                </div>
                @endif

            </div>
        </div>
    </div>
</div>
<script>
    // themeScript.js auto-opens the first tab on load — if the URL has a
    // #tabN (e.g. the notification bell's Settings shortcut → #tab7),
    // re-open that one right after. Runs on window "load" so it fires
    // after themeScript's own DOMContentLoaded handler, not before it.
    window.addEventListener("load", function () {
        // ... and a password that wasn't right opens its own tab, where the message is
        const hashTab = @js($errors->updatePassword->any() ? 'tab2' : '') || window.location.hash.replace('#', '');
        if (!hashTab) return;
        const target = document.querySelector('[data-tab="' + hashTab + '"]');
        target?.click();
    });
</script>
@endsection