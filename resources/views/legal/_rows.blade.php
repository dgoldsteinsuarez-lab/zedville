{{-- A table of two columns: what it is about, and the text. --}}
<table class="lg-table is-rows"><tbody>@foreach ($rows as [$head, $cell])<tr><th scope="row">{{ $h($head) }}</th><td>{{ $h($cell) }}</td></tr>@endforeach</tbody></table>
