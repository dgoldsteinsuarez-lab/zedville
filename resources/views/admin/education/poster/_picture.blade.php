{{-- One picture an admin hung ($poster, a RoomPoster): its title, its school, take it down, delete it. --}}
<div class="{{ $poster->active ? '' : 'is-off' }}">
    <a href="{{ $poster->picture() }}" target="_blank" rel="noopener"><img src="{{ $poster->picture() }}" alt="{{ $poster->poster_name }}" loading="lazy"></a>
    <form action="{{ url('admin/education/updatePoster/' . $poster->id) }}" method="POST" class="mt-2">
        @csrf @method('PUT')
        <input class="form-control form-control-sm mb-1" name="poster_name" value="{{ $poster->poster_name }}" maxlength="255" required aria-label="Title">
        <select class="form-select form-select-sm mb-2" name="sid" aria-label="For"><option value="">Every school</option>@foreach ($schools as $id => $name)<option value="{{ $id }}" @selected((string) $poster->sid === (string) $id)>{{ $name }}</option>@endforeach</select>
        <button type="submit" class="btn btn-outline-primary btn-sm">Save</button>
        <button type="submit" class="btn btn-outline-secondary btn-sm" form="switch-{{ $poster->id }}">{{ $poster->active ? 'Take down' : 'Hang it' }}</button>
        <button type="submit" class="btn btn-outline-danger btn-sm" form="delete-{{ $poster->id }}">Delete</button>
    </form>
    <form id="switch-{{ $poster->id }}" action="{{ route('admin.admin.education.switchPoster') }}" method="POST">@csrf<input type="hidden" name="id" value="{{ $poster->id }}"><input type="hidden" name="on" value="{{ $poster->active ? 0 : 1 }}"></form>
    <form id="delete-{{ $poster->id }}" action="{{ url('admin/education/deletePoster/' . $poster->id) }}" method="POST" onsubmit="return confirm(@js('Delete “' . $poster->poster_name . '” and its picture? This can\'t be undone.'))">@csrf @method('DELETE')</form>
</div>
