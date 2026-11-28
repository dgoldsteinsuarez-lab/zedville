{{-- Who charged me this? (App\Services\MoneyFactory\WhoChargedMe): the student's Universal Bank statement for the
     month, three of whose charges shouldn't be there. Money in green with its sign, money out with a minus, as on the
     bank's own statement. --}}
<section class="zm-card" aria-labelledby="zm-charges">
    <h2 id="zm-charges"><span class="zm-ico" aria-hidden="true">🏦</span>{{ __('money_tasks.charges.statement', ['name' => auth()->user()->display_name]) }}</h2>
    <div style="overflow-x:auto">
        <table class="zm-table zm-statement">
            <thead>
                <tr>
                    <th>{{ __('money_tasks.charges.day') }}</th>
                    <th>{{ __('money_tasks.charges.what') }}</th>
                    <th class="num">{{ __('money_tasks.charges.amount') }}</th>
                    <th class="num">{{ __('money_tasks.charges.balance') }}</th>
                </tr>
            </thead>
            <tbody>
                <tr class="zm-statement-start">
                    <td></td>
                    <td>{{ __('money_tasks.charges.start') }}</td>
                    <td class="num"></td>
                    <td class="num">{{ zeds($stage['start']) }}</td>
                </tr>
                @foreach ($stage['lines'] as $line)
                    <tr>
                        <td>{{ $line['day'] }}</td>
                        <td>{{ $line['text'] }}</td>
                        <td class="num {{ $line['amount'] > 0 ? 'is-in' : '' }}">{{ zeds($line['amount'], true) }}</td>
                        <td class="num">{{ zeds($line['balance']) }}</td>
                    </tr>
                @endforeach
                <tr class="zm-statement-end">
                    <td></td>
                    <td>{{ __('money_tasks.charges.end') }}</td>
                    <td class="num"></td>
                    <td class="num">{{ zeds($stage['end']) }}</td>
                </tr>
            </tbody>
        </table>
    </div>
    @unless ($hybrid)
        <p class="zm-muted" style="margin:10px 0 0">{{ __('money_tasks.charges.how') }}</p>
    @endunless
</section>
<style>
    .zm-statement { font-size: 15px; }
    .zm-statement td.is-in { color: #016950; font-weight: 700; }
    .zm-statement .zm-statement-start td, .zm-statement .zm-statement-end td { font-weight: 700; background: #F2FBF7; }
</style>
