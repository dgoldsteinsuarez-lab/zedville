@extends('layouts.admin')

@section('title', 'Spending Activity')

@section('content')
    @include('admin.spending._over-91')
    <div class="row">
        <div class="themeCard card card-custom card-stretch gutter-b mab-15">
            <div class="card-body pall-30">
                <form action="{{ url('admin/education/spending-activity-position') }}" method="post">
                    @csrf
                    <input type="hidden" name="id" id="edit_id">
                    <h2 class="zv-sub">Give the list to a class</h2>
                    <div class="row zv-give">

                        <div class="col-12 col-md-6 col-xl-3">
                            <div class="form-group mab-25">
                                <label class="form-label">Activity</label>
                                <select class="form-select" name="activity_id" id="activity_id">
                                    <option value="">Choose the list</option>
                                    {{-- High and Low Spending (Daniel, 2026-10-31): a class gets one of each --}}
                                    @foreach(['high' => 'High Spending', 'low' => 'Low Spending'] as $kind => $kindName)
                                        <optgroup label="{{ $kindName }}">
                                            @foreach($activities->where('type', $kind) as $act)
                                                <option value="{{ $act->id }}" data-gives="list-{{ $act->id }}">{{ $act->number }}. {{ $act->title }} (Ƶ {{ number_format((float) $act->budget, 0) }})</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 col-xl-3">
                            <div class="form-group mab-25">
                                <label class="form-label">Class</label>
                                <select class="form-select" name="cid" id="cid">
                                    <option value="">Choose the class</option>
                                    @include('admin.partials.assignment-scope-options')
                                    @foreach($classes as $class)
                                        <option value="{{ $class->id }}">{{ $class->label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 col-xl-3">
                            <div class="form-group mab-25">
                                <label class="form-label">Required or optional?</label>
                                <select class="form-select" name="position" id="position">
                                    <option value="">Choose</option>
                                    <option value="required">Required</option>
                                    <option value="optional">Optional</option>
                                </select>
                            </div>
                        </div>

                        {{-- Date range - shown on the Calendar for admin, tutor and student alike --}}
                        <div class="col-12 col-md-6 col-xl-3">
                            <div class="form-group mab-25">
                                <label class="form-label">First day</label>
                                <input type="date" class="form-control" name="start_date" id="start_date" value="{{ \App\Support\GiveDates::first() }}">
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-xl-3">
                            <div class="form-group mab-25">
                                <label class="form-label">Last day</label>
                                <input type="date" class="form-control" name="end_date" id="end_date" value="{{ \App\Support\GiveDates::last() }}">
                            </div>
                        </div>

                        <div class="col-12 col-xl-auto zv-give-do">
                            <input type="submit" class="themeBtn text-white" value="Give">
                        </div>

                    </div>
                    @include('admin.partials.class-months-box')
                </form>
                <div class="themeCard card card-custom mt-4">
                    <div class="card-body">

                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    @unless (session('selected_school'))<th>School</th>@endunless
                                    <th>Class</th>
                                    <th>Activity</th>
                                    <th>Required or optional</th>
                                    <th>First day</th>
                                    <th>Last day</th>
                                    <th width="150"></th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($list as $item)

                                    <tr @class(['zv-over' => \App\Support\GiveDates::state($item) === 'over'])>

                                        @unless (session('selected_school'))<td>{{ $item->school_name ?? '—' }}</td>@endunless

                                        <td>{{ \App\Support\ClassLabel::make($item->class_grade_name, $item->class_name) }}</td>

                                        <td>
                                            {{ $item->activity_title ?: 'Spending activity' }}
                                            <span class="zv-under">{{ $item->activity_key === 'hba_position' ? 'High' : 'Low' }} Spending</span>
                                        </td>

                                        <td>
                                            {{ $item->required ? 'Required' : 'Optional' }}
                                        </td>

                                        @include('admin.partials.given-days', ['row' => $item])

                                        <td>

                                            <a href="javascript:void(0)" class="btn btn-sm btn-primary editBtn"
                                                data-id="{{ $item->id }}"
                                                data-activity-id="{{ $item->activity_id }}"
                                                data-cid="{{ $item->cid }}"
                                                data-position="{{ $item->required ? 'required' : 'optional' }}"
                                                data-start-date="{{ $item->start_date }}"
                                                data-end-date="{{ $item->end_date }}">
                                                Edit
                                            </a>

                                            <a href="javascript:void(0)" class="btn btn-sm btn-danger deleteBtn"
                                                data-id="{{ $item->id }}">
                                                Delete
                                            </a>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="{{ session('selected_school') ? 6 : 7 }}" class="text-center">No class has it yet.</td>
                                    </tr>

                                @endforelse

                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('libs/sweetalert2/sweetalert2-11.26.34.all.min.js') }}"></script>
    <script>
        document.querySelectorAll('.editBtn').forEach(function (btn) {

            btn.addEventListener('click', function () {

                document.getElementById('edit_id').value = this.dataset.id;
                document.getElementById('activity_id').value = this.dataset.activityId;
                document.getElementById('cid').value = this.dataset.cid;
                document.getElementById('position').value = this.dataset.position;
                document.getElementById('start_date').value = this.dataset.startDate || '';
                document.getElementById('end_date').value = this.dataset.endDate || '';

                document.querySelector('.themeBtn').value = 'Save the change';

                window.scrollTo({
                    top: document.querySelector('form').offsetTop - 80,
                    behavior: 'smooth'
                });

            });

        });
        //Delete code
        document.querySelectorAll('.deleteBtn').forEach(function (btn) {

            btn.addEventListener('click', async function () {

                let id = this.dataset.id;

                let randomCode = Math.floor(100000 + Math.random() * 900000);

                const { value: code } = await Swal.fire({
                    title: 'Delete Spending Activity Position?',
                    html: `
                            <p>Type this code to confirm deletion</p>
                            <h2 style="color:red">${randomCode}</h2>
                        `,
                    input: 'text',
                    inputPlaceholder: 'Enter code',
                    showCancelButton: true,
                    confirmButtonText: 'Delete',
                    cancelButtonText: 'Cancel'
                });

                if (code == randomCode) {

                    window.location.href = "{{ url('admin/education/spending-activity-position/delete') }}/" + id;

                } else if (code !== undefined) {

                    Swal.fire(
                        'Wrong Code!',
                        'Confirmation code does not match.',
                        'error'
                    );

                }

            });

        });
    </script>
@endsection
