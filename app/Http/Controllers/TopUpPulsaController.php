<?php

namespace App\Http\Controllers;

use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

date_default_timezone_set('Asia/Jakarta');

class TopUpPulsaController extends Controller
{
    private $tselPrefix = ['0811','0812','0813','0821','0822','0823','0851','0852','0853'];
    private $isatPrefix = ['0814','0815','0816','0855','0856','0857','0858'];
    private $xlPrefix = ['0817','0818','0819','0859','0877','0878'];
    private $threePrefix = ['0895','0896','0897','0898','0899'];
    private $smrtPrefix = ['0881','0882','0883','0884','0885','0886','0887','0888','0889'];

    function index() {
        $clientId = Auth::user()->client_id;
        if ($clientId != 'JSA201118021134') {
            abort(404);
        }

        $product = DB::table('route_client_product_vendor as rc')
            ->leftJoin('product as p', 'rc.product_id', '=', 'p.product_id')
            ->select('rc.product_id', 'name')
            ->where('01_active', '=', true)
            ->where('client_id', '=', $clientId)
            ->orderBy('rc.product_id')
            ->get();

        return view('topuppulsa')->with('product', $product);
    }

    function doTopUpPulsa(Request $request) {;
        $payload = [
            'productcode' => $productId = $request->input('productId'),
            'accnumber' => $request->input('accNumber'),
            'userid' => Auth::user()->name,
        ];
        $result = $this->callBillerAPI($payload);
        Log::debug('Response: '.print_r($result, true));
        if ($result == "error") {
            return "error";
        }
        return $result["transactionstatus"];
    }

    function callBillerAPI(array $payload) {
        $refId = bin2hex(openssl_random_pseudo_bytes(16));
        $userpin = 'jaT1spulsa123!';
        $signature = md5($payload['userid'] . $userpin . $refId);
        $payload['transactioncode'] = 'pasti-prabayar';
        $payload['referencecode'] = $refId;
        $payload['signature'] = $signature;
        $payload['userpin'] = $userpin;

        $PCU_URL = 'https://biller-api.sipintar.co.id:8288/api/pesonacitra1889';
        $response = Http::post($PCU_URL, $payload);
        if (!$response->successful()) {
            return "error";
        }

        return $response->json();
    }

    function doBulkTopUpPulsa(Request $request) {
        $file = $request->file('file');
        $fileName = 'TopUpPulsa_' . date('YmdHis') . '.csv';
        $newPath = storage_path('app/public/bulktopuppulsa/') . $fileName;
        $this->executeBulkTopUp($file, $newPath, Auth::user()->name);

        return $fileName;
    }

    function executeBulkTopUp($filename, $newFileName, $userId) {
        if (!file_exists($filename) || !is_readable($filename)){
            return false;
        }

        $header = null;
        $newDatas = array();
        if (($handle = fopen($filename, 'r')) !== false) {

            while (($row = fgetcsv($handle)) !== false) {
                if (!$header) {
                    $header = $row;
                    $header[] = 'response code';
                    $newDatas[] = $header;
                }
                else {
                    if (isset($row[2])) $productCode = $row[2] . $row[1];
                    else $productCode = $this->convertPhoneNumberToProductCode($row[0]) . $row[1]; 
                    $payload = [
                        'productcode' => $productCode,
                        'accnumber' => $row[0],
                        'userid' => $userId,
                    ];
                    $result = $this->callBillerAPI($payload);
                    if ($result == "error") 
                        $row[] = 'error';
                    else 
                        $row[] = $result["transactionstatus"];
                    $newDatas[] = $row;
                }
            }
            fclose($handle);
        }

        // Write the result
        if (($handle = fopen($newFileName, 'w')) !== false) {
            foreach ($newDatas as $newData) {
                fputcsv($handle, $newData, ',', chr(0));
            }
            fclose($handle);
        }

        return $newData;
    }

    function convertPhoneNumberToProductCode(string $phoneNumber): string {
        if (substr($phoneNumber, 0, 2) == '62') {
            $phoneNumber = str_replace('62','0',$phoneNumber);
        }

        if (in_array(substr($phoneNumber, 0, 4), $this->tselPrefix)) {
            return 'HTSEL';
        } else if (in_array(substr($phoneNumber, 0, 4), $this->isatPrefix)) {
            return 'HISAT';
        } else if (in_array(substr($phoneNumber, 0, 4), $this->xlPrefix)) {
            return 'HXL';
        } else if (in_array(substr($phoneNumber, 0, 4), $this->threePrefix)) {
            return 'HTHRE';
        } else if (in_array(substr($phoneNumber, 0, 4), $this->smrtPrefix)) {
            return 'HSMF';
        } else {
            return '';
        }
    }

    function getBulkReport($filename): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        return \response()->download(storage_path('app/public/bulktopuppulsa/'.$filename));
    }
}
