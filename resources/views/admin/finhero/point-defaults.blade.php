@extends('layouts.admin')

@section('title', 'FinHero points')

@section('content')
<div class="container-fluid">
    <p>An activity given without points of its own takes these. A school that has its own points for an activity keeps them.</p>
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <div class="card mb-4">
        <div class="card-body p-0">
            <table class="table mb-0 align-middle">
                <thead><tr><th>Activity</th><th>Points</th><th>Salary in the exercise <span class="fw-normal text-muted">(empty: the city's, Ƶ {{ number_format(config('zedville.monthly_salary')) }})</span></th><th></th></tr></thead>
                <tbody>
                @forelse ($defaults as $default)
                    <tr>
                        <td>{{ $default->activity_name ?? $default->activity_key }}<span class="zv-under">{{ $default->type === 'library' ? 'Library' : (preg_match('/^task_(\d+)$/', $default->activity_key, $task) ? 'Task ' . $task[1] : 'Task') }}</span></td>
                        <td>
                            <form method="POST" action="{{ route('finhero.point-defaults.update', $default->id) }}" id="points-{{ $default->id }}" class="mb-0">
                                @csrf
                                @method('PUT')
                                <input type="number" name="max_points" min="1" max="100" class="form-control form-control-sm" style="width:90px"
                                       value="{{ $default->max_points }}" aria-label="Points of {{ $default->activity_name ?? $default->activity_key }}">
                            </form>
                        </td>
                        <td>
                            @if ($default->type === 'task')
                                <input type="number" step="0.01" min="0" name="salary" form="points-{{ $default->id }}" class="form-control form-control-sm" style="width:110px"
                                       value="{{ $default->salary }}" aria-label="Salary of {{ $default->activity_name ?? $default->activity_key }}">
                            @endif
                        </td>
                        <td class="text-end"><button class="btn btn-sm btn-primary" form="points-{{ $default->id }}">Save</button></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-muted p-3">No activities yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <details class="zv-fold" id="new" @if ($errors->has('activity_key')) open @endif>
        <summary><strong>Add an activity that isn't here</strong> <span class="zv-fold-say">only when a new one has been built</span></summary>
        <div class="zv-fold-in">
            <form method="POST" action="{{ route('finhero.point-defaults.store') }}" class="row g-3">
                @csrf
                <div class="col-md-3">
                    <label class="form-label">Its key in the code</label>
                    <input type="text" name="activity_key" class="form-control" placeholder="task_31" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="activity_name" class="form-control" placeholder="New activity name">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Type</label>
                    <select name="type" class="form-control" required>
                        <option value="task">Task</option>
                        <option value="library">Library</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Points</label>
                    <input type="number" name="max_points" min="1" max="100" class="form-control">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Salary in it</label>
                    <input type="number" step="0.01" min="0" name="salary" class="form-control">
                </div>
                <div class="col-md-12">
                    <button class="btn btn-primary">Add it</button>
                </div>
            </form>
        </div>
    </details>
</div>
@endsection
