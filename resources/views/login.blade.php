<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="{{ env('APP_NAME') }}">
    <meta name="author" content="{{ env('APP_AUTHOR') }}">

    <title>{{ env('APP_NAME') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="/assets/css/app.css" rel="stylesheet">
    <link href="/assets/css/pintar.css" rel="stylesheet">

    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>
<main class="pt-login">
    <section class="pt-login-brand">
        <div>
            <span class="pt-brand-logo"><img src="{{ asset('/images/LogoPasti.png') }}" alt="Pintar"></span>
        </div>
        <div>
            <div class="pt-login-eyebrow">BILLER CLIENT REPORT</div>
            <h1>Every transaction, balance and callback in one place.</h1>
            <p>Monitor traffic, track deductions and export reports for your PLN, BPJS, PDAM and pulsa transactions.</p>
        </div>
        <div class="small" style="color: #C9D6F5">&copy; {{ date('Y') }} PT Pasti Makmur Abadi</div>
    </section>

    <section class="pt-login-form">
        <form method="POST" action="/doLogin" id="formLogin" name="formLogin">
            {{ csrf_field() }}

            <h2>Sign in</h2>
            <p class="text-muted mb-4">Use the account provided by Pintar.</p>

            @if (request()->query('expired') && !session('message'))
                <div class="alert alert-warning" role="status">
                    Your session has ended. Please sign in again.
                </div>
            @endif

            @if (session('message'))
                <div class="alert alert-danger" role="alert">
                    {{ session('message') }}
                </div>
            @endif

            <div class="form-group">
                <label for="email">Username</label>
                <input class="form-control" type="email" name="email" id="email" value="{{ old('email') }}" placeholder="Enter your username" autocomplete="username"/>
            </div>
            <div class="form-group mb-4">
                <label for="password">Password</label>
                <input class="form-control" type="password" name="password" id="password" placeholder="Enter your password" autocomplete="current-password"/>
            </div>

            <button type="submit" form="formLogin" class="btn btn-pt-accent pt-login-submit" id="btnSignIn" name="btnSignIn">
                Sign in
            </button>

            <p class="text-muted text-center small mt-4 mb-0">Trouble signing in? Contact your Pintar account manager.</p>
        </form>
    </section>
</main>

<script src="/assets/js/app.js"></script>
<script>
    // Get a fresh CSRF token right before signing in. A login page that stayed open
    // (session expired, or logout/login in another tab) would otherwise post a stale
    // token and get "419 Page Expired".
    (function () {
        var form = document.getElementById('formLogin')
        var submitting = false

        form.addEventListener('submit', function (event) {
            if (submitting) { return }
            event.preventDefault()
            submitting = true
            document.getElementById('btnSignIn').disabled = true

            fetch('/csrf-token', { cache: 'no-store', credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
                .then(function (res) { return res.ok ? res.json() : null })
                .then(function (data) {
                    if (data && data.token) { form.querySelector('input[name="_token"]').value = data.token }
                })
                .catch(function () { /* keep the token rendered in the page */ })
                .then(function () { form.submit() })
        })
    })()
</script>
</body>
</html>
