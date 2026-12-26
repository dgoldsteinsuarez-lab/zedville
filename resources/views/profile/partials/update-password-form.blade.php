{{-- Settings > Password: the student chooses a new password. Nobody can see the old one (it is stored encrypted), and
     the page says so: with asterisks in the empty boxes it looked as if it were there and couldn't be shown (Daniel,
     2026-12-25: "cuál es el propósito de la página Password, no se ve el password"). --}}
<form method="post" action="{{ route('password.update') }}" class="zv-pass" id="zvPass">
    @csrf
    @method('put')
    <div class="zv-pass-head">
        <span aria-hidden="true">🔒</span>
        <div>
            <h2>{{ __('profile.password_title') }}</h2>
            <p>{{ __('profile.password_intro') }}</p>
        </div>
    </div>
    @foreach ([
        ['showpswd', 'current_password', __('profile.old_password'), 'current-password'],
        ['newshowpswd', 'password', __('profile.new_password'), 'new-password'],
        ['renewshowpswd', 'password_confirmation', __('profile.re_confirm_password'), 'new-password'],
    ] as [$id, $name, $label, $autocomplete])
        <div class="zv-pass-row">
            <label for="{{ $id }}">{{ $label }}</label>
            <div>
                <div class="relative pswtoggle">
                    <input type="password" id="{{ $id }}" name="{{ $name }}" class="form-control" autocomplete="{{ $autocomplete }}" required>
                    <span class="absolute togglePsw inset-y-0 right-3 flex items-center" title="{{ __('profile.password_show') }}">
                        <svg class="showPsw" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12" cy="12" r="3.5" stroke="currentColor"></circle>
                                <path d="M20.188 10.9343C20.5762 11.4056 20.7703 11.6412 20.7703 12C20.7703 12.3588 20.5762 12.5944 20.188 13.0657C18.7679 14.7899 15.6357 18 12 18C8.36427 18 5.23206 14.7899 3.81197 13.0657C3.42381 12.5944 3.22973 12.3588 3.22973 12C3.22973 11.6412 3.42381 11.4056 3.81197 10.9343C5.23206 9.21014 8.36427 6 12 6C15.6357 6 18.7679 9.21014 20.188 10.9343Z" stroke="currentColor"></path>
                            </svg>
                        <svg class="hidePsw" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9.39453 10.5156C9.1445 10.9535 9 11.4596 9 12C9 13.6569 10.3431 15 12 15C12.5402 15 13.0455 14.8544 13.4834 14.6045L14.2109 15.332C13.5774 15.7532 12.8178 16 12 16C9.79086 16 8 14.2091 8 12C8 11.1821 8.24569 10.4217 8.66699 9.78809L9.39453 10.5156ZM12 8C14.2091 8 16 9.79086 16 12C16 12.2736 15.9722 12.5407 15.9199 12.7988L14.9961 11.875C14.9322 10.3173 13.6819 9.06629 12.124 9.00293L11.2002 8.0791C11.4586 8.02668 11.7262 8 12 8Z" fill="currentColor"></path>
                                <path d="M7.21777 8.33887C5.92029 9.30039 4.86765 10.4393 4.19824 11.252C3.77388 11.7672 3.72949 11.8565 3.72949 12C3.72949 12.1435 3.77388 12.2328 4.19824 12.748C4.8934 13.592 6.00033 14.79 7.36719 15.7734C8.73818 16.7598 10.3282 17.5 12 17.5C13.1985 17.5 14.3541 17.1179 15.418 16.5391L16.1523 17.2734C14.9184 17.987 13.5099 18.4999 12 18.5C10.0362 18.5 8.24221 17.6346 6.7832 16.585C5.32033 15.5325 4.15073 14.2639 3.42578 13.3838C3.07382 12.9565 2.72949 12.5741 2.72949 12C2.72949 11.4259 3.07382 11.0435 3.42578 10.6162C4.10362 9.79325 5.16942 8.63002 6.50098 7.62207L7.21777 8.33887ZM12 5.5C13.9638 5.50007 15.7578 6.36537 17.2168 7.41504C18.6797 8.46756 19.8493 9.73608 20.5742 10.6162C20.9262 11.0435 21.2705 11.4259 21.2705 12C21.2705 12.5741 20.9262 12.9565 20.5742 13.3838C20.0937 13.9672 19.416 14.7192 18.5889 15.4678L17.8809 14.7598C18.6764 14.0438 19.3335 13.3165 19.8018 12.748C20.226 12.2329 20.2705 12.1435 20.2705 12C20.2705 11.8565 20.226 11.7671 19.8018 11.252C19.1066 10.408 17.9997 9.20998 16.6328 8.22656C15.2619 7.24022 13.6717 6.50007 12 6.5C11.3058 6.5 10.6259 6.62876 9.96973 6.84863L9.18945 6.06836C10.0693 5.71793 11.0134 5.5 12 5.5Z" fill="currentColor"></path>
                                <path d="M5 2L21 18" stroke="currentColor"></path>
                            </svg>
                    </span>
                </div>
                @if ($name === 'password')<p class="zv-pass-check" data-check="long">{{ __('profile.password_rule') }}</p>@endif
                @if ($name === 'password_confirmation')<p class="zv-pass-check" data-check="same">{{ __('profile.password_same') }}</p>@endif
                @if ($errors->updatePassword->has($name))<p class="zv-pass-error" role="alert">{{ $errors->updatePassword->first($name) }}</p>@endif
            </div>
        </div>
    @endforeach
    <div class="zv-pass-foot">
        <button type="submit" class="themeBtn">{{ __('profile.update_password') }}</button>
        <p>{{ __('profile.password_forgot') }} <button type="submit" form="zvForgot" class="zv-pass-link">{{ __('profile.password_forgot_link') }}</button></p>
    </div>
