<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Session\TokenMismatchException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
    protected $dontFlash = [
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    /**
     * Stale CSRF token on a normal form post (e.g. the login page was left open too long):
     * send the user back to sign in again instead of showing "419 | Page Expired".
     * AJAX calls keep the 419 status; the layout's session guard handles those.
     */
    public function render($request, Throwable $e)
    {
        if ($e instanceof TokenMismatchException && !($request->ajax() || $request->expectsJson())) {
            return redirect('/login')
                ->withInput($request->only('email'))
                ->with('message', 'Your sign-in page had expired. Please sign in again.');
        }

        return parent::render($request, $e);
    }
}
