@extends('layouts.admin')

@section('title', 'FinHero Library Activity Manager')

@section('content')
    {{-- a task's name and the salary in its exercise are the same in every school: only the Owner writes others (Daniel, 2026-12-30) --}}
    @php $canEdit = auth()->user()->isOwner(); @endphp

    @if ($type == 'task')
        @include('admin.finhero._task-tabs')
    @endif

    <div class="themeCard card card-custom card-stretch gutter-b mab-15">
        <div class="card-body pall-30">

            <div class="tableHeadAdvance mab-15">
                <div class="row justify-content-between">
                    <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
                        <h2 class="zv-sub mb-0">{{ $type == 'task' ? 'Tasks that the classes have' : 'Lessons that the classes have' }}</h2>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#activityModal">
                            {{ $type == 'task' ? '+ Give a task' : '+ Give a lesson' }}
                        </button>
                    </div>
                </div>
            </div>

            <div class="themeTable">
                <div class="table-responsive">
                    <table class="table w-100">
                        <thead>
                            <tr>
                                <th>{{ $type == 'task' ? 'Task' : 'Lesson' }}</th>
                                <th>Grade or class</th>
                                @if($type == 'task')
                                    <th>Salary in it</th>
                                @endif
                                <th>Required or optional</th>
                                <th>First day</th>
                                <th>Last day</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($activities as $a)
                                <tr @class(['zv-over' => \App\Support\GiveDates::state($a) === 'over'])>
                                    <td>{{ $a->activity_name }}@if ($type == 'task')<span class="zv-under">{{ ucfirst(str_replace('_', ' ', $a->activity_key)) }}</span>@endif</td>
                                    <td>{{ $a->class_name ? \App\Support\ClassLabel::make($a->class_grade_name, $a->class_name) : ($a->grade_name ? $a->grade_name . ' (all classes)' : '—') }}</td>
                                    @if($type == 'task')
                                        {{-- only the tasks whose exercise has one: the class's own or, without it, every school's --}}
                                        <td class="text-nowrap">{{ isset($salaries[$a->activity_key]) ? 'Ƶ ' . number_format((float) ($a->salary ?: $salaries[$a->activity_key])) : '—' }}</td>
                                    @endif

                                    <td>{{ ucfirst($a->position) }}</td>
                                    @include('admin.partials.given-days', ['row' => $a])
                                    <td>
                                        <div class="d-flex align-items-center justify-content-end">

                                            @php $libraryModule = $type == 'library' ? $libraryModules->concat($otherLibraryModules ?? collect())->firstWhere('module_key', $a->activity_key) : null; @endphp
                                            @if ($libraryModule && auth()->user()->isOwner())
                                                <!-- QUESTIONS (shared by every class the module is assigned to, in every school - only the Owner's).
                                                     A text button, not tableActionBtn: that one is a 24px icon square and
                                                     broke the word into letters over the rows below (Daniel, 2026-10-27). -->
                                                <a href="{{ url('admin/finhero/library-modules/' . $libraryModule->id . '/questions') }}" class="btn btn-sm btn-outline-primary text-nowrap me-3">
                                                    Questions
                                                </a>
                                            @endif

                                            <!-- EDIT -->
                                            <a href="#" class="btn btn-sm btn-outline-primary me-2 editBtn" data-id="{{ $a->id }}"
                                                data-key="{{ $a->activity_key }}" data-name="{{ $a->activity_name }}"
                                                data-position="{{ $a->position }}"
                                                data-salary="{{ $a->salary !== null ? (float)$a->salary : '' }}" data-active="{{ $a->is_active }}"
                                                data-class="{{ $a->cid }}"
                                                data-grade="{{ $a->grade_id ?? $a->class_grade_id }}"
                                                data-start-date="{{ $a->start_date }}" data-end-date="{{ $a->end_date }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#activityModal">
                                                Edit
                                            </a>

                                            <!-- DELETE -->
                                            <a href="#" class="btn btn-sm btn-outline-danger deleteBtn" data-id="{{ $a->id }}">Delete</a>

                                            <form id="delete-form-{{ $a->id }}" action="/admin/finhero/activities/{{ $a->id }}"
                                                method="POST" style="display:none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-muted">No class has {{ $type == 'task' ? 'a task' : 'a lesson' }} yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- MODAL -->

    <form id="activityForm" method="POST">
        @csrf
        <input type="hidden" id="form_method" name="_method" value="POST">

        <div class="modal fade" id="activityModal">
            <div class="modal-dialog modal-dialog-centered mw-750px">
                <div class="modal-content">

                    <div class="modal-header">
                        <h4 id="modalTitle">{{ $type == 'task' ? 'Give a task' : 'Give a lesson' }}</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <!-- MODULE SELECT -->
                        <div class="form-group mb-3">
                            <label for="module_select">{{ $type == 'task' ? 'Which task?' : 'Which lesson?' }}</label>
                            <select id="module_select" class="form-control" required>
                                <option value="">Choose</option>
                                @if($type == 'library')
                                    @foreach($libraryModules as $module)
                                        <option value="{{ $module->module_key }}" data-name="{{ $module->title }}" data-gives="library-{{ $module->title }}">{{ $module->title }}</option>
                                    @endforeach
                                    {{-- the other levels' Libraries, each under its level: they can be assigned too --}}
                                    @foreach (($otherLibraryModules ?? collect())->groupBy(fn ($m) => \App\Support\AdminLevel::names($m->levels)) as $levelNames => $modules)
                                        <optgroup label="Other levels: {{ $levelNames }}">
                                            @foreach ($modules as $module)
                                                <option value="{{ $module->module_key }}" data-name="{{ $module->title }}" data-gives="library-{{ $module->title }}">{{ $module->title }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                @else
                                    {{-- The level's tasks first, the others' under "Other levels" (App\Support\FinheroTaskCatalog;
                                         the lighter Intermediate, Daniel 2026-11-09): nothing is lost. Tasks 3 and 4 teach 50/30/20,
                                         for Junior and Rookie; Task 5 replaces them and the Match from the Intermediate on. --}}
                                    @php [$ownTasks, $otherTasks, $pisaTasks] = \App\Support\FinheroTaskCatalog::forLevel((int) optional(\App\Support\AdminLevel::current())->sort_order); @endphp
                                    @foreach ($ownTasks as $taskKey => [$taskName, $taskLabel])
                                        <option value="{{ $taskKey }}" data-name="{{ $taskName }}" data-gives="task-{{ $taskName }}">{{ $taskLabel }}</option>
                                    @endforeach
                                    {{-- what the PISA questions ask (Finhero\Pisa, 2026-11-15): this level's first --}}
                                    <optgroup label="PISA tasks">
                                        @foreach ($pisaTasks as $taskKey => [$taskName, $taskLabel])
                                            <option value="{{ $taskKey }}" data-name="{{ $taskName }}" data-gives="task-{{ $taskName }}">{{ $taskLabel }}</option>
                                        @endforeach
                                    </optgroup>
                                    @if ($otherTasks)
                                        <optgroup label="Other levels">
                                            @foreach ($otherTasks as $taskKey => [$taskName, $taskLabel])
                                                <option value="{{ $taskKey }}" data-name="{{ $taskName }}" data-gives="task-{{ $taskName }}">{{ $taskLabel }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endif
                                @endif
                            </select>

                            <!-- hidden key -->
                            <input type="hidden" name="activity_key" id="activity_key">
                            <input type="hidden" name="type" value="{{ $type }}">
                        </div>
                        {{-- Daniel, 2026-10-21: "classes have the same tasks, should be
                             for grade, the selection, by default, in case its not,
                             there could be an option extra for selecting only per
                             class. One grade can have many classes." Grade is the
                             default scope (every class under it); the checkbox below
                             reveals the per-class override. --}}
                        <div class="form-group mb-3">
                            <label for="grade_id">To which grade?</label>
                            <select name="grade_id" id="grade_id" class="form-control">
                                <option value="">Choose the grade</option>
                                @include('admin.partials.assignment-scope-options', ['noun' => 'grades'])
                                @foreach($grades as $grade)
                                    <option value="{{ $grade->id }}">{{ $grade->name }}</option>
                                @endforeach
                            </select>
                            <small class="text-muted">Every class of the grade gets it.</small>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="useSpecificClass">
                            <label class="form-check-label" for="useSpecificClass">
                                Only one of its classes
                            </label>
                        </div>
                        <div class="form-group mb-3" id="classIdGroup" style="display:none;">
                            <label for="classId">Which class?</label>
                            <select name="classId" id="classId" class="form-control">
                                <option value="">Choose the class</option>

                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}" data-grade-id="{{ $class->grade_id }}">
                                        {{ $class->label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row">
                            <div class="form-group mb-3 col-md-4">
                                <label for="position">Required or optional?</label>
                                <select name="position" id="position" class="form-control">
                                    <option value="required">Required</option>
                                    <option value="optional">Optional</option>
                                    <option value="free">Free: on their calendar, not on the Education board</option>
                                </select>
                            </div>
                            {{-- Daniel, 2026-10-21: "i need to be able to add start and due
                                 date in all activities, including the tasks, library and so
                                 on" - shown for both Task and Library, unlike Max Points/Salary
                                 which stay Task-only. --}}
                            <div class="form-group mb-3 col-md-4">
                                <label for="start_date">First day</label>
                                <input type="date" name="start_date" id="start_date" class="form-control" value="{{ \App\Support\GiveDates::first() }}">
                            </div>
                            <div class="form-group mb-3 col-md-4">
                                <label for="end_date">Last day</label>
                                <input type="date" name="end_date" id="end_date" class="form-control" value="{{ \App\Support\GiveDates::last() }}">
                            </div>
                        </div>

                        @include('admin.partials.class-months-box')

                        {{-- filled in by themselves: folded, so that a new admin sees first what has to be chosen (2026-12-30) --}}
                        <details class="zv-how mb-0" id="otherSettings">
                            <summary>Other settings, already filled in</summary>
                            <div class="row">
                                @if ($canEdit)
                                    <div class="form-group mb-3 col-12">
                                        <label for="activity_name">Its name for the students</label>
                                        <input type="text" name="activity_name" id="activity_name" class="form-control">
                                    </div>
                                @endif
                                {{-- Max Points removed from this form (Daniel, 2026-10-21: "i can
                                     still see all the unnecesarry settings here" - redundant now
                                     that points come from badges separately, per his earlier
                                     statement the same day). Every activity now always uses the
                                     global default point value instead - see FinheroAdminController. --}}
                                @if ($type == 'task' && $canEdit)
                                    <div class="form-group mb-3 col-md-6" id="salaryBox" hidden>
                                        <label for="salary">The salary in the exercise (zeds)</label>
                                        <select name="salary" id="salary" class="form-control">
                                            <option value="">The same as in every school</option>
                                            <option value="2000">2,000</option>
                                            <option value="3200">3,200</option>
                                            <option value="4000">4,000</option>
                                            <option value="6000">6,000</option>
                                            <option value="9000">9,000</option>
                                        </select>
                                    </div>
                                @endif
                                <div class="form-group mb-3 col-md-6">
                                    <label for="is_active">Do the students see it?</label>
                                    <select name="is_active" id="is_active" class="form-control">
                                        <option value="1">Yes: active</option>
                                        <option value="0">Not now: inactive</option>
                                    </select>
                                </div>
                            </div>
                        </details>

                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" id="activitySave">Give</button>
                    </div>

                </div>
            </div>
        </div>
    </form>

@endsection

@push('scripts')
    <script src="{{ asset('libs/sweetalert2/sweetalert2-11.26.34.all.min.js') }}"></script>
    <script>

        // AUTO MAP MODULE → activity_key + name
        document.getElementById('module_select').addEventListener('change', function () {

            let key = this.value;
            // a task's own name, without the "(month 3)" the list shows (FinheroTaskCatalog)
            let text = this.options[this.selectedIndex].dataset.name || this.options[this.selectedIndex].text;

            document.getElementById('activity_key').value = key;
            nameIt(text);
            salaryFor(key);
        });

        // The name and the salary are only in the Owner's form
        function nameIt(text) {
            const name = document.getElementById('activity_name');
            if (name) name.value = text;
        }

        // task => the salary in its exercise, the same for every school. The first choice says how much it is; a task without
        // a salary in it doesn't ask.
        const everySchools = @js((object) ($salaries ?? []));
        function salaryFor(key, own = '') {
            const box = document.getElementById('salaryBox');
            if (!box) return;
            const select = document.getElementById('salary');
            const zeds = amount => Number(amount).toLocaleString('en-GB');
            box.hidden = !(key in everySchools);
            select.options[0].textContent = 'The same as in every school' + (box.hidden ? '' : ' (' + zeds(everySchools[key]) + ')');
            if (own !== '' && !Array.from(select.options).some(option => option.value === own)) select.add(new Option(zeds(own), own));
            select.value = own;
        }

        // Grade is the default scope; the checkbox reveals the per-class
        // override, filtered down to classes in the selected grade.
        const classIdGroup = document.getElementById('classIdGroup');
        const useSpecificClass = document.getElementById('useSpecificClass');
        const classIdSelect = document.getElementById('classId');
        const gradeIdSelect = document.getElementById('grade_id');

        function filterClassOptionsByGrade() {
            const gradeId = gradeIdSelect.value;
            classIdSelect.querySelectorAll('option[data-grade-id]').forEach(opt => {
                opt.hidden = gradeId !== '' && opt.dataset.gradeId !== gradeId;
            });
        }

        useSpecificClass.addEventListener('change', function () {
            classIdGroup.style.display = this.checked ? 'block' : 'none';
            if (!this.checked) classIdSelect.value = '';
        });
        gradeIdSelect.addEventListener('change', filterClassOptionsByGrade);
        // chosen by the page itself: its classes, and what they have already (class-months-box)
        const gradeIsChosen = () => gradeIdSelect.dispatchEvent(new Event('change', { bubbles: true }));

        // ADD MODE
        document.querySelector('[data-bs-target="#activityModal"]').addEventListener('click', function () {

            document.getElementById('modalTitle').innerText = @js($type == 'task' ? 'Give a task' : 'Give a lesson');
            document.getElementById('activityForm').action = '/admin/finhero/activities';
            document.getElementById('form_method').value = 'POST';
            document.getElementById('activitySave').textContent = 'Give';

            document.getElementById('activityForm').reset();
            document.getElementById('module_select').disabled = false;
            document.getElementById('activity_key').value = '';
            // Daniel, 2026-10-21: "salary, set one as default if not picked": every school's
            salaryFor('');
            classIdGroup.style.display = 'none';
            gradeIsChosen();
        });

        // from «+ Add activity» in the Calendar (?class=6): the window opens with that class, and its grade, already chosen
        const cameFor = new URLSearchParams(location.search).get('class');
        const itsOption = Array.from(classIdSelect.options).find(opt => opt.value !== '' && opt.value === cameFor);
        if (itsOption) {
            window.addEventListener('load', function () {
                document.querySelector('[data-bs-target="#activityModal"]').click();
                gradeIdSelect.value = itsOption.dataset.gradeId || '';
                useSpecificClass.checked = true;
                classIdGroup.style.display = 'block';
                classIdSelect.value = cameFor;
                gradeIsChosen();
            }, { once: true });
        }

        // EDIT MODE
        document.querySelectorAll('.editBtn').forEach(btn => {

            btn.addEventListener('click', function () {

                document.getElementById('modalTitle').innerText = 'Change it';

                let id = this.dataset.id;

                document.getElementById('activityForm').action = '/admin/finhero/activities/' + id;
                document.getElementById('form_method').value = 'PUT';
                document.getElementById('activitySave').textContent = 'Save the change';

                // which one it is doesn't change here (only its name did): to give another, there is the button
                document.getElementById('activity_key').value = this.dataset.key;
                document.getElementById('module_select').value = this.dataset.key;
                document.getElementById('module_select').disabled = true;

                nameIt(this.dataset.name);
                salaryFor(this.dataset.key, this.dataset.salary);
                document.getElementById('position').value = this.dataset.position;
                document.getElementById('is_active').value = this.dataset.active;

                gradeIdSelect.value = this.dataset.grade || '';

                const hasSpecificClass = !!this.dataset.class;
                useSpecificClass.checked = hasSpecificClass;
                classIdGroup.style.display = hasSpecificClass ? 'block' : 'none';
                classIdSelect.value = hasSpecificClass ? this.dataset.class : '';

                document.getElementById('start_date').value = this.dataset.startDate || '';
                document.getElementById('end_date').value = this.dataset.endDate || '';
                gradeIsChosen();

            });

        });

        // DELETE
        document.querySelectorAll('.deleteBtn').forEach(btn => {

            btn.addEventListener('click', function (e) {
                e.preventDefault();

                let id = this.dataset.id;
                let randomNumber = Math.floor(1000 + Math.random() * 9000);

                Swal.fire({
                    title: 'Delete Activity?',
                    html: `
                            <p>Please enter the following number:</p>
                            <h3>${randomNumber}</h3>
                            <input type="text" id="confirmCode"
                                   class="swal2-input"
                                   placeholder="Enter number">
                        `,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Delete',
                    preConfirm: () => {
                        let code = document.getElementById('confirmCode').value;

                        if (code != randomNumber) {
                            Swal.showValidationMessage('Incorrect confirmation number');
                            return false;
                        }

                        return true;
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('delete-form-' + id).submit();
                    }
                });

            });

        });

    </script>

@endpush