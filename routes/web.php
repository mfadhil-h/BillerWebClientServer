<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', 'App\Http\Controllers\TransactionReportController@index')->middleware('authuser');

Route::get('/login', function () {
    return view('login');
});

Route::post('/doLogin', 'App\Http\Controllers\LoginController@doLogin');
Route::get('/doLogout', 'App\Http\Controllers\LoginController@doLogout');
// Lightweight check used by open pages to detect an ended session (returns 401 when signed out)
Route::get('/session/check', function () {
    return response()->json(['ok' => true]);
})->middleware('authuser');

// Fresh CSRF token for the login form, so a login page left open (or outlived by a
// logout in another tab) does not post a stale token and hit "419 Page Expired".
Route::get('/csrf-token', function () {
    return response()->json(['token' => csrf_token()])
        ->header('Cache-Control', 'no-cache, no-store, must-revalidate, private');
});

Route::get('/dashboard', 'App\Http\Controllers\DashboardController@index')->middleware('authuser');
Route::post('/getdailysummary', 'App\Http\Controllers\DashboardController@getSummaryPerDay')->middleware('authuser');
Route::post('/getmontlysummary', 'App\Http\Controllers\DashboardController@getSummaryPerMonth')->middleware('authuser');
Route::post('/gettrafficchart', 'App\Http\Controllers\DashboardController@getTrafficChart')->middleware('authuser');
Route::post('/getbalance', 'App\Http\Controllers\DashboardController@getBalance')->middleware('authuser');

Route::get('/transactionweb', 'App\Http\Controllers\TransactionReportController@index')->middleware('authuser');
Route::get('/transactioncsv', 'App\Http\Controllers\TransactionReportController@getExportedReportList')->middleware('authuser');
Route::get('/tblTransaction', 'App\Http\Controllers\TransactionReportController@getDataTable')->middleware('authuser');
Route::post('/getdetailtransaction', 'App\Http\Controllers\TransactionReportController@getDetailTransaction')->middleware('authuser');
Route::post('/dotransactionpushstatus', 'App\Http\Controllers\TransactionReportController@doTransactionPushCallback')->middleware('authuser');
Route::post('/doupdatetransaction', 'App\Http\Controllers\TransactionReportController@doTransactionUpdate')->middleware('authuser');
Route::get('/tblExportedReport', 'App\Http\Controllers\TransactionReportController@getDataTableExportedReport')->middleware('authuser');
Route::get('/getExcelReport/{filename}', 'App\Http\Controllers\TransactionReportController@getFileReport')->middleware('authuser');
Route::get('/getExcelReportAdmin/{filename}', 'App\Http\Controllers\TransactionReportController@getFileReportAdmin');
Route::post('/doExportCSV', 'App\Http\Controllers\TransactionReportController@generateCSV')->middleware('authuser');

Route::get('/topuppulsa', 'App\Http\Controllers\TopUpPulsaController@index')->middleware('authuser');
Route::post('/dotopuppulsa', 'App\Http\Controllers\TopUpPulsaController@doTopUpPulsa')->middleware('authuser');
Route::post('/dobulktopuppulsa', 'App\Http\Controllers\TopUpPulsaController@doBulkTopUpPulsa')->middleware('authuser');
Route::get('/getbulkreport/{filename}', 'App\Http\Controllers\TopUpPulsaController@getBulkReport')->middleware('authuser');

Route::get('/autodebetbpjs', 'App\Http\Controllers\AutoDebetBPJSController@index')->middleware('authuser');
Route::get('/tblAutoDebetbpjs', 'App\Http\Controllers\AutoDebetBPJSController@getDataTableBPJS')->middleware('authuser');

Route::get('/routinglist', 'App\Http\Controllers\RoutingController@index')->middleware('authuser');
Route::get('/tblRoutingTable', 'App\Http\Controllers\RoutingController@getDataTable')->middleware('authuser');
Route::post('/tblRoutingTable', 'App\Http\Controllers\RoutingController@getDataTable')->middleware('authuser');
