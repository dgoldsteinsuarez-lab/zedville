@extends('layouts.admin')

@section('title', 'City Mall Store')

@section('content')

    @push('styles')
        <style>
            :root {
                --primary-teal: #00805F;
                --primary-dark: #00694E;
                --border: #e5e7eb;
                --danger: #ff7675;
            }

            .upload-card {
                background: #fff;
                border-radius: 16px;
                border: 1px solid var(--border);
                box-shadow: 0 10px 25px rgba(0, 0, 0, .05);
                overflow: hidden;
            }

            .card-header {
                padding: 16px 20px;
                border-bottom: 1px solid var(--border);
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .table-container {
                overflow-x: auto;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                min-width: 700px;
            }

            th,
            td {
                padding: 12px;
                border-bottom: 1px solid #f1f1f1;
            }

            th {
                background: #f9fafb;
                font-size: 12px;
                text-transform: uppercase;
            }

            .grid-input {
                width: 100%;
                padding: 8px 10px;
                border: 1px solid var(--border);
                border-radius: 6px;
            }

            .file-btn {
                display: inline-block;
                padding: 6px 10px;
                border: 1px dashed var(--primary-teal);
                border-radius: 6px;
                cursor: pointer;
                font-size: 12px;
                color: var(--primary-dark);
            }

            .btn {
                padding: 8px 16px;
                border-radius: 8px;
                border: none;
                cursor: pointer;
                font-weight: 600;
            }

            .btn-primary {
                background: var(--primary-teal);
                color: #fff;
            }

            .btn-secondary {
                background: #fff;
                border: 1px solid var(--border);
                color: #333;
            }

            .btn-icon {
                /*background:none;
            border:none;
            cursor:pointer;
            font-size:16px;*/
                /* padding: 6px; */
                border-radius: 6px;
                border: none;
                cursor: pointer;
                background: transparent;
                color: var(--text-muted);
                font-size: 16px;
            }

            /*.btn-icon.delete{color:var(--danger);}*/

            #ajaxLoader {
                position: fixed;
                inset: 0;
                background: rgba(255, 255, 255, .7);
                display: none;
                align-items: center;
                justify-content: center;
                z-index: 9999;
            }

            #ajaxLoader.show {
                display: flex;
            }
        </style>
    @endpush

    {{-- LOADER --}}
    <div id="ajaxLoader">
        <strong>Processing…</strong>
    </div>

    {{-- ================= LIST VIEW ================= --}}
    <div id="productListView">

        <div class="upload-card">
            <div class="card-header">
                <h3 class="fs-18 fw-700 mb-0">Stores</h3>
                <button class="btn btn-primary" onclick="showAdd()">+ Add Store</button>
            </div>

            {{-- SEARCH --}}
            <div style="padding:12px 20px;">
                <input type="text" id="searchInput" class="grid-input" placeholder="Search store..."
                    onkeyup="applySearch()">
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Picture</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="storeList" class="zv-rows"></tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div style="padding:15px; display:flex; justify-content:flex-end; gap:10px; align-items:center;">
                <button class="btn btn-secondary" onclick="prevPage()">Prev</button>
                <span id="pageInfo"></span>
                <button class="btn btn-secondary" onclick="nextPage()">Next</button>
            </div>
        </div>
    </div>

    {{-- ================= ADD VIEW ================= --}}
    <div id="addView" style="display:none">

        <div class="upload-card">
            <div class="card-header">
                <h3>Add Stores</h3>
                <button class="btn btn-secondary" onclick="showList()">← Back</button>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Store Name</th>
                            <th>Image</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="addTable"></tbody>
                </table>
            </div>

            <div style="padding:15px; text-align:right">
                <button class="btn btn-secondary" onclick="addRow()">+ Add Row</button>
                <button class="btn btn-primary" onclick="submitStores()">Save</button>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script src="{{ asset('libs/sweetalert2/sweetalert2-11.26.34.all.min.js') }}"></script>
    <script>
        /* VIEW SWITCH */
        function showAdd() {
            productListView.style.display = 'none';
            addView.style.display = 'block';
        }
        function showList() {
            addView.style.display = 'none';
            productListView.style.display = 'block';
            loadStores();
        }

        /* ADD ROW */
        function addRow() {
            addTable.insertAdjacentHTML('beforeend', `
            <tr>
                <td><input class="grid-input" type="text"></td>
                <td>
                    <label class="file-btn">
                        <span class="file-text">Choose Image</span>
                        <input type="file" accept="image/*" hidden onchange="updateFileLabel(this)">
                    </label>
                </td>
                <td>
                    <button class="btn-icon delete" title="Remove this row" aria-label="Remove this row" onclick="this.closest('tr').remove()">✖</button>
                </td>
            </tr>
        `);
        }


        /* SUBMIT */
        function submitStores() {
            let fd = new FormData();

            document.querySelectorAll('#addTable tr').forEach((tr, i) => {
                const nameInput = tr.querySelector('.grid-input');
                const fileInput = tr.querySelector('input[type="file"]');

                if (!nameInput || !nameInput.value.trim()) return;

                fd.append(`stores[${i}][store_name]`, nameInput.value.trim());

                if (fileInput && fileInput.files.length > 0) {
                    fd.append(`stores[${i}][store_image]`, fileInput.files[0]);
                }
            });

            loader(true);

            fetch("{{ url('admin/education/create-city-mall-store') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: fd
            })
                .then(res => res.json())
                .then(() => {
                    loader(false);
                    showList();
                })
                .catch(() => loader(false));
        }


        /* DATA */
        const esc = (text) => String(text ?? '').replace(/[&<>"']/g, (c) => '&#' + c.charCodeAt(0) + ';');
        let allStores = [], filteredStores = [], currentPage = 1, perPage = 10;

        /* LOAD LIST */
        function loadStores() {
            fetch("{{ url('admin/education/store-list') }}")
                .then(r => r.json())
                .then(d => {
                    const page = currentPage;
                    allStores = d;
                    applySearch();
                    // after a change, the page of the list where it was made
                    currentPage = Math.min(page, Math.ceil(filteredStores.length / perPage) || 1);
                    renderStores();
                });
        }

        /* RENDER */
        function renderStores() {
            storeList.innerHTML = '';
            const start = (currentPage - 1) * perPage;
            const pageItems = filteredStores.slice(start, start + perPage);

            pageItems.forEach(s => {
                storeList.insertAdjacentHTML('beforeend', `
                <tr data-id="${s.id}">
                    <td><input class="grid-input" value="${esc(s.store_name)}" title="${esc(s.store_name)}" aria-label="Name" disabled></td>
                    <td>${s.store_image ? `<img class='mr-2' src="{{ url('public/uploads/stores') }}/${s.store_image}" width="40">` : ''}
                    <label class="file-btn">
                        <span class="file-text">Choose Image</span>
                        <input type="file" accept="image/*" hidden onchange="updateFileLabel(this)">
                    </label></td>
                    <td>
                        <div class="zv-row-do">
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="editRow(this)">Change</button>
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteRow(this)">Delete</button>
                        </div>
                    </td>
                </tr>
            `);
            });

            pageInfo.innerText = `Page ${currentPage} of ${Math.ceil(filteredStores.length / perPage) || 1}`;
        }

        /* PAGINATION */
        function nextPage() { if (currentPage * perPage < filteredStores.length) { currentPage++; renderStores(); } }
        function prevPage() { if (currentPage > 1) { currentPage--; renderStores(); } }

        /* SEARCH */
        function applySearch() {
            const q = searchInput.value.toLowerCase();
            filteredStores = allStores.filter(s => s.store_name.toLowerCase().includes(q));
            currentPage = 1;
            renderStores();
        }

        /* EDIT */
        function editRow(btn) {
            let tr = btn.closest('tr');
            let input = tr.querySelector('input');
            input.disabled = false;
            tr.classList.add('is-open');
            const cancel = btn.nextElementSibling;
            btn.textContent = 'Save';
            btn.className = 'btn btn-sm btn-primary';
            btn.onclick = () => saveRow(tr);
            cancel.textContent = 'Cancel';
            cancel.className = 'btn btn-sm btn-outline-secondary';
            cancel.onclick = renderStores;
            input.focus();
        }
        function saveRow(tr) {
            let fd = new FormData();

            const nameInput = tr.querySelector('.grid-input');
            const fileInput = tr.querySelector('input[type="file"]');

            fd.append('store_name', nameInput.value);

            if (fileInput && fileInput.files.length > 0) {
                fd.append('store_image', fileInput.files[0]);
            }

            loader(true);

            fetch(`/admin/education/store-update/${tr.dataset.id}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    Accept: 'application/json'
                },
                body: fd
            })
                .then(zvSaved)
                .then(loadStores)
                .catch((error) => Swal.fire({ icon: 'error', title: 'Not saved', text: error.message }))
                .finally(() => loader(false));
        }


    /* DELETE */
    /*function deleteRow(btn){
        if(!confirm('Delete store?'))return;
        let tr=btn.closest('tr');
        loader(true);
        fetch(`/admin/education/store-delete/${tr.dataset.id}`,{
            method:'DELETE',
            headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'}
        }).then(() => { loader(false); tr.remove(); });
    }*/
        function deleteRow(btn) {

            let tr = btn.closest('tr');
            let randomNumber = Math.floor(1000 + Math.random() * 9000);

            Swal.fire({
                title: 'Delete Store?',
                html: `
                <p>This action cannot be undone.</p>
                <p>Please enter the following number to confirm:</p>

                <h2 style="color:#dc3545;font-weight:bold;">
                    ${randomNumber}
                </h2>

                <input type="text"
                       id="confirmCode"
                       class="swal2-input"
                       placeholder="Enter the number">
            `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, Delete',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#dc3545',

                preConfirm: () => {

                    let enteredCode =
                        document.getElementById('confirmCode').value;

                    if (enteredCode != randomNumber) {
                        Swal.showValidationMessage(
                            'Confirmation number does not match'
                        );
                        return false;
                    }

                    return true;
                }

            }).then((result) => {

                if (result.isConfirmed) {

                    loader(true);

                    fetch(`/admin/education/store-delete/${tr.dataset.id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    })
                        .then(() => {
                            loader(false);
                            tr.remove();

                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: 'Store deleted successfully.',
                                timer: 1500,
                                showConfirmButton: false
                            });
                        });
                }
            });
        }
        function updateFileLabel(input) {
            const label = input.closest('.file-btn');
            const span = label.querySelector('.file-text');

            if (input.files && input.files[0]) {
                let name = input.files[0].name;
                if (name.length > 14) name = name.substring(0, 12) + '..';
                span.textContent = name;
                label.style.background = "#d1fae5";
                label.style.borderColor = "#10b981";
            }
        }

        function loader(s) { ajaxLoader.classList.toggle('show', s); }

        /* INIT */
        addRow(); addRow();
        showList();
    </script>
@endpush