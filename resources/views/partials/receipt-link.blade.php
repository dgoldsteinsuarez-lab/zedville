{{-- The receipt of the order just paid (Daniel, 2026-11-15: "tique después de
     comprar"; OrderController::receipt): a shop that checks out at /order/place
     includes this once and adds zvReceiptLink(res) to its payment message. With the order it also sends zvShipping(), who it is
     for: what lasts goes to the student's closet, or to the classmate's who gets it as a present (App\Services\Wardrobe), and the
     message says so. --}}
@once
<style>
    .zv-receipt-link { display: inline-block; margin-top: 12px; font-weight: 700; color: #016950; text-decoration: underline; }
    .zv-closet-line { margin: 10px 0 0; font-size: 15px; } .zv-closet-line a { font-weight: 700; color: #016950; text-decoration: underline; }
</style>
<script>
    window.zvReceiptLink = function (res) {
        if (!res || !res.receipt_url) return '';
        const link = document.createElement('a');
        link.href = res.receipt_url;
        link.className = 'zv-receipt-link';
        link.textContent = @json('🧾 ' . __('shop.receipt.see'));

        return '<br>' + link.outerHTML + (res.closet ? zvCloset(res.closet) : '');
    };
    // {text, url, see}: where the thing is now
    function zvCloset(closet) {
        const line = document.createElement('p');
        line.className = 'zv-closet-line';
        line.textContent = '🧥 ' + closet.text + ' ';
        if (closet.url) {
            const link = document.createElement('a');
            link.href = closet.url;
            link.textContent = closet.see;
            line.append(link);
        }

        return line.outerHTML;
    }
    window.zvShipping = function () {
        const to = document.getElementById('shippingType')?.value || 'self';

        return { ship_to: to, recipient_id: to === 'classmate' ? document.getElementById('classmateSelect')?.value || null : null };
    };
</script>
@endonce
