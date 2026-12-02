@php($ptUserName = \Illuminate\Support\Facades\Auth::user()->name)
<header class="pt-topbar">
    <div class="pt-user">
        <div class="pt-avatar" aria-hidden="true">{{ mb_substr($ptUserName, 0, 2) }}</div>
        <div>
            <div class="pt-user-name">{{ $ptUserName }}</div>
            <div class="pt-user-sub">Client account</div>
        </div>
    </div>
    <a class="pt-signout" href="/doLogout">
        <i class="fas fa-sign-out-alt"></i> <span>Sign out</span>
    </a>
</header>
