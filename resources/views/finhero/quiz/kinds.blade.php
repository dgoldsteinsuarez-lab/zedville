{{-- Task 18, the two kinds of taxes (App\Services\Finhero\Tax\DirectOrIndirect): the words to match, and the way to
     the Tax Office, where they are explained. --}}
<section class="zq-card" aria-labelledby="zq-words">
    <h2 id="zq-words">{{ __('tax.kinds.words') }}</h2>
    <p class="ztw-words">
        @foreach ($stage['words'] as $word)
            <span class="ztw-word">{{ $word }}</span>
        @endforeach
    </p>
    <p class="zq-legend"><a href="{{ route('tax-office.index') }}">{{ __('tax.kinds.see') }}</a></p>
</section>
<style>
    .ztw-words { display: flex; flex-wrap: wrap; gap: 8px; margin: 0; }
    .ztw-word { display: inline-block; padding: 6px 12px; border-radius: 999px; background: #F0FBF7; border: 1px solid #00A47D; font-weight: 700; font-size: 15px; }
</style>
