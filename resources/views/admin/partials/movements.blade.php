{{-- The movements of a student's account, each with the form that undoes it: on the student's page and on «Undo or correct a payment».
     Expects $entries (Transaction1, the newest first) and $back, what is added to the address to come back to the same place. --}}
<div class="card mb-4">
    <div class="card-header"><strong>Movements of the account</strong> <span class="text-muted">· the last hundred; write the reason to undo one</span></div>
    <div class="card-body p-0"><div class="zv-moves"><table class="table mb-0 align-middle">
        <thead><tr><th>Date</th><th>What</th><th class="text-end">Amount</th><th class="text-end">Balance</th><th>Undo it</th></tr></thead>
        <tbody>
        @forelse ($entries as $e)
            <tr>
                <td class="text-nowrap">{{ $e->transaction_date?->format('j M Y, H:i') }}</td>
                <td>{{ $e->description }}</td>
                <td class="text-end text-nowrap">{{ $e->type === 'credit' ? '+' : '−' }} {{ number_format(abs($e->amount), 2) }}</td>
                <td class="text-end text-nowrap">{{ number_format($e->balance, 2) }}</td>
                <td>
                    @if (!empty(($e->meta ?? [])['reversed_by']))
                        <span class="text-muted">Undone</span>
                    @elseif (!in_array($e->category, ['Reversal', 'Admin Adjustment', 'Autopilot']))
                        <form method="POST" action="{{ route('admin.ledger.reverse', $e->id) }}{{ $back ?? '' }}" class="d-flex gap-1" onsubmit="return confirm('Undo this movement?')">
                            @csrf
                            <input type="text" name="reason" class="form-control form-control-sm" required minlength="5" maxlength="500" placeholder="Reason" aria-label="Reason" style="min-width: 130px">
                            <button class="btn btn-sm btn-outline-danger">Undo</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-muted p-3">No movements yet.</td></tr>
        @endforelse
        </tbody>
    </table></div></div>
</div>
