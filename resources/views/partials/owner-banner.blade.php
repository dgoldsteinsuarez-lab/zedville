{{-- On every page while the Owner works in the account of a Super Admin (Admin\SuperAdminController::enter): whose it is, that what
     is done there stays done - unlike «View as», the yellow one - and the way back. --}}
@if (auth()->check() && session()->has(\App\Http\Controllers\Admin\SuperAdminController::OWNER) && !session()->has('impersonator_id'))
    <div role="status" style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:8px 16px; margin-bottom:16px; padding:10px 14px; border:1px solid #9DBDEB; border-radius:12px; background:#E8F1FD; color:#17396B; font-size:15px; line-height:1.4;">
        <span><b>You are in {{ auth()->user()->name }}'s account.</b> What you change here stays changed.</span>
        <form action="{{ route('super-admin.leave') }}" method="POST" style="margin:0;">
            @csrf
            <button type="submit" style="padding:7px 14px 8px; border:1.5px solid #1E4A86; border-radius:10px; background:#fff; color:#1E4A86; font-size:15px; line-height:1.2; font-weight:600; cursor:pointer;">Back to my account</button>
        </form>
    </div>
@endif
