{{-- The receipt of the order just paid (Daniel, 2026-11-15: "tique después de
     comprar"; OrderController::receipt): a shop that checks out at /order/place
     includes this once and adds zvReceiptLink(res) to its payment message. --}}
@once
<style>
    .zv-receipt-link { display: inline-block; margin-top: 12px; font-weight: 700; color: #016950; text-decoration: underline; }
</style>
<script>
    window.zvReceiptLink = function (res) {
        if (!res || !res.receipt_url) return '';
        const link = document.createElement('a');
        link.href = res.receipt_url;
        link.className = 'zv-receipt-link';
        link.textContent = @json('🧾 ' . __('shop.receipt.see'));

        return '<br>' + link.outerHTML;
    };
</script>
@endonce
