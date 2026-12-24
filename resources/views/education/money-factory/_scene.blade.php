{{-- The Money Factory as a picture to explore (Daniel, 2026-11-02: "me gustaría hacerlo más visual
     ... con más imágenes, y si el cursor pasa por un sitio darle la posibilidad de abrirlo"): each
     place glows and says its name when the cursor is on it, and opens what it is about - a window
     (what money is, why Zedland prints it, how a banknote is made), the exchange or the tracker on
     this page, or a page apart. The same places are listed under the picture, for phones. A hybrid
     class gets the windows' short texts ("en híbrido, haz todo más corto y sencillo"). --}}
<section class="zm-card zm-scene-box" aria-labelledby="zm-scene-title" x-data="zmScene()" @keydown.escape.window="close()">
    <h2 id="zm-scene-title"><span class="zm-ico" aria-hidden="true">🗺️</span>{{ __('money.scene_title') }}</h2>
    <p class="zm-small" style="margin:-4px 0 10px">{{ __('money.scene_hint') }}</p>

    <div class="zm-scene">
        @if ($scene['image'])
            <img class="zm-scene-art" src="{{ $scene['image'] }}" alt="{{ __('money.scene_title') }}">
        @else
            @include('education.money-factory._scene-art')
        @endif
        @foreach ($scene['spots'] as $key => $spot)
            {{-- near the right edge the name opens to the left, near the bottom upwards --}}
            <button type="button" class="zm-spot zm-spot--{{ $key }}{{ $spot['x'] > 75 ? ' is-right' : '' }}{{ $spot['y'] > 70 ? ' is-up' : '' }}" style="left:{{ $spot['x'] }}%;top:{{ $spot['y'] }}%"
                    @click="go(@js($spot['open']), $el)">
                <span class="zm-spot-dot" aria-hidden="true">{{ $spot['icon'] }}</span>
                <span class="zm-spot-label">{{ $spot['label'] }}</span>
            </button>
        @endforeach
    </div>

    <ul class="zm-spot-list">
        @foreach ($scene['spots'] as $spot)
            <li><button type="button" @click="go(@js($spot['open']), $el)"><span aria-hidden="true">{{ $spot['icon'] }}</span> {{ $spot['label'] }}</button></li>
        @endforeach
    </ul>

    {{-- the windows --}}
    <div class="zm-pop-back" x-show="open" x-cloak x-transition.opacity @click.self="close()">
        <div class="zm-pop" role="dialog" aria-modal="true" :aria-labelledby="'zm-pop-' + open">
            <button type="button" class="zm-pop-close" x-ref="close" @click="close()" aria-label="{{ __('money.close') }}">✕</button>

            {{-- the coin: what money is, and its three functions (ECB: medium of exchange, unit of account, store of value) --}}
            <div x-show="open === 'what'">
                <h2 id="zm-pop-what"><span class="zm-ico" aria-hidden="true">💰</span>{{ __('money.what_title') }}</h2>
                <p class="zm-pop-lead">{{ __('money.functions_intro') }}</p>
                <div class="zm-tells zm-tells--3">
                    @foreach (['exchange' => 'swap', 'account' => 'price', 'store' => 'save'] as $function => $view)
                        <figure class="zm-tell">
                            <img src="{{ \App\Support\PlacePicture::url('money-factory', $view) }}" alt="" loading="lazy">
                            <figcaption><strong>{{ __('money.function_' . $function) }}</strong><span>{{ __('money.function_' . $function . '_text') }}</span></figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>

            {{-- the president of the Central Bank: why Zedland prints money, a picture for each reason (Daniel,
                 2026-12-23: "similar here: and add that higher price means inflation, and that inflation is like
                 a tax, because everyone pays a bit more any time they buy") --}}
            <div x-show="open === 'why'">
                <h2 id="zm-pop-why"><span class="zm-ico" aria-hidden="true">🏛️</span>{{ __('money.why_title') }}</h2>
                <div class="zm-says">
                    @if ($face = \App\Support\PlacePicture::url('money-factory', 'president'))
                        <img class="zm-says-who" src="{{ $face }}" alt="">
                    @else
                        <span class="zm-says-who" aria-hidden="true">👩‍💼</span>
                    @endif
                    <p class="zm-says-text">{{ __('money.president_hello') }} {{ __('money.why_text') }}</p>
                </div>
                <div class="zm-tells">
                    @foreach (['worn' => 'worn', 'grow' => 'grow', 'much' => 'much', 'tax' => 'tax'] as $reason => $view)
                        @continue($hybrid && $reason === 'tax')
                        <figure class="zm-tell">
                            <img src="{{ \App\Support\PlacePicture::url('money-factory', $view) }}" alt="" loading="lazy">
                            <figcaption><strong>{{ __('money_story.why_' . $reason) }}</strong>@unless ($hybrid && $reason !== 'much')<span>{{ __('money_story.why_' . $reason . '_text') }}</span>@endunless</figcaption>
                        </figure>
                    @endforeach
                </div>
                @unless ($hybrid)
                    <a class="zm-btn zm-pop-go" href="{{ route('education.money-factory.circulation') }}">{{ __('money_story.why_see') }} →</a>
                @endunless
            </div>

            {{-- the factory: how a banknote is made, one step at a time --}}
            <div x-show="open === 'how'" x-data="{ step: 0, last: 4 }">
                <h2 id="zm-pop-how"><span class="zm-ico" aria-hidden="true">🏭</span>{{ __('money.how_title') }}</h2>
                @foreach (['design' => 'design', 'paper' => 'paper', 'print' => 'print', 'security' => 'light', 'check' => 'cut'] as $step => $view)
                    <figure class="zm-tell zm-tell--big" x-show="step === {{ $loop->index }}" @unless ($loop->first) x-cloak @endunless>
                        <img src="{{ \App\Support\PlacePicture::url('money-factory', $view) }}" alt="" loading="lazy">
                        <figcaption><strong>{{ $loop->iteration }}. {{ __('money.step_' . $step) }}</strong><span>{{ __('money.step_' . $step . '_text') }}</span></figcaption>
                    </figure>
                @endforeach
                <div class="zm-walk">
                    <button type="button" class="zm-walk-go" @click="step = Math.max(0, step - 1)" :disabled="step === 0" aria-label="{{ __('money_story.step_back') }}">←</button>
                    <span class="zm-walk-dots">
                        @for ($i = 0; $i < 5; $i++)
                            <button type="button" :class="{ 'is-on': step === {{ $i }} }" @click="step = {{ $i }}" aria-label="{{ $i + 1 }}"></button>
                        @endfor
                    </span>
                    <button type="button" class="zm-walk-go" @click="step = Math.min(last, step + 1)" :disabled="step === last" aria-label="{{ __('money_story.step_next') }}">→</button>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // The picture's places: a window opens over the page; a "#part" scrolls to it; a page opens.
    window.zmScene = function () {
        return {
            open: null,
            from: null,
            go(target, el) {
                if (target.startsWith('#')) {
                    document.querySelector(target)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                } else if (target.includes('/')) {
                    window.location.href = target;
                } else {
                    this.from = el;
                    this.open = target;
                    document.documentElement.style.overflow = 'hidden';
                    this.$nextTick(() => this.$refs.close.focus());
                }
            },
            close() {
                if (!this.open) return;
                this.open = null;
                document.documentElement.style.overflow = '';
                this.from && this.from.focus();
            },
        };
    };
</script>
