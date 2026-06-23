<?php

namespace App\Http\Controllers;

use App\Http\Helpers\Auditrail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class RoutingController extends Controller
{
    function index() {
        if (Auth::user()->privilege === 'ROOT') {
            $dataClient = DB::table('client')
                ->select('client_id', 'client_name')
                ->where('active', '=', true)
                ->orderBy('client_name')
                ->get();
        } else {
            $dataClient = DB::table('client')
                ->select('client_id', 'client_name')
                ->where('active', '=', true)
                ->where('client_id', '=', Auth::user()->client_id)
                ->orderBy('client_name')
                ->get();
        }

        $dataProduct = DB::table('product')
            ->select('product_id', 'name', 'product_type')
            ->where('active', '=', true)
            ->orderBy('name')
            ->get();

        $dataVendor = DB::table('vendor')
            ->select('vendor_id', 'vendor_name')
            ->orderBy('vendor_name')
            ->get();

        return view('routingmanagement')->with('dataClient', $dataClient)->with('dataProduct', $dataProduct)->with('dataVendor', $dataVendor);
    }

    function getDataTable(Request $request) {
        $clientId = $request->input('clientId');
        Log::debug('clientId: '.$clientId);

        $data = DB::table('route_client_product_vendor')
            ->leftJoin('client', 'route_client_product_vendor.client_id', '=', 'client.client_id')
            ->leftJoin('product', 'route_client_product_vendor.product_id', '=', 'product.product_id')
            ->leftJoin('vendor as vendor01', 'route_client_product_vendor.01_vendor_id', '=', 'vendor01.vendor_id')
            ->leftJoin('vendor as vendor02', 'route_client_product_vendor.02_vendor_id', '=', 'vendor02.vendor_id')
            ->leftJoin('vendor as vendor03', 'route_client_product_vendor.03_vendor_id', '=', 'vendor03.vendor_id')
            ->select('client.client_name', 'route_client_product_vendor.route_id', 'route_client_product_vendor.product_id',
            'product.name as product_name', 'route_client_product_vendor.prepaid_price_for_client', 'route_client_product_vendor.postpaid_adminfee_total_to_enduser',
            'route_client_product_vendor.postpaid_adminfee_share_to_client', 'route_client_product_vendor.fee_other_partner',
            '01_vendor_id', 'vendor01.vendor_name as 01_vendor_name', '01_active as active01', '01_prepaid_cost_setup', '01_postpaid_adminfee_total_from_vendor',
            '01_postpaid_adminfee_share_from_vendor')
            ->where('route_client_product_vendor.client_id', '=', $clientId)
            ->get();

        return DataTables::of($data)
            ->make(true);
    }
}
