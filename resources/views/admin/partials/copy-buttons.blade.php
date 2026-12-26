{{-- Buttons with data-copy="text" copy that text and say so for a moment. --}}
@once
@push('scripts')
<script>
    document.querySelectorAll('[data-copy]').forEach(function (button) {
        const label = button.textContent;
        button.addEventListener('click', async function () {
            try {
                await navigator.clipboard.writeText(button.dataset.copy);
            } catch (e) { // without https the browser has no clipboard: an old way that still works
                const box = Object.assign(document.createElement('textarea'), { value: button.dataset.copy });
                document.body.append(box);
                box.select();
                document.execCommand('copy');
                box.remove();
            }
            button.textContent = 'Copied ✓';
            setTimeout(() => { button.textContent = label; }, 1800);
        });
    });
</script>
@endpush
@endonce
