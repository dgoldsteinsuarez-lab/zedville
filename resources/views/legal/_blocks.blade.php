{{-- What follows a heading in lang/<language>/legal.php: paragraphs, lists of texts and tables (their first row is the headings). --}}
@foreach ($blocks as $block)
    @if (is_string($block))
        <p>{{ $h($block) }}</p>
    @elseif (is_string($block[0]))
        <ul>@foreach ($block as $line)<li>{{ $h($line) }}</li>@endforeach</ul>
    @else
        <table class="lg-table">
            <thead><tr>@foreach ($block[0] as $head)<th scope="col">{{ $h($head) }}</th>@endforeach</tr></thead>
            <tbody>@foreach (array_slice($block, 1) as $row)<tr>@foreach ($row as $i => $cell)<td data-head="{{ $block[0][$i] }}">{{ $h($cell) }}</td>@endforeach</tr>@endforeach</tbody>
        </table>
    @endif
@endforeach
