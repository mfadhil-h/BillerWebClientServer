<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;
use function Psy\debug;

class AutoDebetBPJSController extends Controller
{
    function index() {
        $clientId = Auth::user()->client_id;

        Log::debug('- clientId: '.$clientId);

        // Get data client
        $clientData = DB::table('client')
            ->select('client_id', 'client_name')
            ->where('active', '=', true)
            ->where('client_id', '=', $clientId)
            ->orderBy('client_name')
            ->get();

        log::debug('AutoDebetBPJS clientData: '.$clientData);
        return view('autodebetbpjs')->with('clientData', $clientData);
    }

    function getDataTableBPJS(Request $request) {
        $selectedClientId = $request->input('clientId');
        $searchKeyword = $request->input('searchKeyword');
        $searchCategory = $request->input('searchCategory');

        log::debug('AutoDebetBPJS $selectedClientId: '.$selectedClientId);
        log::debug('AutoDebetBPJS $searchKeyword: '.$searchKeyword);
        log::debug('AutoDebetBPJS $searchCategory: '.$searchCategory);

        // If selectedClientId is not defined
        if ($selectedClientId === 'undefined' || strlen($selectedClientId) === 0) {
            $selectedClientId = '';
        }

        // If searchKeyword is not defined
        if ($searchKeyword === 'undefined' || strlen($searchKeyword) === 0) {
            $searchKeyword = '';
        }

        // If searchCategory is not defined
        if ($searchCategory === 'undefined' || strlen($searchCategory) === 0) {
            $searchCategory = '';
        }

        // For paging
        $start = 0;
        $length = 10;

        if(isset($request->start)) {
            $start = $request->start;
        }

        if(isset($request->length)) {
            $length = $request->length;
        }

        $privilege = Auth::user()->privilege;
        // Select all client
        $table = DB::table('autodebet_bpjs_participant as abp');

        if ($privilege === 'ROOT' || $privilege === 'ADMIN' || $privilege === 'FINANCE' || $privilege === 'REPORT') {
            if (strlen(trim($searchKeyword)) > 0) {
                // With search parameter
                $table = $table->where('abp.'.$searchCategory, 'like', '%'.$searchKeyword.'%');
            }
            if ($selectedClientId != 'ALL') {
                // Select client
                $table = $table->where('abp.client_id', '=', $selectedClientId);
            }
            $data = $table->select('abp.participant_id','abp.client_id','abp.api_username','abp.nik_daftar',
                'abp.nama_daftar', 'abp.nik_pendaftar','abp.nama_pendaftar','abp.no_rek','abp.nama_rek','abp.nohp',
                'abp.nmcab_channel','abp.email','abp.catatan1','abp.catatan2','abp.created_at')
                ->orderBy('abp.created_at', 'desc');

            log::debug('sql:'.$data->toSql());
            log::debug(\DB::enableQueryLog());
        } else {
            $data = [];
        }

        return DataTables::of($data)
            ->addIndexColumn()
            ->order(function ($query) {
                if (request()->has('Participant ID')) {
                    $query->orderBy('abp.participant_id', 'asc');
                }
            })
            ->make(true);
    }

}
