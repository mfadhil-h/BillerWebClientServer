<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="description" content="{{ env('APP_NAME', "Pasti Biller Admin") }}">
        <meta name="author" content="{{ encrypt('APP_AUTHOR', "Pasti Makmur Abadi") }}">
        <link rel="icon" href="favicon.ico">

        <title>{{ env('APP_NAME', "Pasti Biller Admin") }}</title>

        <script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>
        <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
        <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
        <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <link href="/assets/css/app.css" rel="stylesheet">
        <link href="/assets/css/pintar.css" rel="stylesheet">

        <meta name="csrf-token" content="{{ csrf_token() }}">
    </head>

    <body class="pt-page-{{ request()->is('/') ? 'transactionweb' : \Illuminate\Support\Str::slug(request()->path()) }}">
        <div class="pt-shell">
            <!-- Sidebar -->
            @include('layout.menu')

            <div class="pt-main">
                <!-- Top bar -->
                @include('layout.header')

                <main class="pt-content">
                    <div class="row">
                        <!-- Page content -->
                        @yield('content')
                    </div>
                </main>

                <!-- Footer -->
                @include('layout.footer')
            </div>
        </div>

        <script src="/assets/js/app.js"></script>

        <script>
            // Sidebar balance widget (same endpoint the dashboard uses)
            $(function () {
                $.ajax({
                    type: 'POST',
                    url: '/getbalance',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function (data) {
                        let rows = typeof data === 'string' ? JSON.parse(data) : data
                        if (Array.isArray(rows) && rows.length > 0 && rows[0]['after_balance'] != null) {
                            $('#ptSideBalance').text('Rp ' + parseFloat(rows[0]['after_balance']).toLocaleString('id-ID'))
                        }
                    }
                })
            })
        </script>

        <script>
            // Toast notifications, used instead of the browser's native alert().
            // ptToast({ type: 'success'|'error'|'warning'|'info', title, message, html, duration })
            // `message` is plain text; `html` is trusted markup written in our own views (links etc).
            (function () {
                var icons = {
                    success: '<path d="M5 12.5l4.2 4.2L19 7" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>',
                    error: '<path d="M12 7.5v5.5M12 16.5v.01" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>',
                    warning: '<path d="M12 7.5v5.5M12 16.5v.01" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>',
                    info: '<path d="M12 11v5.5M12 7.5v.01" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>'
                }

                function stack() {
                    var el = document.getElementById('ptToastStack')
                    if (!el) {
                        el = document.createElement('div')
                        el.id = 'ptToastStack'
                        el.className = 'pt-toast-stack'
                        el.setAttribute('aria-live', 'polite')
                        document.body.appendChild(el)
                    }
                    return el
                }

                window.ptToast = function (opts) {
                    var type = icons[opts.type] ? opts.type : 'info'
                    var duration = opts.duration === undefined ? 8000 : opts.duration

                    var toast = document.createElement('div')
                    toast.className = 'pt-toast is-' + type
                    toast.setAttribute('role', type === 'error' ? 'alert' : 'status')
                    toast.innerHTML =
                        '<div class="pt-toast-icon"><svg viewBox="0 0 24 24" aria-hidden="true">' + icons[type] + '</svg></div>' +
                        '<div class="pt-toast-body"><p class="pt-toast-title"></p><p class="pt-toast-msg"></p></div>' +
                        '<button type="button" class="pt-toast-close" aria-label="Close">' +
                        '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg></button>'

                    toast.querySelector('.pt-toast-title').textContent = opts.title || ''
                    var msg = toast.querySelector('.pt-toast-msg')
                    if (opts.html) { msg.innerHTML = opts.html } else { msg.textContent = opts.message || '' }

                    function close() {
                        if (toast.classList.contains('is-leaving')) { return }
                        toast.classList.add('is-leaving')
                        setTimeout(function () { toast.remove() }, 200)
                    }
                    toast.querySelector('.pt-toast-close').addEventListener('click', close)

                    // Auto-dismiss is driven by the progress bar animation, so hovering pauses both.
                    if (duration > 0) {
                        var bar = document.createElement('div')
                        bar.className = 'pt-toast-progress'
                        bar.style.animationDuration = duration + 'ms'
                        bar.addEventListener('animationend', close)
                        toast.appendChild(bar)
                    }

                    stack().appendChild(toast)
                    return { close: close }
                }
            })()
        </script>

        <script>
            // Session guard: send the user to the login page as soon as the session has ended,
            // instead of leaving a stale page whose next request fails (e.g. DataTables "Invalid JSON").
            (function () {
                var loginUrl = '/login?expired=1'
                var lifetimeMs = {{ (int) config('session.lifetime', 120) }} * 60 * 1000
                var lastServerContact = Date.now()
                var redirecting = false

                function isSessionEnded(xhr) {
                    return xhr && (xhr.status === 401 || xhr.status === 419)
                }

                function toLogin() {
                    if (redirecting) { return }
                    redirecting = true
                    window.location.replace(loginUrl)
                }

                $(document).ajaxComplete(function (event, xhr) {
                    if (!isSessionEnded(xhr)) { lastServerContact = Date.now() }
                })
                $(document).ajaxError(function (event, xhr) {
                    if (isSessionEnded(xhr)) { toLogin() }
                })

                if ($.fn.dataTable) {
                    $.fn.dataTable.ext.errMode = function (settings, techNote, message) {
                        if (isSessionEnded(settings.jqXHR)) { toLogin(); return }
                        console.error(message)
                        alert('Failed to load data. Please try again.')
                    }
                }

                function checkSession() {
                    if (redirecting) { return }
                    $.ajax({ url: '/session/check', cache: false, global: false })
                        .done(function () { lastServerContact = Date.now() })
                        .fail(function (xhr) { if (isSessionEnded(xhr)) { toLogin() } })
                }

                // Idle past the session lifetime: confirm with the server, then leave.
                setInterval(function () {
                    if (Date.now() - lastServerContact >= lifetimeMs) { checkSession() }
                }, 30000)

                // Coming back to the tab (maybe after logging out elsewhere) or via the Back button.
                document.addEventListener('visibilitychange', function () {
                    if (document.visibilityState === 'visible') { checkSession() }
                })
                window.addEventListener('pageshow', function (event) {
                    if (event.persisted) { checkSession() }
                })
            })()
        </script>

        @yield('jscript')

        <svg width="0" height="0" style="position:absolute">
            <defs>
                <symbol viewBox="0 0 512 512" id="ion-ios-pulse-strong"><path d="M448 273.001c-21.27 0-39.296 13.999-45.596 32.999h-38.857l-28.361-85.417a15.999 15.999 0 0 0-15.183-10.956c-.112 0-.224 0-.335.004a15.997 15.997 0 0 0-15.049 11.588l-44.484 155.262-52.353-314.108C206.535 54.893 200.333 48 192 48s-13.693 5.776-15.525 13.135L115.496 306H16v31.999h112c7.348 0 13.75-5.003 15.525-12.134l45.368-182.177 51.324 307.94c1.229 7.377 7.397 11.92 14.864 12.344.308.018.614.028.919.028 7.097 0 13.406-3.701 15.381-10.594l49.744-173.617 15.689 47.252A16.001 16.001 0 0 0 352 337.999h51.108C409.973 355.999 427.477 369 448 369c26.511 0 48-22.492 48-49 0-26.509-21.489-46.999-48-46.999z"></path></symbol>
            </defs>
        </svg>
    </body>
</html>
