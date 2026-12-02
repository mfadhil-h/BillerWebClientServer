<?php

namespace App\Http\Controllers;

use App\Http\Helpers\Auditrail;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class TransactionReportController extends Controller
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

        Log::debug('clientData: '.json_encode($clientData));

        return view('transactionreport')->with('clientData', $clientData);
    }

    /** @noinspection DuplicatedCode */
    function getDataTable(Request $request) {
        $searchKeyword = $request->input('searchKeyword');
        $searchCategory = $request->input('searchCategory');

        // Resolve date range from startDate/endDate inputs (with fallback to today)
        $startDate = date('Y-m-d 00:00:00.000000');
        $endDate   = date('Y-m-d 23:59:59.999999');

        $startDateInput = $request->input('startDate');
        $endDateInput   = $request->input('endDate');

        if (!empty($startDateInput) && !empty($endDateInput)
            && $startDateInput !== 'undefined' && $endDateInput !== 'undefined') {
            $startDate = $startDateInput . '.000000';
            $endDate   = $endDateInput   . '.999999';
        }

        // Parse trxCodeFilters
        $trxCodeFiltersRaw = $request->input('trxCodeFilters');
        $trxCodeFilters = [];
        if (is_array($trxCodeFiltersRaw)) {
            $trxCodeFilters = $trxCodeFiltersRaw;
        } else if (is_string($trxCodeFiltersRaw) && strlen(trim($trxCodeFiltersRaw)) > 0) {
            $decoded = json_decode($trxCodeFiltersRaw, true);
            if (is_array($decoded)) {
                $trxCodeFilters = $decoded;
            } else {
                $trxCodeFilters = array_filter(array_map('trim', explode(',', $trxCodeFiltersRaw)), function ($v) {
                    return strlen($v) > 0;
                });
            }
        }
        if (count($trxCodeFilters) === 0) {
            $trxCodeFilters = ['pasti-inquiry', 'pasti-pembayaran', 'pasti-prabayar:inquiry', 'pasti-prabayar:purchase'];
        }

        // If searchKeyword is not defined
        if ($searchKeyword === 'undefined' || strlen($searchKeyword) === 0) {
            $searchKeyword = '';
        }

        // If searchCategory is not defined
        if ($searchCategory === 'undefined' || strlen($searchCategory) === 0) {
            $searchKeyword = '';
        }

        // Search Fields
        if ($searchCategory === 'accNumber') {
            $searchField = 'acc_number_01';
        } else if ($searchCategory === 'traceCode') {
            $searchField = 'trx.tracecode';
        } else if ($searchCategory === 'referenceCode') {
            $searchField = 'reference_code';
        } else if ($searchCategory === 'productCode') {
            $searchField = 'product_code';
        } else if ($searchCategory === 'statusCode') {
            $searchField = 'final_trx_status';
        } else {
            $searchField = 'trx.tracecode';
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

        $clientId = Auth::user()->client_id;
        Log::debug('The clientId: '.$clientId);

        if (strlen(trim($searchKeyword)) > 0) {
            // With search parameter
            // Select certain client
            $data = DB::table('transaction as trx')
                ->leftJoin('transaction_status as trs', 'trx.final_trx_status', '=', 'trs.status_code')
                ->leftJoin('transaction_financial as trf', 'trx.tracecode', '=', 'trf.tracecode')
                ->leftJoin('transaction_balance as trb', 'trx.tracecode', '=', 'trb.tracecode')
                ->leftJoin('client', 'trx.client_id', '=', 'client.client_id')
                ->where('trx_datetime', '>=', $startDate)
                ->where('trx_datetime', '<', $endDate)
                ->where($searchField, 'like','%'.$searchKeyword.'%')
                ->where('trx.client_id', '=', $clientId);

            $this->applyClientTrxCodeFilter($data, $trxCodeFilters);

            $data = $data->select('trx.tracecode', 'trx.trx_datetime', 'client_name', 'trx.product_code', 'trx.transaction_code', 'query_code', 'acc_number_01 as acc_number', 'acc_number_02',
                    'acc_number_03', 'serial_number', 'trx.final_trx_status', 'trs.description as status_name', 'reference_code', 'ref01', 'ref02', 'ref03', 'before_balance', 'deduction', 'after_balance',
                    'prepaid_client_price', 'postpaid_nominal', 'postpaid_adminfee_total_to_enduser',
                    'postpaid_adminfee_share_to_client')
                ->orderBy('trx.trx_datetime', 'desc');
        } else {
            // Without search parameter
            // Select certain client
            $data = DB::table('transaction as trx')
                ->leftJoin('transaction_status as trs', 'trx.final_trx_status', '=', 'trs.status_code')
                ->leftJoin('transaction_financial as trf', 'trx.tracecode', '=', 'trf.tracecode')
                ->leftJoin('transaction_balance as trb', 'trx.tracecode', '=', 'trb.tracecode')
                ->leftJoin('client', 'trx.client_id', '=', 'client.client_id')
                ->where('trx_datetime', '>=', $startDate)
                ->where('trx_datetime', '<', $endDate)
                ->where('trx.client_id', '=', $clientId);

            $this->applyClientTrxCodeFilter($data, $trxCodeFilters);

            $data = $data->select('trx.tracecode', 'trx.trx_datetime', 'client_name', 'trx.product_code', 'trx.transaction_code', 'query_code', 'acc_number_01 as acc_number', 'acc_number_02',
                    'acc_number_03', 'serial_number', 'trx.final_trx_status', 'trs.description as status_name', 'reference_code', 'ref01', 'ref02', 'ref03', 'before_balance', 'deduction', 'after_balance',
                    'prepaid_client_price', 'postpaid_nominal', 'postpaid_adminfee_total_to_enduser')
                ->orderBy('trx.trx_datetime', 'desc');
        }

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('transaction_code', function($row) {
                if($row->transaction_code === 'pasti-prabayar' && $row->query_code === 'inquiry') {
                    return 'PREPAID INQUIRY';
                } else if($row->transaction_code === 'pasti-prabayar' && $row->query_code !== 'inquiry') {
                    return 'PREPAID PURCHASE';
                } else if($row->transaction_code === 'pasti-inquiry') {
                    return 'POSTPAID INQUIRY';
                } else if($row->transaction_code === 'pasti-pembayaran') {
                    return 'POSTPAID PAYMENT';
                } else if($row->transaction_code === 'REFUND') {
                    return 'REFUND';
                } else if($row->transaction_code === 'pasti-cek-status') {
                    return 'CHECK STATUS';
                } else if($row->transaction_code === 'pasti-cek-balance') {
                    return 'CHECK BALANCE';
                } else if($row->transaction_code === 'TOP_UP') {
                    return 'TOPUP';
                } else {
                    return '';
                }
            })
            ->editColumn('before_balance', function ($row) {
                return number_format($row->before_balance, 2, '.', ',');
            })
            ->editColumn('deduction', function ($row) {
                return number_format($row->deduction, 2, '.', ',');
            })
            ->editColumn('after_balance', function ($row) {
                return number_format($row->after_balance, 2, '.', ',');
            })
            ->editColumn('prepaid_client_price', function ($row) {
                return number_format($row->prepaid_client_price, 2, '.', ',');
            })
            ->editColumn('postpaid_nominal', function ($row) {
                return number_format($row->postpaid_nominal, 2, '.', ',');
            })
            ->editColumn('postpaid_adminfee_total_to_enduser', function ($row) {
                return number_format($row->postpaid_adminfee_total_to_enduser, 2, '.', ',');
            })
            ->order(function ($query) {
                if (request()->has('Date Time')) {
                    $query->orderBy('trx_datetime', 'desc');
                }
            })
            ->make(true);
    }

    function doExportToCSV(Request $request): string
    {
        Log::debug($request);
        $clientId = Auth::user()->client_id;

        $trxDate = $request->input('trxDate');
        // Split trxDate
        $splittedTrxDate = explode('-', $trxDate);

        //$dateStart = DateTime::createFromFormat('m/d/Y', trim($splittedTrxDate[0]))->format('Y-m-d 00:00:00');
        //$dateEnd = DateTime::createFromFormat('m/d/Y', trim($splittedTrxDate[1]))->format('Y-m-d 23:59:59');
        $dateStart = $request->input('startDate') . '.000000';
        $dateEnd = $request->input('endDate') . '.999999';

        $searchCategory = $request->input('searchCategory');
        $searchKeyword = $request->input('searchKeyword');
        $trxCodeFiltersRaw = $request->input('trxCodeFilters');

        $trxCodeFilters = [];
        if (is_array($trxCodeFiltersRaw)) {
            $trxCodeFilters = $trxCodeFiltersRaw;
        } else if (is_string($trxCodeFiltersRaw) && strlen(trim($trxCodeFiltersRaw)) > 0) {
            $decoded = json_decode($trxCodeFiltersRaw, true);
            if (is_array($decoded)) {
                $trxCodeFilters = $decoded;
            } else {
                $trxCodeFilters = array_filter(array_map('trim', explode(',', $trxCodeFiltersRaw)), function ($v) {
                    return strlen($v) > 0;
                });
            }
        }

        if (count($trxCodeFilters) === 0) {
            $trxCodeFilters = ['pasti-inquiry', 'pasti-pembayaran', 'pasti-prabayar:inquiry', 'pasti-prabayar:purchase'];
        }

        $trxCodeFilterMap = [
            'pasti-inquiry'          => 'POI',
            'pasti-pembayaran'       => 'POP',
            'pasti-prabayar:inquiry' => 'PRI',
            'pasti-prabayar:purchase'=> 'PRP',
            'REFUND'                 => 'RFD',
            'pasti-cek-status'       => 'CST',
            'pasti-cek-balance'      => 'CBL',
            'TOP_UP'                 => 'TPU',
            '__none__'               => 'NONE'
        ];
        $trxCodeFilterCodes = array_map(function ($filter) use ($trxCodeFilterMap) {
            return $trxCodeFilterMap[$filter] ?? $filter;
        }, $trxCodeFilters);

        $searchParameter = $searchCategory . '|tc=' . implode(',', $trxCodeFilterCodes);

        $requestorEmail = Auth::user()->email;

        if ($clientId == 'MNA20041404435') {
            $requestId = 'REPORT_BPJS_MITRACOMM_' . DateTime::createFromFormat('Y-m-d H:i:s', $request->input('startDate'))->format('Ymd') . '_' . date('YmdHisS');
        } else if ($clientId == 'MILN20250902182856') {
            $requestId = 'REPORT_PLN_MITRACOMM_' . DateTime::createFromFormat('Y-m-d H:i:s', $request->input('startDate'))->format('Ymd') . '_' . date('YmdHisS');
        } else {
            $requestId = $requestorEmail . '-' . date('YmdHisS') . '-' . $clientId;
        }

        // Insert
        $insertResult = DB::table('report_request_transaction')
            ->insert([
                'request_id' => $requestId,
                'request_datetime' => date('Y-m-d H:i:s'),
                'username' => $requestorEmail,
                'start_datetime' => $dateStart,
                'end_datetime' => $dateEnd,
                'client_id' => $clientId,
                'search_keyword' => $searchKeyword,
                'search_parameter' => $searchParameter,
                'is_generated' => false,
                'file_path' => $requestId
            ]);

        if ($insertResult) {
            Auditrail::save_auditrail(Auth::user()->email, $request->ip(), "REPORT_EXPORT_CSV", "SAVE CSV EXPORT REQUEST || SUCCESS || REPORT FOR CLIENT ID: " . $clientId . ", TRX DATETIME: " . $dateStart . ' - ' . $dateEnd . ', SEARCH KEYWORD: ' . $searchKeyword . ', SEARCH CATEGORY: ' . $searchParameter, $request->getHttpHost());

            return 0;
        } else {
            Auditrail::save_auditrail(Auth::user()->email, $request->ip(), "REPORT_EXPORT_CSV", "SAVE CSV EXPORT REQUEST || FAILED || REPORT FOR CLIENT ID: " . $clientId . ", TRX DATETIME: " . $dateStart . ' - ' . $dateEnd . ', SEARCH KEYWORD: ' . $searchKeyword . ', SEARCH CATEGORY: ' . $searchParameter, $request->getHttpHost());

            return -1;
        }
    }

    function getExportedReportList() {
        return view('transactioncsv');
    }

    function getDataTableExportedReport() {
        $privilege = Auth::user()->privilege;
        $clientId = Auth::user()->client_id;

        $dataExported = DB::table('report_request_transaction')
            ->leftJoin('client', 'report_request_transaction.client_id', '=', 'client.client_id')
            ->select('request_id', 'request_datetime', 'username', 'start_datetime', 'end_datetime', 'report_request_transaction.client_id',
                'report_request_transaction.client_id', 'search_keyword', 'search_parameter', 'is_generated', 'file_path', 'expired_at', 'client.client_name')
            ->where('report_request_transaction.client_id', '=', $clientId)
            ->orderBy('request_datetime', 'desc');

        return DataTables::of($dataExported)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                if ($row->is_generated === true && !empty($row->file_path)) {
                    return '<a href="getExcelReport/'.$row->file_path.'" class="edit btn btn-success btn-sm">Download</a>';
                } else {
                    return '';
                }
            })
            ->editColumn('is_generated', function ($row) {
                if ($row->is_generated === true) {
                    // The generator deletes the file after its retention period (expired_at)
                    // and clears file_path, so a generated report without a file has expired.
                    return empty($row->file_path) ? 'EXPIRED' : 'DONE';
                } else {
                    return 'PROGRESS';
                }
            })
            ->rawColumns(['action', 'is_generated'])
            ->make(true);
    }

    /**
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    function getFileReport($filename): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        // $filename = $filename.'.xlsx';
        Log::debug('Filename: '.$filename);
        $filename = basename($filename);
        $path = storage_path('app/public/trxreport/'.$filename);

        if (!is_file($path)) {
            abort(404);
        }

        return \response()->download($path);
    }

    /**
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    function getFileReportAdmin($filename): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        // $filename = $filename.'.xlsx';
        Log::debug('Filename: '.$filename);
        $filename = basename($filename);
        $path = storage_path('app/public/trxreport/'.$filename);

        if (!is_file($path)) {
            abort(404);
        }

        return \response()->download($path);
    }

    function generateCSV(Request $request) {
        //$clientId = $request->input('clientId');
        $clientId = Auth::user()->client_id;
        Log::debug('xClientId: '.$clientId);

        $trxDate = $request->input('trxDate');
        // Split trxDate
        $splittedTrxDate = explode('-', $trxDate);

        //$dateStart = DateTime::createFromFormat('m/d/Y', trim($splittedTrxDate[0]))->format('Y-m-d 00:00:00');
        //$dateEnd = DateTime::createFromFormat('m/d/Y', trim($splittedTrxDate[1]))->format('Y-m-d 23:59:59');
        $dateStart = $request->input('startDate') . '.000000';
        $dateEnd = $request->input('endDate') . '.999999';

        $searchCategory = $request->input('searchCategory');
        $searchKeyword = $request->input('searchKeyword');
        $trxCodeFiltersRaw = $request->input('trxCodeFilters');

        $trxCodeFilters = [];
        if (is_array($trxCodeFiltersRaw)) {
            $trxCodeFilters = $trxCodeFiltersRaw;
        } else if (is_string($trxCodeFiltersRaw) && strlen(trim($trxCodeFiltersRaw)) > 0) {
            $decoded = json_decode($trxCodeFiltersRaw, true);
            if (is_array($decoded)) {
                $trxCodeFilters = $decoded;
            } else {
                $trxCodeFilters = array_filter(array_map('trim', explode(',', $trxCodeFiltersRaw)), function ($v) {
                    return strlen($v) > 0;
                });
            }
        }

        if (count($trxCodeFilters) === 0) {
            $trxCodeFilters = ['pasti-inquiry', 'pasti-pembayaran', 'pasti-prabayar:inquiry', 'pasti-prabayar:purchase'];
        }

        $trxCodeFilterMap = [
            'pasti-inquiry'          => 'POI',
            'pasti-pembayaran'       => 'POP',
            'pasti-prabayar:inquiry' => 'PRI',
            'pasti-prabayar:purchase'=> 'PRP',
            'REFUND'                 => 'RFD',
            'pasti-cek-status'       => 'CST',
            'pasti-cek-balance'      => 'CBL',
            'TOP_UP'                 => 'TPU',
            '__none__'               => 'NONE'
        ];
        $trxCodeFilterCodes = array_map(function ($filter) use ($trxCodeFilterMap) {
            return $trxCodeFilterMap[$filter] ?? $filter;
        }, $trxCodeFilters);

        $searchParameter = $searchCategory . '|tc=' . implode(',', $trxCodeFilterCodes);

        $requestorEmail = Auth::user()->email;

        if ($clientId == 'MNA20041404435') {
            $requestId = 'REPORT_BPJS_MITRACOMM_' . DateTime::createFromFormat('Y-m-d H:i:s', $request->input('startDate'))->format('Ymd') . '_' . date('YmdHisS');
        } else if ($clientId == 'MILN20250902182856') {
            $requestId = 'REPORT_PLN_MITRACOMM_' . DateTime::createFromFormat('Y-m-d H:i:s', $request->input('startDate'))->format('Ymd') . '_' . date('YmdHisS');
        } else {
            $requestId = $requestorEmail . '-' . date('YmdHisS') . '-' . $clientId;
        }

        // Insert
        $insertResult = DB::table('report_request_transaction')
            ->insert([
                'request_id' => $requestId,
                'request_datetime' => date('Y-m-d H:i:s'),
                'username' => $requestorEmail,
                'start_datetime' => $dateStart,
                'end_datetime' => $dateEnd,
                'client_id' => $clientId,
                'search_keyword' => $searchKeyword,
                'search_parameter' => $searchParameter,
                'is_generated' => false,
                'file_path' => $requestId
            ]);

        if ($insertResult) {
            Auditrail::save_auditrail(Auth::user()->email, $request->ip(), "REPORT_EXPORT_CSV", "SAVE CSV EXPORT REQUEST || SUCCESS || REPORT FOR CLIENT ID: " . $clientId . ", TRX DATETIME: " . $dateStart . ' - ' . $dateEnd . ', SEARCH KEYWORD: ' . $searchKeyword . ', SEARCH CATEGORY: ' . $searchParameter, $request->getHttpHost());

            return 0;
        } else {
            Auditrail::save_auditrail(Auth::user()->email, $request->ip(), "REPORT_EXPORT_CSV", "SAVE CSV EXPORT REQUEST || FAILED || REPORT FOR CLIENT ID: " . $clientId . ", TRX DATETIME: " . $dateStart . ' - ' . $dateEnd . ', SEARCH KEYWORD: ' . $searchKeyword . ', SEARCH CATEGORY: ' . $searchParameter, $request->getHttpHost());

            return -1;
        }
    }

    private function applyClientTrxCodeFilter($query, array $trxCodeFilters): void
    {
        if (in_array('__none__', $trxCodeFilters, true)) {
            $query->whereRaw('1=0');
            return;
        }

        if (count($trxCodeFilters) === 0) {
            return;
        }

        $query->where(function ($sub) use ($trxCodeFilters) {
            foreach ($trxCodeFilters as $filter) {
                if ($filter === 'pasti-prabayar:inquiry') {
                    $sub->orWhere(function ($q) {
                        $q->where('trx.transaction_code', '=', 'pasti-prabayar')
                            ->where('trx.query_code', '=', 'inquiry');
                    });
                } else if ($filter === 'pasti-prabayar:purchase') {
                    $sub->orWhere(function ($q) {
                        $q->where('trx.transaction_code', '=', 'pasti-prabayar')
                            ->where(function ($q2) {
                                $q2->whereNull('trx.query_code')
                                    ->orWhere('trx.query_code', '<>', 'inquiry');
                            });
                    });
                } else {
                    $sub->orWhere('trx.transaction_code', '=', $filter);
                }
            }
        });
    }
}
