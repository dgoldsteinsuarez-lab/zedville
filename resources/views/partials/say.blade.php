{{-- How a page's script fills a text of App\Support\Hybrid::forScript(): zvSay("You have :amount", { amount: "1.000 Ƶ" }). In a hybrid
     class the English next to the language to learn asks for ":en_amount" and gets the value in English - "Ƶ 1,000", "20%",
     "Current account" - as Hybrid::english() does on the server. A value may bring both itself: { own: "6 de diciembre", en: "6 December" }. --}}
<script>
    (function () {
        const style = @json(\App\Support\Money::style());
        const gap = style.thou === '.' ? '\\.' : '[\\u202F\\u00A0 ]';
        const number = new RegExp('(\\d{1,3}(?:' + gap + '\\d{3})+(?!\\d)|\\d+)(?:,(\\d+))?(?:[\\u202F\\u00A0 ]?(Ƶ|%))?', 'gu');
        const word = (value) => (window.zvEnWords || {})[value] || [];
        window.zvOwn = (value) => value?.own ?? word(value)[0] ?? value;
        window.zvEn = (value) => value?.en ?? word(value)[1] ?? (style.dec === '.' ? value : String(value).replace(number, (all, whole, cents, unit) => {
            const written = (/\D/.test(whole) ? whole.replace(/\D/g, '').replace(/\B(?=(\d{3})+(?!\d))/g, ',') : whole) + (cents ? '.' + cents : '');
            return unit === 'Ƶ' ? 'Ƶ\u00A0' + written : written + (unit || '');
        }));
        window.zvSay = (text, values) => Object.keys(values || {}).sort((a, b) => b.length - a.length)
            .reduce((all, name) => all.split(':en_' + name).join(window.zvEn(values[name])).split(':' + name).join(window.zvOwn(values[name])), String(text));
    })();
</script>
