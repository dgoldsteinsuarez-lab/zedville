@extends('layouts.profile')
@section('no_page_back', '1'){{-- has its own back link at the top --}}

@section('title', 'Civic Chamber - Educational Finance Department')

@section('content')
    @push('styles')
        <link
            href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,500;0,600;1,400&family=DM+Sans:wght@400;500&display=swap"
            rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
        <style>
            :root {
                --gold: #8A6D1D;
                --gold-light: rgba(138, 109, 29, 0.10);
                --gold-border: rgba(138, 109, 29, 0.30);
                --blue: #1D4ED8;
                --blue-light: rgba(29, 78, 216, 0.10);
                --blue-border: rgba(29, 78, 216, 0.28);
                --purple: #7C3AED;
                --purple-light: rgba(124, 58, 237, 0.10);
                --purple-border: rgba(124, 58, 237, 0.28);
                --green: #00A47D;
                --red: #DC2626;
                --glass: rgba(255, 255, 255, 0.92);
                --shadow: 0 4px 24px rgba(0, 0, 0, 0.09);
                --radius: 16px;
                --radius-sm: 10px;
            }

            .cc-layout {
                max-width: 1060px;
                margin: 0 auto;
                padding: 0.75rem 1.5rem 3rem;
                display: flex;
                flex-direction: column;
                gap: 1rem;
            }

            /* HEADER, with the tabs in it */
            .cc-header {
                background: var(--glass);
                border: 0.5px solid var(--gold-border);
                border-radius: var(--radius);
                padding: 0.8rem 1.1rem;
                box-shadow: var(--shadow);
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 10px 20px;
                animation: fadeUp 0.4s ease both;
            }

            .cc-header-left {
                display: flex;
                align-items: center;
                gap: 14px;
            }

            .cc-icon {
                width: 42px;
                height: 42px;
                border-radius: 12px;
                background: var(--blue-light);
                border: 0.5px solid var(--blue-border);
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 22px;
                color: var(--blue);
            }

            .cc-title {
                font-family: 'Lora', serif;
                font-size: 20px;
                font-weight: 600;
                color: #222222;
            }

            .cc-subtitle {
                font-size: 13px;
                color: #5C5C5C;
                margin-top: 2px;
            }

            .cc-tabs {
                display: flex;
                flex-wrap: wrap;
                gap: 6px;
            }

            .cc-tab {
                padding: 10px 16px;
                border-radius: 10px;
                border: 0.5px solid transparent;
                font-family: 'DM Sans', sans-serif;
                font-size: 15px;
                font-weight: 500;
                cursor: pointer;
                transition: all 0.2s;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                background: transparent;
                color: #5C5C5C;
            }

            .cc-tab[aria-selected="true"] {
                background: var(--tab-light);
                color: var(--tab);
                border-color: var(--tab-border);
            }

            .cc-tab:not([aria-selected="true"]):hover {
                background: rgba(0, 0, 0, 0.04);
                color: #222222;
            }

            .cc-tab .tab-count {
                font-size: 13px;
                font-weight: 600;
                padding: 1px 8px;
                border-radius: 8px;
                background: var(--tab-light);
                color: var(--tab);
            }

            #tab-referendum { --tab: var(--blue); --tab-light: var(--blue-light); --tab-border: var(--blue-border); }
            #tab-petition { --tab: var(--purple); --tab-light: var(--purple-light); --tab-border: var(--purple-border); }
            #section-name .btn-submit { background: var(--gold-light); border-color: var(--gold-border); color: var(--gold); }
            #section-name .form-input:focus { border-color: var(--gold); }
            #tab-name { --tab: var(--gold); --tab-light: var(--gold-light); --tab-border: var(--gold-border); }

            /* SECTIONS */
            .cc-section {
                display: none;
                flex-direction: column;
                gap: 1rem;
                animation: fadeUp 0.35s ease both;
            }

            .cc-section.visible {
                display: flex;
            }

            .sec-label {
                font-size: 12px;
                font-weight: 500;
                text-transform: uppercase;
                letter-spacing: 0.08em;
                color: #999999;
            }

            /* PETITION CARD */
            .pet-card {
                background: var(--glass);
                border: 0.5px solid var(--purple-border);
                border-radius: var(--radius);
                padding: 1.25rem 1.5rem;
                box-shadow: var(--shadow);
            }

            .pet-card.approved {
                border-color: rgba(0, 164, 125, 0.30);
            }

            .pet-card.rejected {
                border-color: rgba(220, 38, 38, 0.20);
                opacity: 0.72;
            }

            .pet-card-top {
                display: flex;
                align-items: flex-start;
                justify-content: space-between;
                gap: 12px;
                margin-bottom: 0.6rem;
            }

            .pet-title {
                font-family: 'Lora', serif;
                font-size: 15px;
                font-weight: 600;
                color: #222222;
                flex: 1;
            }

            .pet-status {
                font-size: 12px;
                font-weight: 500;
                padding: 3px 9px;
                border-radius: 10px;
                white-space: nowrap;
                flex-shrink: 0;
            }

            .ps-collecting {
                background: var(--purple-light);
                color: var(--purple);
                border: 0.5px solid var(--purple-border);
            }

            .ps-approved {
                background: rgba(0, 164, 125, 0.10);
                color: var(--green);
            }

            .ps-rejected {
                background: rgba(220, 38, 38, 0.10);
                color: var(--red);
            }

            .pet-desc {
                font-size: 13px;
                color: #5C5C5C;
                line-height: 1.6;
                margin-bottom: 0.85rem;
            }

            .pet-meta {
                font-size: 12px;
                color: #999999;
                margin-bottom: 0.85rem;
            }

            .pet-sig-bar {
                display: flex;
                align-items: center;
                gap: 10px;
                margin-bottom: 0.85rem;
            }

            .pet-sig-track {
                flex: 1;
                height: 6px;
                border-radius: 3px;
                background: rgba(0, 0, 0, 0.07);
                overflow: hidden;
            }

            .pet-sig-fill {
                height: 100%;
                border-radius: 3px;
                background: var(--purple);
                transition: width 0.8s cubic-bezier(.4, 0, .2, 1);
            }

            .pet-sig-count {
                font-size: 12px;
                font-weight: 500;
                color: var(--purple);
                white-space: nowrap;
            }

            .sign-btn {
                width: 100%;
                padding: 9px 0;
                border-radius: var(--radius-sm);
                font-family: 'DM Sans', sans-serif;
                font-size: 13px;
                font-weight: 500;
                cursor: pointer;
                transition: all 0.15s;
                background: var(--purple-light);
                border: 0.5px solid var(--purple-border);
                color: var(--purple);
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 6px;
            }

            .sign-btn:hover {
                background: rgba(124, 58, 237, 0.18);
            }

            .sign-btn:disabled {
                opacity: 0.45;
                cursor: not-allowed;
            }

            .signed-msg {
                font-size: 12px;
                font-weight: 500;
                padding: 8px 12px;
                border-radius: 8px;
                background: var(--purple-light);
                border: 0.5px solid var(--purple-border);
                color: var(--purple);
                display: flex;
                align-items: center;
                gap: 6px;
            }

            .pet-feedback {
                font-size: 12px;
                color: #5C5C5C;
                font-style: italic;
                padding: 8px 12px;
                border-radius: 8px;
                background: rgba(0, 0, 0, 0.04);
                border-left: 2px solid var(--gold);
                margin-top: 8px;
            }

            /* NEW PETITION FORM */
            .new-pet-btn {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                padding: 10px;
                border-radius: var(--radius-sm);
                border: 1px dashed var(--purple-border);
                background: transparent;
                color: var(--purple);
                font-size: 13px;
                font-weight: 500;
                cursor: pointer;
                transition: all 0.15s;
                font-family: 'DM Sans', sans-serif;
                width: 100%;
            }

            .new-pet-btn:hover {
                background: var(--purple-light);
                border-style: solid;
            }

            .new-pet-form {
                background: var(--glass);
                border: 0.5px solid var(--purple-border);
                border-radius: var(--radius);
                padding: 1.25rem 1.5rem;
                box-shadow: var(--shadow);
                display: none;
                flex-direction: column;
                gap: 1rem;
            }

            .new-pet-form.open {
                display: flex;
            }

            .form-title {
                font-family: 'Lora', serif;
                font-size: 15px;
                font-weight: 600;
                color: #222222;
            }

            .form-group {
                display: flex;
                flex-direction: column;
                gap: 5px;
            }

            .form-label {
                font-size: 12px;
                font-weight: 500;
                color: #5C5C5C;
            }

            .form-input,
            .form-textarea {
                font-family: 'DM Sans', sans-serif;
                font-size: 13px;
                color: #222222;
                background: white;
                border: 0.5px solid rgba(0, 0, 0, 0.15);
                border-radius: 8px;
                padding: 9px 12px;
                transition: border-color 0.15s;
                width: 100%;
            }

            .form-input:focus,
            .form-textarea:focus {
                outline: none;
                border-color: var(--purple);
            }

            .form-textarea {
                resize: vertical;
                min-height: 90px;
            }

            .form-hint {
                font-size: 12px;
                color: #999999;
            }

            .form-actions {
                display: flex;
                gap: 8px;
            }

            .btn-submit {
                flex: 1;
                padding: 9px;
                border-radius: var(--radius-sm);
                font-family: 'DM Sans', sans-serif;
                font-size: 13px;
                font-weight: 500;
                background: var(--purple-light);
                border: 0.5px solid var(--purple-border);
                color: var(--purple);
                cursor: pointer;
                transition: background 0.15s;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 6px;
            }

            .btn-submit:hover {
                background: rgba(124, 58, 237, 0.18);
            }

            .btn-cancel {
                padding: 9px 18px;
                border-radius: var(--radius-sm);
                font-family: 'DM Sans', sans-serif;
                font-size: 13px;
                background: transparent;
                border: 0.5px solid rgba(0, 0, 0, 0.12);
                color: #5C5C5C;
                cursor: pointer;
            }

            .btn-cancel:hover {
                background: rgba(0, 0, 0, 0.05);
            }

            /* EMPTY STATE */
            .empty-state {
                text-align: center;
                padding: 2.5rem 1rem;
                color: #999999;
                font-size: 13px;
            }

            .empty-state i {
                font-size: 32px;
                display: block;
                margin-bottom: 10px;
                opacity: 0.4;
            }

            @keyframes fadeUp {
                from {
                    opacity: 0;
                    transform: translateY(14px)
                }

                to {
                    opacity: 1;
                    transform: translateY(0)
                }
            }

            @media (max-width: 600px) {
                .cc-layout {
                    padding: 0.5rem 0 2rem;
                }

                .cc-tabs {
                    width: 100%;
                }

                .cc-tab {
                    flex: 1;
                    padding: 9px 8px;
                }

                .cc-tab i {
                    display: none;
                }
            }
        </style>
    @endpush
    {{-- Back top left, where every page has it (Daniel, 2026-10-27) --}}
    <a href="{{ route('education.city-hall') }}" class="zvBackBtn cc-back inline-flex items-center gap-2 py-2 px-4 text-sm">
        <span aria-hidden="true">&larr;</span> {{ __('cityhall.back_to_city_hall') }}
    </a>
    <script>
        // Texts in the student's language (lang/<language>/cityhall.php).
        const CC_T = {{ \Illuminate\Support\Js::from(__('cityhall.js')) }};
    </script>
    <div class="cc-layout">

        <!-- PAGE HEADER -->
        <div class="cc-header">
            <div class="cc-header-left">
                <div class="cc-icon"><i class="ti ti-checkup-list" aria-hidden="true"></i></div>
                <div class="cc-title">{{ __('cityhall.civic_chamber') }}</div>
            </div>
            @php $toVote = $openReferendums->reject(fn ($referendum) => $myVotes->has($referendum->id))->count(); @endphp
            <div class="cc-tabs" role="tablist">
                @foreach ([
                    'referendum' => ['checkup-list', __('cityhall.referendums'), $toVote],
                    'petition' => ['writing', __('cityhall.petitions'), $activePetitions->count()],
                    'name' => ['signature', __('cityhall.city_name'), 0],
                ] as $tab => [$tabIcon, $tabName, $waiting])
                    <button class="cc-tab" id="tab-{{ $tab }}" onclick="switchTab('{{ $tab }}')" role="tab" aria-controls="section-{{ $tab }}" aria-selected="{{ $tab === 'referendum' ? 'true' : 'false' }}">
                        <i class="ti ti-{{ $tabIcon }}" aria-hidden="true"></i> {{ $tabName }}
                        @if ($waiting)<span class="tab-count">{{ $waiting }}</span>@endif
                    </button>
                @endforeach
            </div>
        </div>

        <!-- ═══════════════════ REFERENDUM SECTION ═══════════════════ -->
        <div class="cc-section visible" id="section-referendum" role="tabpanel" aria-labelledby="tab-referendum">
            @include('education.city-hall._referendums')
        </div>

        <!-- ═══════════════════ PETITION SECTION ═══════════════════ -->
        <div class="cc-section" id="section-petition" role="tabpanel" aria-labelledby="tab-petition">

            <!-- START PETITION -->

            <button class="new-pet-btn" id="newPetBtn" onclick="togglePetitionForm()">

                <i class="ti ti-plus"></i>
                {{ __('cityhall.start_petition') }}

            </button>


            <div class="new-pet-form" id="newPetForm">

                <div class="form-title">
                    {{ __('cityhall.start_petition') }}
                </div>

                <div class="form-group">

                    <label class="form-label">
                        {{ __('cityhall.petition_title') }}
                    </label>

                    <input type="text" id="petTitle" class="form-input" maxlength="200">

                </div>

                <div class="form-group">

                    <label class="form-label">
                        {{ __('cityhall.description') }}
                    </label>

                    <textarea id="petDesc" class="form-textarea"></textarea>

                </div>

                <div class="form-group">

                    <label class="form-label">{{ __('cityhall.visible_to') }}</label>

                    <label><input type="radio" name="petScope" value="class" checked> {{ __('cityhall.just_my_class') }}</label>
                    <label><input type="radio" name="petScope" value="grade"> {{ __('cityhall.my_whole_grade') }}</label>

                </div>

                <div class="form-actions">

                    <button class="btn-submit" onclick="submitPetition()">
                        {{ __('cityhall.submit_petition') }}
                    </button>

                    <button class="btn-cancel" onclick="togglePetitionForm()">
                        {{ __('cityhall.cancel') }}
                    </button>

                </div>

            </div>


            <div class="sec-label">
                {{ __('cityhall.active_petitions') }}
            </div>


            @forelse($activePetitions as $petition)

                @php

                    $signatureCount = \App\Models\PetitionSignature::where(
                        'petition_id',
                        $petition->id
                    )->count();

                    $totalStudents = \App\Models\User::count();

                    $percentage = $totalStudents
                        ? round(($signatureCount / $totalStudents) * 100)
                        : 0;

                    $alreadySigned = \App\Models\PetitionSignature::where(
                        'petition_id',
                        $petition->id
                    )
                        ->where(
                            'student_id',
                            $studentId
                        )
                        ->exists();

                    $isOwner = $petition->created_by == $studentId;

                @endphp


                <div class="pet-card">

                    <div class="pet-card-top">

                        <div class="pet-title">

                            {{ $petition->title }}

                        </div>

                        <span class="pet-status ps-collecting">

                            {{ __('cityhall.petition_status.' . $petition->status) }}

                        </span>

                    </div>


                    <div class="pet-desc">

                        {{ $petition->description }}

                    </div>


                    <div class="pet-sig-bar">

                        <div class="pet-sig-track">

                            <div class="pet-sig-fill" style="width:{{ $percentage }}%">

                            </div>

                        </div>

                        <span class="pet-sig-count">

                            <i class="ti ti-pencil"></i>

                            {{ trans_choice('cityhall.signatures', $signatureCount) }}

                        </span>

                    </div>


                    <div class="pet-meta">

                        @if($isOwner)

                            {{ __('cityhall.you_started') }}
                        @else
                            {{ __('cityhall.started', ['time' => $petition->created_at->diffForHumans()]) }}

                        @endif

                    </div>


                    @if($isOwner)

                        <div class="signed-msg" style="background:var(--gold-light);
                                 border-color:var(--gold-border);
                                 color:var(--gold);">

                            <i class="ti ti-star"></i>
                            {{ __('cityhall.your_petition') }}

                        </div>

                    @elseif($alreadySigned)

                        <div class="signed-msg">

                            <i class="ti ti-circle-check"></i>
                            {{ __('cityhall.already_signed') }}

                        </div>

                    @else

                        <button class="sign-btn" onclick="signPetition({{ $petition->id }})">

                            <i class="ti ti-pencil"></i>
                            {{ __('cityhall.sign_petition') }}

                        </button>

                    @endif

                </div>

            @empty

                <div class="empty-state">

                    <i class="ti ti-writing"></i>
                    {{ __('cityhall.no_active_petitions') }}

                </div>

            @endforelse



            <div class="sec-label mt-4">
                {{ __('cityhall.past_petitions') }}
            </div>


            @forelse($pastPetitions as $petition)

                    <div class="pet-card {{ $petition->status }}">

                        <div class="pet-card-top">

                            <div class="pet-title">

                                {{ $petition->title }}

                            </div>

                            <span class="pet-status">

                                {{ __('cityhall.petition_status.' . $petition->status) }}

                            </span>

                        </div>

                        <div class="pet-meta">

                            {{ trans_choice('cityhall.signatures', \App\Models\PetitionSignature::where('petition_id', $petition->id)->count()) }}

                        </div>

                        @if($petition->tutor_feedback)

                            <div class="pet-feedback">

                                <strong>{{ __('cityhall.tutor') }}</strong>

                                {{ $petition->tutor_feedback }}

                            </div>

                        @endif

                    </div>

            @empty

                <div class="empty-state">

                    <i class="ti ti-history"></i>
                    {{ __('cityhall.no_past_petitions') }}

                </div>

            @endforelse

        </div><!-- /section-petition -->

        <!-- ═══════════════════ CITY NAME / QUOTE PROPOSAL ═══════════════════ -->
        <div class="cc-section" id="section-name" role="tabpanel" aria-labelledby="tab-name">
        <div class="cc-header" id="city-proposal-card" style="flex-direction:column; align-items:stretch; gap:12px; padding:1.25rem 1.5rem;">
            <div class="cc-title">{{ __('cityhall.propose_title') }}</div>
            <div class="cc-subtitle" style="font-size:15px; line-height:1.5;">{{ __('cityhall.propose_text') }}</div>
            <div style="display:flex; gap:16px; flex-wrap:wrap;">
                <form id="city-name-form" style="flex:1; min-width:220px;">
                    @csrf
                    <label class="text-sm" style="display:block; margin-bottom:4px;">{{ __('cityhall.city_name') }}</label>
                    @if ($myCityProposals->has('name'))
                        <div class="text-sm" style="color:#7A5C00;">{{ __('cityhall.pending', ['value' => $myCityProposals['name']->value]) }}</div>
                    @else
                        <div style="display:flex; gap:8px;">
                            <input type="text" name="value" maxlength="255" required class="form-input" placeholder="{{ __('cityhall.new_city_name') }}">
                            <button type="submit" class="btn-submit" style="flex:none; padding:9px 18px;">{{ __('cityhall.propose') }}</button>
                        </div>
                    @endif
                </form>
                <form id="city-quote-form" style="flex:1; min-width:220px;">
                    @csrf
                    <label class="text-sm" style="display:block; margin-bottom:4px;">{{ __('cityhall.city_quote') }}</label>
                    @if ($myCityProposals->has('quote'))
                        <div class="text-sm" style="color:#7A5C00;">{{ __('cityhall.pending', ['value' => $myCityProposals['quote']->value]) }}</div>
                    @else
                        <div style="display:flex; gap:8px;">
                            <input type="text" name="value" maxlength="255" required class="form-input" placeholder="{{ __('cityhall.new_city_quote') }}">
                            <button type="submit" class="btn-submit" style="flex:none; padding:9px 18px;">{{ __('cityhall.propose') }}</button>
                        </div>
                    @endif
                </form>
            </div>
            <div id="city-proposal-feedback" class="text-sm"></div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                function wireForm(formId, type) {
                    const form = document.getElementById(formId);
                    if (!form) return;
                    form.addEventListener('submit', function (e) {
                        e.preventDefault();
                        const value = form.querySelector('input[name="value"]').value;
                        fetch('{{ route("education.city-proposal.create") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({ type: type, value: value })
                        })
                            .then(r => r.json())
                            .then(data => {
                                document.getElementById('city-proposal-feedback').textContent = data.message;
                                if (data.success) setTimeout(() => location.reload(), 900);
                            });
                    });
                }
                wireForm('city-name-form', 'name');
                wireForm('city-quote-form', 'quote');
            });
        </script>
        </div><!-- /section-name -->

    </div><!-- /cc-layout -->

    <script>

        // ── TAB SWITCHER ──
        function switchTab(tab) {
            ['referendum', 'petition', 'name'].forEach(function (name) {
                document.getElementById('section-' + name).classList.toggle('visible', name === tab);
                document.getElementById('tab-' + name).setAttribute('aria-selected', name === tab);
            });
        }

        // City Hall's links open their tab (?tab=petition, ?topic=city-name, ?topic=city-quote)
        if (new URLSearchParams(window.location.search).get('tab') === 'petition') switchTab('petition');
        @if (in_array($topic, ['city-name', 'city-quote'], true)) switchTab('name'); @endif

        // ── SIGN PETITION ──
        function signPetition(petitionId) {
            if (!confirm(CC_T.sign_confirm)) return;

            // IT TEAM: replace URL with Laravel route
            fetch('/education/petition/' + petitionId + '/sign', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || CC_T.went_wrong);
                    }
                })
                .catch(() => alert(CC_T.connection_error));
        }

        // ── PETITION FORM ──
        function togglePetitionForm() {
            const form = document.getElementById('newPetForm');
            const btn = document.getElementById('newPetBtn');
            const isOpen = form.classList.toggle('open');
            btn.style.display = isOpen ? 'none' : 'flex';
            if (isOpen) document.getElementById('petTitle').focus();
        }

        function submitPetition() {
            const title = document.getElementById('petTitle').value.trim();
            const desc = document.getElementById('petDesc').value.trim();
            if (!title) { alert(CC_T.title_required); return; }
            if (!desc) { alert(CC_T.description_required); return; }
            const scope = document.querySelector('input[name="petScope"]:checked').value;

            // IT TEAM: replace URL with Laravel route
            fetch('/education/petition/create', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ title: title, description: desc, scope: scope })
            })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        alert(CC_T.petition_submitted);
                        document.getElementById('petTitle').value = '';
                        document.getElementById('petDesc').value = '';
                        togglePetitionForm();
                    } else {
                        alert(data.message || CC_T.went_wrong);
                    }
                })
                .catch(() => alert(CC_T.connection_error));
        }
    </script>
@endsection