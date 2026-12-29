{{-- The student's closet (ClosetController::index, App\Services\Wardrobe); a tutor who looks at a student's stays in Admin --}}
@extends($wardrobe['visit'] ? 'layouts.profile' : 'layouts.admin')

@section('title', $wardrobe['visit'] ? __('closet.my_closet') : __('closet.of', ['name' => $wardrobe['owner']->display_name]))
@section('no_page_back', '1'){{-- its own is beside the title --}}

@section('content')
    @include('closet._wardrobe')
@endsection
