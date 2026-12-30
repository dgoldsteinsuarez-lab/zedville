@extends('layouts.admin')

@section('title', 'NPOs')

@section('title_actions')<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#npoModal">+ Add a charity</button>@endsection

{{-- The charities the students can give money to. One form in a window for a new one and for a change: the button fills it. --}}
@section('content')
<div class="container-fluid">
    @if ($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <form method="GET" action="{{ url('admin/npos') }}" class="zv-filters">
        <input type="search" class="form-control" name="search" value="{{ request('search') }}" placeholder="Name of the charity" aria-label="Name of the charity">
        <button type="submit" class="btn btn-outline-primary">Search</button>
    </form>

    <div class="card">
        <div class="card-body p-0">
            <table class="table mb-0 align-middle">
                <thead><tr><th></th><th>Charity</th><th>What it does</th><th>Its bank account</th><th></th></tr></thead>
                <tbody>
                @forelse ($npos as $npo)
                    <tr>
                        <td style="width: 74px">@if ($picture = \App\Services\DonationService::picture($npo))<img src="{{ $picture }}" alt="" width="58" height="58" loading="lazy" style="object-fit: cover; border-radius: 8px">@endif</td>
                        <td><strong>{{ $npo->name }}</strong><span class="zv-under">{{ $npo->category }}</span>@unless ($npo->status)<span class="zv-tag zv-tag--amber">Hidden from the students</span>@endunless</td>
                        <td style="min-width: 240px">{{ Str::limit($npo->content, 110) }}</td>
                        <td class="text-nowrap">{{ $npo->account_number ?: '—' }}<span class="zv-under">{{ $npo->bank_name }}</span></td>
                        <td><div class="zv-row-do">
                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#npoModal"
                                data-npo="{{ json_encode(['status' => (int) $npo->status, 'picture' => $picture] + $npo->only(['id', 'category', 'name', 'sort_order', 'content', 'bank_name', 'account_number'])) }}">Edit</button>
                            <button type="button" class="btn btn-sm btn-outline-danger" data-delete="{{ url('admin/npo/delete/' . $npo->id) }}" data-name="{{ $npo->name }}">Delete</button>
                        </div></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-muted p-3">{{ request('search') ? 'No charity with that name.' : 'No charities yet: add the first one.' }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<section class="themeModal">
<form id="npoForm" action="{{ url('admin/npo/add-npo') }}" data-update="{{ url('admin/npo/update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="modal fade" id="npoModal" tabindex="-1" aria-labelledby="npoTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg"><div class="modal-content">
            <div class="modal-header"><h4 class="modal-title fs-16 fw-700" id="npoTitle">Add a charity</h4><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body"><div class="row g-3">
                <div class="col-md-6"><label class="form-label" for="npo-name">Name</label><input type="text" class="form-control" name="name" id="npo-name" maxlength="150" required></div>
                <div class="col-md-6"><label class="form-label" for="npo-category">Kind</label><input type="text" class="form-control" name="category" id="npo-category" maxlength="100" placeholder="e.g. Animals" required></div>
                <div class="col-12"><label class="form-label" for="npo-content">What it does</label><textarea class="form-control" name="content" id="npo-content" rows="4"></textarea></div>
                <div class="col-md-6"><label class="form-label" for="npo-bank">Name on its bank account</label><input type="text" class="form-control" name="bank_name" id="npo-bank" maxlength="150"></div>
                <div class="col-md-6"><label class="form-label" for="npo-account">Account number</label><input type="text" class="form-control" name="account_number" id="npo-account" maxlength="100" placeholder="1234-5678-9012">
                    <div class="form-text">Without a number it isn't offered in the bank.</div></div>
                <div class="col-md-6"><label class="form-label" for="npo-image">Picture</label><input type="file" class="form-control" name="image" id="npo-image" accept="image/*"><img id="npo-picture" src="" alt="" width="90" class="mt-2 d-none"></div>
                <div class="col-md-3"><label class="form-label" for="npo-status">Do the students see it?</label><select class="form-select" name="status" id="npo-status"><option value="1">Yes</option><option value="0">No</option></select></div>
                <div class="col-md-3"><label class="form-label" for="npo-order">Place in the list</label><input type="number" class="form-control" name="sort_order" id="npo-order" min="0" value="0"></div>
            </div></div>
            <div class="modal-footer"><button type="button" class="secondaryBtn theme-text-mute" data-bs-dismiss="modal">Close</button><button type="submit" class="themeBtn text-white">Save</button></div>
        </div></div>
    </div>
</form>
</section>

<script src="{{ asset('libs/sweetalert2/sweetalert2-11.26.34.all.min.js') }}"></script>
<script>
(function () {
    const form = document.getElementById('npoForm'), picture = document.getElementById('npo-picture'), add = form.action;
    const fields = { name: 'name', category: 'category', content: 'content', bank_name: 'bank', account_number: 'account', status: 'status', sort_order: 'order' };
    // the window opens empty from «+ Add a charity» and filled from «Edit»
    document.getElementById('npoModal').addEventListener('show.bs.modal', function (event) {
        const npo = event.relatedTarget && event.relatedTarget.dataset.npo ? JSON.parse(event.relatedTarget.dataset.npo) : null;
        form.reset();
        form.action = npo ? form.dataset.update + '/' + npo.id : add;
        document.getElementById('npoTitle').textContent = npo ? 'Change ' + npo.name : 'Add a charity';
        for (const key in npo ? fields : {}) { document.getElementById('npo-' + fields[key]).value = npo[key] ?? ''; }
        picture.src = npo && npo.picture ? npo.picture : '';
        picture.classList.toggle('d-none', !(npo && npo.picture));
    });
    document.querySelectorAll('[data-delete]').forEach(function (button) {
        button.addEventListener('click', function () {
            const number = String(Math.floor(1000 + Math.random() * 9000));
            Swal.fire({
                title: 'Delete ' + button.dataset.name + '?',
                html: '<p>It can\'t be undone. Write this number to confirm it:</p><h2 style="color: #dc3545; font-weight: bold">' + number + '</h2><input type="text" id="confirmCode" class="swal2-input" inputmode="numeric" aria-label="The number shown above">',
                icon: 'warning', showCancelButton: true, confirmButtonText: 'Yes, delete it', confirmButtonColor: '#dc3545',
                preConfirm: () => document.getElementById('confirmCode').value.trim() === number || (Swal.showValidationMessage('That isn\'t the number.'), false),
            }).then((result) => { if (result.isConfirmed) { window.location.href = button.dataset.delete; } });
        });
    });
})();
</script>
@endsection
