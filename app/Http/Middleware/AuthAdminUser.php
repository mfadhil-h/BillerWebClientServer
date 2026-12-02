<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthAdminUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (isset(AUTH::user()->privilege) && (AUTH::user()->privilege == 'ADMIN' || AUTH::user()->privilege == 'ROOT' || AUTH::user()->privilege == 'REPORT' || AUTH::user()->privilege == 'CLIENT')) {
            $response = $next($request);

            // Pages behind login must not be served from the browser cache, so the
            // Back button after logout does not show data from the old session.
            if (method_exists($response, 'header')) {
                $response->header('Cache-Control', 'no-cache, no-store, must-revalidate, private');
                $response->header('Pragma', 'no-cache');
                $response->header('Expires', '0');
            }

            return $response;
        }

        Auth::logout();

        // Only flag "session ended" for browsers that had a session before (not first visits).
        $loginUrl = $request->hasCookie(config('session.cookie')) ? '/login?expired=1' : '/login';

        // AJAX callers (DataTables, dashboard widgets) expect JSON. Redirecting them to the
        // login page returned HTML, which DataTables reported as "Invalid JSON response".
        // A 401 lets the page send the user to the login screen instead.
        if ($request->ajax() || $request->expectsJson()) {
            return response()->json([
                'message' => 'Session expired. Please sign in again.',
                'redirect' => url($loginUrl),
            ], 401);
        }

        return redirect($loginUrl);
    }
}
