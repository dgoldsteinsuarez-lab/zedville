@extends('layouts.admin')

@section('title', 'School Domain')

@section('content')
<div class="row">
    <div class="themeCard card card-custom card-stretch gutter-b mab-15">
        <div class="card-body pall-30">
            @if(session('success'))
                <div id="success-message" class="alert alert-success" style="margin-bottom: 20px;">
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif

            <div class="tableHeadAdvance themeForm">
                <div class="dataTableAdvan">
                    <div class="tableHeadAdvance mab-15">
                        <div class="row gap-2 justify-content-between">
                            <div class="form-group gap-2 d-flex justify-content-between">
                                <form method="GET" action="{{ url('admin/school-domain') }}" class="mb-0">
                                    <div class="leftpanel d-flex gap-2">

                                        <div class="input-group w-300px custom-input">
                                            <span class="input-group-text bg-transparent border-0 theme-text-mute pe-1">
                                                <i class="fas fa-search"></i>
                                            </span>
                                            <input type="text" class="form-control fs-14" name="search"
                                                value="{{ request('search') }}" placeholder="Name, code or e-mail ending" />
                                        </div>
                                        <button type="submit" class="themeBtn text-white">Search</button>

                                    </div>
                                </form>
                                <div class="rightpanel d-flex gap-2">
                                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addmodel">+ Add a school</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="themeTable">
                <div class="table-responsive">
                    @if($SchoolDomain->isEmpty())
                        <p>No schools yet.</p>
                    @else
                    <table class="table w-100">
                        <thead>
                            <tr>
                                <th>School</th>
                                <th>Country and time zone</th>
                                <th>School year</th>
                                <th>E-mails end in</th>
                                @if (auth()->user()->isOwner())<th>Looks after it</th>@endif
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($SchoolDomain as $domain)
                            <tr>
                                <td valign="middle"><strong>{{ $domain->school_name }}</strong><span class="zv-under">{{ $domain->school_code }}{{ $domain->school_phone ? ' · ' . $domain->school_phone : '' }}</span></td>
                                <td valign="middle">{{ $domain->country_region }}<span class="zv-under">{{ $domain->timezone }}</span></td>
                                @php $year = $years->get($domain->id); $name = fn ($month) => date('F', mktime(0, 0, 0, (int) $month, 1)); @endphp
                                <td valign="middle">@if ($year?->start_month && $year?->end_month){{ $name($year->start_month) }} – {{ $name($year->end_month) }}@else<span class="badge bg-warning text-dark">{{ $year?->start_month ? 'From ' . $name($year->start_month) . ', last month missing' : 'Missing' }}</span>@endif
                                    <div><a class="small" href="{{ route('admin.school-month-settings', ['school' => $domain->id]) }}">Months and holidays</a></div></td>
                                <td valign="middle">{{ $domain->school_domain}}</td>
                                @if (auth()->user()->isOwner())<td valign="middle">{{ $domain->superAdmin?->name ?? 'You' }}<div><a class="small" href="{{ route('admin.super-admins.index') }}#{{ $domain->super_admin_id ? 'admin-' . $domain->super_admin_id : 'schools' }}">{{ $domain->super_admin_id ? 'Their account' : 'Give it to a Super Admin' }}</a></div></td>@endif
                                <td valign="middle">
                                    <div class="actionBtns d-flex align-items-center justify-content-end">
                                        <a href="#" class="btn btn-sm btn-outline-primary me-2 edit-role-btn" data-bs-toggle="modal" data-bs-target="#editmodel" data-id="{{ $domain->id }}" data-school_name="{{ $domain->school_name }}" data-school_code="{{ $domain->school_code }}" data-school_phone="{{ $domain->school_phone }}" data-country_region="{{ $domain->country_region }}" data-timezone="{{ $domain->timezone }}" data-start_month="{{ $year?->start_month }}" data-end_month="{{ $year?->end_month }}" data-mood="{{ $domain->mood }}" data-investments="{{ (int) $domain->investments }}" data-school_domain="{{ $domain->school_domain }}">Edit</a>    
                                        
                                        <a href="#" class="btn btn-sm btn-outline-danger deleteBtn" data-bs-toggle="modal" data-bs-target="#confirmModal" data-url="{{ url('admin/school-domain/delete', $domain->id) }}" data-name="{{ $domain->school_name }}" @php $people = \App\Services\PersonalData::peopleOf($domain); @endphp data-people="{{ $people['students'] }} students and {{ $people['staff'] }} staff accounts">Delete</a>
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
<!-- Add School DOmain -->
<section class="themeModal">
    <form action="{{ url('admin/school-domain/add') }}" method="post">
         @csrf
        <div class="modal fade" id="addmodel" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered mw-460px">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title fs-16 fw-700 theme-text-dark" id="exampleModalLabel">Add a school</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body pall-30">
                        <div class="themeForm">
                            <div class="form-group mab-20">
                                <label class="form-label">Name of the school</label>
                                <input class="form-control" type="text" name="school_name"  placeholder="As the students see it">
                            </div>
                        </div>
                        <div class="themeForm">
                            <div class="form-group mab-20">
                                <label class="form-label">Code</label>
                                <input class="form-control" type="text" name="school_code" id="school_code" >
                                <small class="text-muted">Only for you, to tell two schools apart. You can leave it as it is.</small>
                            </div>
                        </div>
                        <div class="themeForm">
                            <div class="form-group mab-20">
                                <label class="form-label">Phone</label>
                                <input class="form-control" type="text" name="school_phone"  placeholder="Of the school">
                            </div>
                        </div>
                        <div class="themeForm">
                            <div class="form-group mab-20">
                                <label class="form-label">Country or region</label>
                                <input class="form-control" type="text" name="country_region" placeholder="For example, Germany">
                            </div>
                        </div>
                        <div class="themeForm">
                            <div class="form-group mab-20">
                                <label class="form-label">Time zone</label>
                                <select class="form-select" name="timezone" required>
                                    @foreach (\App\Support\SchoolTime::options() as $region => $zones)
                                        <optgroup label="{{ $region }}">
                                            @foreach ($zones as $zone)
                                                <option value="{{ $zone }}" @selected($zone === \App\Support\SchoolTime::DEFAULT)>{{ $zone }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                                <small class="text-muted">Used for the students' greeting and other school-day times.</small>
                            </div>
                        </div>
                        <div class="themeForm">
                            <div class="form-group mab-20">
                                <div class="d-flex gap-3">
                                <div class="flex-fill">
                                    <label for="add_start_month" class="form-label">School year from</label>
                                    <select class="form-select" name="start_month" id="add_start_month" required>@include('admin.partials.month-options', ['empty' => 'Choose…', 'chosen' => null])</select>
                                </div>
                                <div class="flex-fill">
                                    <label for="add_end_month" class="form-label">to</label>
                                    <select class="form-select" name="end_month" id="add_end_month" required>@include('admin.partials.month-options', ['empty' => 'Choose…', 'chosen' => null])</select>
                                </div>
                                </div>
                                <small class="text-muted">Its first and its last month, the final exam's. The months between two school years are holidays by themselves.</small>
                            </div>
                        </div>
                        <div class="themeForm">
                            <div class="form-group mab-20">
                                <label for="add_mood" class="form-label">How the students feel</label>
                                <select class="form-select" name="mood" id="add_mood">@foreach (\App\Models\SchoolDomain::MOOD as $value => $label)<option value="{{ $value }}" @selected($value === 'class')>{{ $label }}</option>@endforeach</select>
                                <small class="text-muted">{{ \App\Models\SchoolDomain::MOOD_HELP }}</small>
                            </div>
                        <div class="themeForm">
                            <div class="form-group mab-20">
                                <label for="add_investments" class="form-label">Investments</label>
                                <select class="form-select" name="investments" id="add_investments"><option value="1" selected>On, from the Intermediate</option><option value="0">Off</option></select>
                                <small class="text-muted">{{ \App\Models\SchoolDomain::INVESTMENTS_HELP }}</small>
                            </div>
                        </div>
                        </div>
                        <div class="themeForm">
                            <div class="form-group mab-20">
                                <label class="form-label">The students’ e-mails end in</label>
                                <input class="form-control" type="text" name="school_domain" placeholder="school.org">
                                <small class="text-muted">What comes after the @: from it Zedville knows the school of a new student. If they have no address, write one that ends in .zedville.com (for example, myschool.zedville.com) and make their addresses up with it.</small>
                            </div>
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
        <div class="modal fade" id="editmodel" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered mw-460px">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title fs-16 fw-700 theme-text-dark" id="exampleModalLabel">Change this school</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body pall-30">
                        <div class="themeForm">
                            <div class="form-group mab-20">
                                <label class="form-label">Name of the school</label>
                                <input class="form-control" type="text" name="school_name" id="school_name"  placeholder="As the students see it">
                            </div>
                        </div>
                        <div class="themeForm">
                            <div class="form-group mab-20">
                                <label class="form-label">Code</label>
                                <input class="form-control" type="text" name="school_code" id="school_code1" >
                                <small class="text-muted">Only for you, to tell two schools apart. You can leave it as it is.</small>
                            </div>
                        </div>
                        <div class="themeForm">
                            <div class="form-group mab-20">
                                <label class="form-label">Phone</label>
                                <input class="form-control" type="text" name="school_phone" id="school_phone"  placeholder="Of the school">
                            </div>
                        </div>
                        <div class="themeForm">
                            <div class="form-group mab-20">
                                <label class="form-label">Country or region</label>
                                <input class="form-control" type="text" name="country_region" id="country_region" placeholder="For example, Germany">
                            </div>
                        </div>
                        <div class="themeForm">
                            <div class="form-group mab-20">
                                <label class="form-label">Time zone</label>
                                <select class="form-select" name="timezone" id="timezone" required>
                                    @foreach (\App\Support\SchoolTime::options() as $region => $zones)
                                        <optgroup label="{{ $region }}">
                                            @foreach ($zones as $zone)
                                                <option value="{{ $zone }}" @selected($zone === \App\Support\SchoolTime::DEFAULT)>{{ $zone }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                                <small class="text-muted">Used for the students' greeting and other school-day times.</small>
                            </div>
                        </div>
                        <div class="themeForm">
                            <div class="form-group mab-20">
                                <div class="d-flex gap-3">
                                <div class="flex-fill">
                                    <label for="edit_start_month" class="form-label">School year from</label>
                                    <select class="form-select" name="start_month" id="edit_start_month">@include('admin.partials.month-options', ['empty' => 'Choose…', 'chosen' => null])</select>
                                </div>
                                <div class="flex-fill">
                                    <label for="edit_end_month" class="form-label">to</label>
                                    <select class="form-select" name="end_month" id="edit_end_month">@include('admin.partials.month-options', ['empty' => 'Choose…', 'chosen' => null])</select>
                                </div>
                                </div>
                                <small class="text-muted">Its first and its last month, the final exam's. The months between two school years are holidays by themselves.</small>
                            </div>
                        </div>
                        <div class="themeForm">
                            <div class="form-group mab-20">
                                <label for="edit_mood" class="form-label">How the students feel</label>
                                <select class="form-select" name="mood" id="edit_mood">@foreach (\App\Models\SchoolDomain::MOOD as $value => $label)<option value="{{ $value }}" @selected($value === 'class')>{{ $label }}</option>@endforeach</select>
                                <small class="text-muted">{{ \App\Models\SchoolDomain::MOOD_HELP }}</small>
                            </div>
                        <div class="themeForm">
                            <div class="form-group mab-20">
                                <label for="edit_investments" class="form-label">Investments</label>
                                <select class="form-select" name="investments" id="edit_investments"><option value="1" selected>On, from the Intermediate</option><option value="0">Off</option></select>
                                <small class="text-muted">{{ \App\Models\SchoolDomain::INVESTMENTS_HELP }}</small>
                            </div>
                        </div>
                        </div>
                        <div class="themeForm">
                            <div class="form-group mab-20">
                                <label class="form-label">The students’ e-mails end in</label>
                                <input class="form-control" type="text" name="school_domain" id="school_domain" placeholder="school.org">
                                <small class="text-muted">What comes after the @: from it Zedville knows the school of a new student. If they have no address, write one that ends in .zedville.com (for example, myschool.zedville.com) and make their addresses up with it.</small>
                            </div>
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
                        <p><b id="deleteName"></b> goes with its <span id="deletePeople"></span>, its classes and its calendar. Nobody can bring them back.</p>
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
    function generateSchoolCode() {
    const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    let code = 'SC_';
    for (let i = 0; i < 6; i++) {
        code += characters.charAt(Math.floor(Math.random() * characters.length));
    }
    return code;
}

document.addEventListener('DOMContentLoaded', function () {
    const schoolCodeInput = document.getElementById('school_code');

    // Auto-generate on load ONLY if input is empty
    if (schoolCodeInput.value.trim() === '') {
        schoolCodeInput.value = generateSchoolCode();
    }

    // Generate button functionality
    /*document.getElementById('generate_code_btn').addEventListener('click', function () {
        schoolCodeInput.value = generateSchoolCode();
    });*/
});
$(document).ready(function() {
    // Populate modal when edit button is clicked
    $('.edit-role-btn').on('click', function() {
        
        var schoolId = $(this).data('id');
        var school_name = $(this).data('school_name');
        var school_code = $(this).data('school_code');
        var school_phone = $(this).data('school_phone');
        var country_region = $(this).data('country_region');
        var school_domain = $(this).data('school_domain');
        $('#school_name').val(school_name);
        $('#school_code1').val(school_code);
        $('#school_phone').val(school_phone);
        $('#country_region').val(country_region);
        $('#timezone').val($(this).data('timezone') || 'Europe/Berlin');
        $('#school_domain').val(school_domain);
        $('#edit_start_month').val($(this).data('start_month') || '');
        $('#edit_end_month').val($(this).data('end_month') || '');
        $('#edit_mood').val($(this).data('mood') || 'class');
        $('#edit_investments').val(String($(this).data('investments')) === '0' ? '0' : '1');
        // sent as any other form: with every field, and the page says what is wrong
        $('#editRoleForm').attr('action', "{{ url('admin/school-domain/edit') }}/" + schoolId);
    });

    //Delete security
    $('.deleteBtn').on('click', function() {
    let randomNumber = Math.floor(1000 + Math.random() * 9000);

    $('#randomNumber').text(randomNumber);
    $('#delete_code').val(randomNumber);
    $('#deleteName').text(this.dataset.name);
    $('#deletePeople').text(this.dataset.people);
});
   
});
</script>
@endpush