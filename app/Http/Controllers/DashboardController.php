<?php

namespace App\Http\Controllers;

use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    function index() {
        return view('dashboard');
    }

    function getSummaryPerMonth(Request $request): string {
        $clientId = Auth::user()->client_id;
        $date = $request->input('date');

        $dateStart = DateTime::createFromFormat('m/d/Y', $date)->format('Y-m-01 00:00:00');
        $dateEnd = DateTime::createFromFormat('m/d/Y', $date)->format('Y-m-t 23:59:59');

        $dataSummary = DB::table('transaction as trx')
            ->leftJoin('transaction_financial as trf', 'trx.tracecode', '=', 'trf.tracecode')
            ->leftJoin('transaction_balance as trb', 'trx.tracecode', '=', 'trb.tracecode')
            ->select(
                DB::raw("sum(case when trx.query_code != 'inquiry' and (trx.transaction_code = 'pasti-prabayar' or trx.transaction_code = 'pasti-pembayaran') then 1 else 0 end) as traffic_all"),
                DB::raw("sum(case when trx.query_code != 'inquiry' and (trx.transaction_code = 'pasti-prabayar' or trx.transaction_code = 'pasti-pembayaran') and (trx.final_trx_status = '000' or trx.final_trx_status = '002') then trf.prepaid_client_price +
                trf.postpaid_nominal + trf.postpaid_penalty + postpaid_adminfee_total_to_enduser - postpaid_adminfee_share_to_client -
                fee_titipan else 0 end) as trx_usage"),
                DB::raw("sum(case when trx.query_code != 'inquiry' and (trx.transaction_code = 'pasti-prabayar' or trx.transaction_code = 'pasti-pembayaran') and (trx.final_trx_status = '000' or trx.final_trx_status = '002') then 1 else 0 end) as traffic_success"),
                DB::raw("sum(case when trx.transaction_code = 'TOP_UP' and (trx.final_trx_status = '000' or trx.final_trx_status = '002') then coalesce(trb.after_balance - trb.before_balance, trb.deduction, 0) else 0 end) as balance_total"))
            ->where('trx.trx_datetime', '>=', $dateStart)
            ->where('trx.trx_datetime', '<', $dateEnd)
            ->where('trx.client_id', '=', $clientId)
            ->where(function ($query) {
                $query->where('trx.transaction_code', '=', 'pasti-prabayar')
                    ->orWhere('trx.transaction_code', '=', 'pasti-pembayaran')
                    ->orWhere('trx.transaction_code', '=', 'TOP_UP');
            })
            ->get();

        return $dataSummary->toJson();
    }

    function getSummaryPerDay(Request $request): string {
        $clientId = Auth::user()->client_id;
        $date = $request->input('date');

        $dateStart = DateTime::createFromFormat('m/d/Y', $date)->format('Y-m-d 00:00:00');
        $dateEnd = DateTime::createFromFormat('m/d/Y', $date)->format('Y-m-d 23:59:59');


        $dataSummary = DB::table('transaction as trx')
            ->leftJoin('transaction_financial as trf', 'trx.tracecode', '=', 'trf.tracecode')
            ->leftJoin('transaction_balance as trb', 'trx.tracecode', '=', 'trb.tracecode')
            ->select(
                DB::raw("sum(case when trx.query_code != 'inquiry' and (trx.transaction_code = 'pasti-prabayar' or trx.transaction_code = 'pasti-pembayaran') then 1 else 0 end) as traffic_all"),
                DB::raw("sum(case when trx.query_code != 'inquiry' and (trx.transaction_code = 'pasti-prabayar' or trx.transaction_code = 'pasti-pembayaran') and (trx.final_trx_status = '000' or trx.final_trx_status = '002') then trf.prepaid_client_price +
                trf.postpaid_nominal + trf.postpaid_penalty + postpaid_adminfee_total_to_enduser - postpaid_adminfee_share_to_client -
                fee_titipan else 0 end) as trx_usage"),
                DB::raw("sum(case when trx.query_code != 'inquiry' and (trx.transaction_code = 'pasti-prabayar' or trx.transaction_code = 'pasti-pembayaran') and (trx.final_trx_status = '000' or trx.final_trx_status = '002') then 1 else 0 end) as traffic_success"),
                DB::raw("sum(case when trx.transaction_code = 'TOP_UP' and (trx.final_trx_status = '000' or trx.final_trx_status = '002') then coalesce(trb.after_balance - trb.before_balance, trb.deduction, 0) else 0 end) as balance_total"))
            ->where('trx.trx_datetime', '>=', $dateStart)
            ->where('trx.trx_datetime', '<', $dateEnd)
            ->where('trx.client_id', '=', $clientId)
            ->where(function ($query) {
                $query->where('trx.transaction_code', '=', 'pasti-prabayar')
                    ->orWhere('trx.transaction_code', '=', 'pasti-pembayaran')
                    ->orWhere('trx.transaction_code', '=', 'TOP_UP');
            })
            ->get();

        return $dataSummary->toJson();
    }

    function getTrafficChart(Request $request): string
    {
        $clientId = Auth::user()->client_id;
        $date = $request->input('date');

        // Change date from MM/DD/YYYY to YYYY-MM-DD
        //$splittedDate = explode('/', $date);
        //$theDate = $splittedDate[2].'-'.$splittedDate[0].'-'.$splittedDate[1];
        $dateStart = DateTime::createFromFormat('m/d/Y', $date)->format('Y-m-d 00:00:00');
        $dateEnd = DateTime::createFromFormat('m/d/Y', $date)->format('Y-m-d 23:59:59');
        $dateData = DateTime::createFromFormat('m/d/Y', $date)->format('Y-m-d');


        $dataTraffic = DB::table('transaction as trx')
            ->leftJoin('client as ccc', 'trx.client_id', '=', 'ccc.client_id')
            ->select('trx.client_id', 'ccc.client_name',
                DB::raw("date_part('hour', trx_datetime) as thehour"),
                DB::raw("sum(case when (final_trx_status = '000') then 1 else 0 end) as success_traffic"),
                DB::raw("sum(case when (final_trx_status = '002') then 1 else 0 end) as pending_traffic"),
                DB::raw("sum(case when (final_trx_status != '000' and final_trx_status != '002') then 1 else 0 end) as failed_traffic"))
            ->where('trx.trx_datetime', '>=', $dateStart)
            ->where('trx.trx_datetime', '<', $dateEnd)
            ->where('trx.client_id', '=', $clientId)
            ->where(function ($query) {
                $query->where('trx.transaction_code', '=', 'pasti-prabayar')
                    ->orWhere('trx.transaction_code', '=', 'pasti-pembayaran');
            })
            ->groupBy(['trx.client_id', 'ccc.client_name', DB::raw('theHour')])
            ->get();


        // Prepare the AXIS
        $axisData = [
            $dateData.'T00:00:00.000Z',
            $dateData.'T01:00:00.000Z',
            $dateData.'T02:00:00.000Z',
            $dateData.'T03:00:00.000Z',
            $dateData.'T04:00:00.000Z',
            $dateData.'T05:00:00.000Z',
            $dateData.'T06:00:00.000Z',
            $dateData.'T07:00:00.000Z',
            $dateData.'T08:00:00.000Z',
            $dateData.'T09:00:00.000Z',
            $dateData.'T10:00:00.000Z',
            $dateData.'T11:00:00.000Z',
            $dateData.'T12:00:00.000Z',
            $dateData.'T13:00:00.000Z',
            $dateData.'T14:00:00.000Z',
            $dateData.'T15:00:00.000Z',
            $dateData.'T16:00:00.000Z',
            $dateData.'T17:00:00.000Z',
            $dateData.'T18:00:00.000Z',
            $dateData.'T19:00:00.000Z',
            $dateData.'T20:00:00.000Z',
            $dateData.'T21:00:00.000Z',
            $dateData.'T22:00:00.000Z',
            $dateData.'T23:00:00.000Z'
        ];

        $seriesTemplate = [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0];

        $arrResult = [];
        foreach($dataTraffic as $data) {
            $theClientName = $data->client_name;
            $theHour = $data->thehour;

            $successClientName = $theClientName.' --- SUCCESS';
            $successTraffic = $data->success_traffic;
            Log::debug($successClientName);

            $pendingClientName = $theClientName.' --- PENDING';
            $pendingTraffic = $data->pending_traffic;

            $failedClientName = $theClientName.' --- FAILED';
            $failedTraffic = $data->failed_traffic;

            if (isset($arrResult[$successClientName])) {
                // Success traffic
                $theArrDetail = $arrResult[$successClientName];

                // Buat json baru utk data baru
                $arrJson = array('theHour' => $theHour,
                    'traffic' => $successTraffic);

                $theJSON = json_encode($arrJson);

                // Push to theNowJSON
                array_push($theArrDetail, json_decode($theJSON));

                // Update arrResult
                $arrResult[$successClientName] = $theArrDetail;
            }

            if (isset($arrResult[$pendingClientName])) {
                // Pending traffic
                $theArrDetail = $arrResult[$pendingClientName];

                // Buat json baru utk data baru
                $arrJson = array('theHour' => $theHour,
                    'traffic' => $pendingTraffic);

                $theJSON = json_encode($arrJson);

                // Push to theNowJSON
                array_push($theArrDetail, json_decode($theJSON));

                // Update arrResult
                $arrResult[$pendingClientName] = $theArrDetail;
            }

            if (isset($arrResult[$failedClientName])) {
                // Failed traffic
                $theArrDetail = $arrResult[$failedClientName];

                // Buat json baru utk data baru
                $arrJson = array('theHour' => $theHour,
                    'traffic' => $failedTraffic);

                $theJSON = json_encode($arrJson);

                // Push to theNowJSON
                array_push($theArrDetail, json_decode($theJSON));

                // Update arrResult
                $arrResult[$failedClientName] = $theArrDetail;
            }

            if (isset($arrResult[$successClientName]) == false && isset($arrResult[$pendingClientName]) == false &&
                isset($arrResult[$failedClientName]) == false) {
                // SUCCESS New Array Component
                $arrJsonSuccess = array('theHour' => $theHour,
                    'traffic' => $successTraffic);

                $theJSONSuccess = json_encode($arrJsonSuccess);

                $theArrDetailSuccess = [];
                array_push($theArrDetailSuccess, json_decode($theJSONSuccess));

                // insert into arrResult
                $arrResult[$successClientName] = $theArrDetailSuccess;


                // PENDING New Array Component
                $arrJsonPending = array('theHour' => $theHour,
                    'traffic' => $pendingTraffic);

                $theJSONPending = json_encode($arrJsonPending);

                $theArrDetailPending = [];
                array_push($theArrDetailPending, json_decode($theJSONPending));

                $arrResult[$pendingClientName] = $theArrDetailPending;


                // FAILED New Array Component
                $arrJsonFailed = array('theHour' =>$theHour,
                    'traffic' => $data->failed_traffic);

                $theJSONFailed = json_encode($arrJsonFailed);

                $theArrDetailFailed = [];
                array_push($theArrDetailFailed, json_decode($theJSONFailed));

                $arrResult[$failedClientName] = $theArrDetailFailed;
            }
        }

        $dataSeries = [];

        if (count($arrResult) > 0) {
            foreach ($arrResult as $compName => $detailArrResult) {
                $dataSeriesDetail = $seriesTemplate;

                Log::debug($detailArrResult);

                for($x = 0; $x < count($detailArrResult); $x++) {
                    $theDetailArrResultX = $detailArrResult[$x];

                    $theHourX = $theDetailArrResultX->theHour;
                    $theTrafficX = $theDetailArrResultX->traffic;

                    $dataSeriesDetail[$theHourX] = $theTrafficX;
                }

                $arrJsonDetail = array("name" => $compName, "data" => $dataSeriesDetail);

                array_push($dataSeries, $arrJsonDetail);
            }
        } else {
            // No Data
            $arrJsonDetail = array("name" => ' ', "data" => $seriesTemplate);

            array_push($dataSeries, $arrJsonDetail);
        }

        // Put axisData and dataSeries in a JSON
        $arrReturn = array("axisData" => $axisData, "seriesData" => $dataSeries);
        return json_encode($arrReturn);
    }

    function getBalance(Request $request): string {
        $clientId = Auth::user()->client_id;

        $balance = DB::table('client_balance as cb')
            ->select('cb.after_balance')
            ->where('cb.client_id', '=', $clientId)
            ->get()->toJson();

        return $balance;
    }
}
