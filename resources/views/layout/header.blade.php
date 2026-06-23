<div class="splash active">
    <div class="splash-icon"></div>
</div>

<nav class="navbar navbar-expand navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/index">
            <img src="/images/LogoPasti.png" alt="PASTI SYSTEM" class="img-fluid" width="200" height="200"/><br>
        </a>

        <div class="navbar-collapse collapse">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item dropdown ml-lg-2">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" data-toggle="dropdown">
                        <span class="d-none d-lg-inline-block">User</span>
                        <span class="d-lg-none"><i class="align-middle fas fa-cog"></i></span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                        <a class="dropdown-item" href="/doLogout"><i class="align-middle mr-1 fas fa-fw fa-arrow-alt-circle-right"></i> Sign out</a>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="header ">
    <div class="container">
        <div class="media text-white">
            <div class="media-body ">
                <span class=" font-weight-normal">{{ \Illuminate\Support\Facades\Auth::user()->name }}</span>
            </div>
        </div>
    </div>
</div>

