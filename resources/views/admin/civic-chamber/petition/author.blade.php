{{-- Who wrote it, for whoever has them as a student; a petition for the whole grade also reaches the tutors of the other classes,
     who only read of which class its author is. The students never see it. --}}
@if (!$petition->creator)<span class="text-muted">Unknown</span>
@elseif (!auth()->user()->canManageStudent($petition->created_by))A student of {{ $petition->creator->gradeRelation->full_name ?? 'another class' }}
@elseif ($short ?? false){{ $petition->creator->nickname ?: $petition->creator->name }}@if ($petition->creator->nickname)<span class="zv-under">{{ $petition->creator->name }}</span>@endif
@else{{ $petition->creator->nickname ? $petition->creator->nickname . ' (' . $petition->creator->name . ')' : $petition->creator->name }}@endif
