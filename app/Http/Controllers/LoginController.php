<?php

namespace App\Http\Controllers;

use App\Http\Helpers\Auditrail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login() {
        return view('login'); // login.blade.php
    }

    public function doLogin(Request $request) {
        if (Auth::attempt($request->only('email', 'password'))) {
            Auditrail::save_auditrail(Auth::user()->email, $request->ip(), "LOGIN", "DO LOGIN || SUCCESS", $request->getHttpHost());
            return redirect('/transactionweb');
        }

        //return redirect('/login');
        Auditrail::save_auditrail($request->input('email'), $request->ip(), "LOGIN", "DO LOGIN || FAILED - USERNAME: ".$request->input('email').", REMOTE IP ADDRESS: ".$request->ip(), $request->getHttpHost());
        return redirect()->back()->with('message', 'Wrong username and or password.');
    }

    public function doLogout() {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/login');
    }
}
