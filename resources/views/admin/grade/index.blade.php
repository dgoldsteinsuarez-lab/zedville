@extends('layouts.admin')

@section('title', 'Classes')

@section('content')
    <p>A class takes its level and its language from its <a href="{{ url('admin/grades') }}">grade</a>, and gets its tutor in <a href="{{ url('admin/staff') }}">{{ \App\Support\AdminMap::name('staff') }}</a>.</p>
    <div class="row">
        <div class="themeCard card card-custom card-stretch gutter-b mab-15">
            <div class="card-body pall-30">
                @if(session('error'))
                    <div class="alert alert-danger" style="margin-bottom: 20px;">{{ session('error') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger" style="margin-bottom: 20px;">{{ $errors->first() }}</div>
                @endif
                @if(session('success'))
                    <div id="success-message" class="alert alert-success" style="margin-bottom: 20px;">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="tableHeadAdvance themeForm">
                    <div class="dataTableAdvan">
                        <div class="tableHeadAdvance mab-15">
                            <div class="row gap-2 justify-content-between">
                                <div class="form-group gap-2 d-flex justify-content-between">
                                    <form method="GET" action="{{ url('admin/grade') }}" class="mb-0">
                                        <div class="leftpanel d-flex gap-2">

                                            <div class="input-group w-300px custom-input">
                                                <span class="input-group-text bg-transparent border-0 theme-text-mute pe-1">
                                                    <i class="fas fa-search"></i>
                                                </span>
                                                <input type="text" class="form-control fs-14" name="search"
                                                    value="{{ request('search') }}" placeholder="Name of the class" />
                                            </div>
                                            <button type="submit" class="themeBtn text-white">Search</button>

                                        </div>
                                    </form>
                                    <div class="rightpanel d-flex gap-2">
                                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addmodel">+ Add a class</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="themeTable">
                    <div class="table-responsive">
                        @if($grade->isEmpty())
                            <p>No Grade / Class available.</p>
                        @else
                        <table class="table w-100">
                            <thead>
                                <tr>
                                    <th>Grade</th>
                                    <th>Class</th>
                                    <th>Tutors</th>
                                    <th>Students</th>
                                    <th>Code and link to register</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($grade as $gradelist)
                                <tr>
                                    <td valign="middle">{{ $gradelist->grade->name ?? '— not assigned —' }}</td>
                                    <td valign="middle">{{ $gradelist->name }}@if ($gradelist->first_month)<div class="small text-muted">Month 1: {{ \Carbon\Carbon::parse($gradelist->first_month . '-01')->format('F Y') }}</div>@endif</td>
                                    <td valign="middle">{{ $gradelist->tutors->pluck('display_name')->filter()->implode(', ') ?: '—' }}</td>
                                    <td valign="middle">{{ $gradelist->students_count }}</td>
                                    <td valign="middle" class="text-nowrap">@include('admin.partials.class-code', ['class' => $gradelist])@include('admin.partials.join-link', ['class' => $gradelist])</td>
                                    <td valign="middle">
                                        <div class="actionBtns d-flex align-items-center justify-content-end">
                                            <a href="#" class="btn btn-sm btn-outline-primary me-2 edit-role-btn" data-bs-toggle="modal" data-bs-target="#gradeEditModal" data-id="{{ $gradelist->id }}" data-name="{{ $gradelist->name }}" data-classCode="{{ $gradelist->classCode }}" data-grade-id="{{ $gradelist->grade_id }}" data-first-month="{{ $gradelist->first_month }}">Edit</a>    
                                            
                                            <a href="#" class="btn btn-sm btn-outline-danger deleteBtn" data-bs-toggle="modal" data-bs-target="#confirmModal" data-url="{{ url('admin/grade/delete', $gradelist->id) }}">Delete</a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Add Grade / Class -->
<section class="themeModal">
    <form action="{{ url('admin/grade/add') }}" method="post">
         @csrf
        <div class="modal fade" id="addmodel" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered mw-460px">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title fs-16 fw-700 theme-text-dark" id="exampleModalLabel">Add a class</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body pall-30">
                        <div class="themeForm">
                            <div class="form-group mab-20">
                                <label class="form-label">Name of the class</label>
                                <input class="form-control" type="text" name="name" placeholder="For example, 9A">
                            </div>
                            <div class="form-group mab-20">
                                <label class="form-label">Its grade</label>
                                <select class="form-control" name="grade_id" id="add_grade_id">
                                    <option value="">— none —</option>
                                    @foreach ($grades as $g)
                                        <option value="{{ $g->id }}">{{ $g->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @include('admin.partials.first-month', ['id' => 'add_first_month'])
                        </div>
                    </div>
                    <div class="modal-footer text-center justify-content-center">
                        <button type="button" class="secondaryBtn theme-text-mute" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="themeBtn text-white">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</section>
<!-- Edit Grade / Class -->
 <section class="themeModal">
    <form id="editRoleForm" method="post">
         @csrf
          @method('PUT')
        <div class="modal fade" id="gradeEditModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered mw-460px">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title fs-16 fw-700 theme-text-dark" id="exampleModalLabel">Change this class</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body pall-30">
                        <div class="themeForm">
                            <input type="hidden" id="class_row_id" />
                            <div class="form-group mab-20">
                                <label class="form-label">Name of the class</label>
                                <input class="form-control" type="text" name="name" id="grade_name" placeholder="For example, 9A">
                            </div>
                            <div class="form-group mab-20">
                                <label class="form-label">Its grade</label>
                                <select class="form-control" name="grade_id" id="grade_id_edit">
                                    <option value="">— none —</option>
                                    @foreach ($grades as $g)
                                        <option value="{{ $g->id }}">{{ $g->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group mab-20">
                                <label class="form-label">Class code</label>
                                <input class="form-control" type="text" name="classCode" id="classCode">
                                <small class="text-muted">The students write it when they make their account. If you change it, the messages already sent stop working.</small>
                            </div>
                            @include('admin.partials.first-month', ['id' => 'first_month_edit'])
                        </div>
                    </div>
                    <div class="modal-footer text-center justify-content-center">
                        <button type="button" class="secondaryBtn theme-text-mute" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="themeBtn text-white">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</section>
 <!-- Delete Grade / Class -->
  <section class="themeModal">
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-350px">
            <form id="modalDeleteForm" method="POST">
                @csrf
                @method('DELETE')
                <input type="hidden" id="delete_code" name="delete_code">
                <div class="modal-content">
                    <div class="modal-body text-center pall-60">
                        <h4 class="fs-18 fw-700 mab-20">Are you sure?</h4>
                        <p>You won't be able to revert this!</p>
                        <div class="alert alert-warning">
                            Please enter this number to confirm deletion:
                            <h3 id="randomNumber" class="mt-2"></h3>
                        </div>

                        <div class="mb-3">
                            <input type="text"
                                name="confirm_code"
                                class="form-control"
                                placeholder="Enter the number shown above"
                                required>
                        </div>
                        <div class="text-center mat-40">
                            
                            <button type="submit" class="themeBtn text-white">Yes Delete it!</button>
                            <button type="button" class="secondaryBtn theme-text-mute" data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
@push('scripts')
<script>
$(document).ready(function() {
    // Deep-link from a Grade's General Information page: pre-select the Grade and open the Add Class modal.
    var addToGrade = new URLSearchParams(window.location.search).get('add_to_grade');
    if (addToGrade) {
        $('#add_grade_id').val(addToGrade);
        $('#addmodel').modal('show');
    }

    // Populate modal when edit button is clicked
    $('.edit-role-btn').on('click', function() {
        
        var classRowId = $(this).data('id');
        var gradeName = $(this).data('name');
        var classCode = $(this).data('classcode');
        $('#class_row_id').val(classRowId);
        $('#grade_name').val(gradeName);
        $('#classCode').val(classCode);
        $('#grade_id_edit').val($(this).data('grade-id') || '');
        var began = $(this).data('first-month') || '';
        if (began && !$('#first_month_edit option[value="' + began + '"]').length) $('#first_month_edit').append(new Option(began, began));
        $('#first_month_edit').val(began);
    });

    // AJAX form submit
    $('#editRoleForm').on('submit', function(e) {
        e.preventDefault();

        var classRowId = $('#class_row_id').val();
        var formData = {
            _token: $('input[name="_token"]').val(),
            _method: 'PUT',
            name: $('#grade_name').val(),
            classCode: $('#classCode').val(),
            grade_id: $('#grade_id_edit').val(),
            first_month: $('#first_month_edit').val()
        };
        var baseUrl = "{{ url('admin/grade/edit') }}/";
        $.ajax({
            //url: '/admin/role/edit/' + roleId,
            url: baseUrl + classRowId,
            type: 'POST',
            data: formData,
            success: function(response) {
                $('#gradeEditModal').modal('hide');
                //alert('Role updated successfully!');
                location.reload(); // Or update the row dynamically
            },
            error: function(xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.errors) ? Object.values(xhr.responseJSON.errors)[0][0] : 'Failed to update class.';
                alert(msg);
                console.log(xhr.responseText);
            }
        });
    });
    //Delete security
    $('.deleteBtn').on('click', function() {
    let randomNumber = Math.floor(1000 + Math.random() * 9000);

    $('#randomNumber').text(randomNumber);
    $('#delete_code').val(randomNumber);
});
});
</script>

@endpush