</form>
{{-- it logs out: without the current password, the way back in is the log-in page's "Forgot password?" (Daniel, 2026-12-26) --}}
<form method="post" action="{{ route('logout') }}" id="zvForgot" hidden>
    @csrf
    <input type="hidden" name="forgot" value="1">
    <input type="hidden" name="lang" value="{{ app()->getLocale() }}">
</form>
<style>
    .zv-pass { max-width: 720px; }
    .zv-pass-head { display: flex; gap: 14px; align-items: flex-start; margin-bottom: 18px; padding: 14px 18px; border-radius: 14px; background: #E7FBF3; }
    .zv-pass-head > span { font-size: 30px; line-height: 1.1; }
    .zv-pass-head h2 { margin: 0 0 4px; font: 800 19px/1.3 "Manrope", sans-serif; color: #0F2A22; }
    .zv-pass-head p { margin: 0; font-size: 15px; line-height: 1.5; color: #33443E; }
    .zv-pass-row { display: grid; grid-template-columns: 220px minmax(0, 1fr); gap: 6px 16px; padding: 10px 0; }
    .zv-pass-row label { padding-top: 9px; font-size: 16px; font-weight: 600; line-height: 1.35; color: #0F2A22; }
    .zv-pass .form-control { width: 100%; min-height: 46px; padding: 8px 48px 8px 16px; border: 1px solid #B9C9C3; border-radius: 10px; background: #fff; font-size: 16px; color: #0F2A22; }
    .zv-pass .form-control:focus { border-color: #00A47D; outline: 2px solid #B7E3D6; }
    .zv-pass .togglePsw { cursor: pointer; }
    .zv-pass-check { margin: 6px 0 0; font-size: 14px; line-height: 1.4; color: #5B6B66; }
    .zv-pass-check::before { content: "○ "; }
    .zv-pass-check.is-ok { font-weight: 700; color: #016950; }
    .zv-pass-check.is-ok::before { content: "✓ "; }
    .zv-pass-error { margin: 6px 0 0; font-size: 14px; line-height: 1.4; font-weight: 700; color: #B4232B; }
    .zv-pass-foot { display: flex; flex-wrap: wrap; align-items: center; gap: 10px 18px; margin-top: 12px; }
    .zv-pass-foot p { flex: 1 1 260px; margin: 0; font-size: 14px; line-height: 1.45; color: #44564F; }
    .zv-pass-link { padding: 0; border: 0; background: none; font: inherit; font-weight: 700; color: #016950; text-decoration: underline; cursor: pointer; }
    @media (max-width: 640px) { .zv-pass-row { grid-template-columns: 1fr; } .zv-pass-row label { padding-top: 0; } }
</style>
<script>
    (function () {
        var form = document.getElementById('zvPass'); if (!form) return;
        var now = form.querySelector('#newshowpswd'), again = form.querySelector('#renewshowpswd');
        var check = function () {
            form.querySelector('[data-check=long]').classList.toggle('is-ok', now.value.length >= 8);
            form.querySelector('[data-check=same]').classList.toggle('is-ok', again.value !== '' && now.value === again.value);
        };
        now.addEventListener('input', check); again.addEventListener('input', check);
    })();
</script>
