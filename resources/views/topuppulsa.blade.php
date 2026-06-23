@extends('layout.app')

@section('content')
    <div id="loading">
        <img id="loading-image" src="images/ajax-loader.gif" alt="Loading..." />
    </div>

    <div class="col-12 col-md-12 col-lg-9 col-xl-10 pl-lg-4">
        <div class="row">
            <div class="col-12 col-xl-12 d-flex">
                <div class="card flex-fill w-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Top Up Pulsa</h5>
                    </div>
                    <div class="card-body" align="right">
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group row">
                                    <label for="productId" class="col-sm-4 col-form-label">Product</label>
                                    <div class="col-sm-8">
                                        <select class="form-control pull-right" id="productId">
                                            @if(isset($product))
                                                <?php  $counter = 0; ?>
                                                @foreach($product as $data)
                                                    @if($counter === 0)
                                                        <option value="{{ $data->product_id }}">{{ $data->name }}</option>
                                                    @else
                                                        <option value="{{ $data->product_id }}">{{ $data->name }}</option>
                                                    @endif
                                                    <?php  $counter = $counter + 1; ?>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="accNumber" class="col-sm-4 col-form-label">Phone Number</label>
                                    <div class="col-sm-8" id="input-number">
                                        <input type="number" class="form-control pull-right" id="accNumber" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="accNumber" class="col-sm-4 col-form-label">Upload CSV File</label>
                                    <div class="col-sm-8" id="input-number">
                                        <input type="file" name="csvFile" id="csvFile" class="form-control">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 clearfix">
                                <button class="btn btn-primary" id="btnTopUp" name="btnTopUp">Top Up</button>
                                <button class="btn btn-info" id="btnTopUpFile" name="btnTopUpFile">Top Up with File</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-xl-12 d-flex">
                <div class="card flex-fill w-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Transaction</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="table-responsive">
                                <table id="tableView" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                                    <thead>
                                    <tr>
                                        <th style="text-align: center">Date Time</th>
                                        <th style="text-align: center">Trace Code</th>
                                        <th style="text-align: center">Client</th>
                                        <th style="text-align: center">Product</th>
                                        <th style="text-align: center">Trx. Code</th>
                                        <th style="text-align: center">Acc. Number</th>
                                        <th style="text-align: center">Status</th>

                                        <th style="text-align: center">Before Balance</th>
                                        <th style="text-align: center">Deduction</th>
                                        <th style="text-align: center">After Balance</th>

                                        <th style="text-align: center">Serial Number</th>

                                        <th style="text-align: center">Reference Code</th>
                                        <th style="text-align: center">Ref 1</th>
                                        <th style="text-align: center">Ref 2</th>
                                        <th style="text-align: center">Ref 3</th>

                                        <th style="text-align: center">Prepaid Price</th>

                                        <th style="text-align: center">Postpaid Nominal</th>
                                        <th style="text-align: center">Postpaid Admin Fee</th>
                                    </tr>
                                    </thead>
                                    <tbody style="font-size: 12px">
                                    </tbody>
                                    <tfoot>
                                    <tr>
                                        <th style="text-align: center">Date Time</th>
                                        <th style="text-align: center">Trace Code</th>
                                        <th style="text-align: center">Client</th>
                                        <th style="text-align: center">Product</th>
                                        <th style="text-align: center">Trx. Code</th>
                                        <th style="text-align: center">Acc. Number</th>
                                        <th style="text-align: center">Status</th>

                                        <th style="text-align: center">Before Balance</th>
                                        <th style="text-align: center">Deduction</th>
                                        <th style="text-align: center">After Balance</th>

                                        <th style="text-align: center">Serial Number</th>

                                        <th style="text-align: center">Reference Code</th>
                                        <th style="text-align: center">Ref 1</th>
                                        <th style="text-align: center">Ref 2</th>
                                        <th style="text-align: center">Ref 3</th>

                                        <th style="text-align: center">Prepaid Price</th>

                                        <th style="text-align: center">Postpaid Nominal</th>
                                        <th style="text-align: center">Postpaid Admin Fee</th>
                                    </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection()

@section('jscript')
    <script>
        $(document).ready(function () {
            $('#loading').hide()
            let tableView = $('#tableView').DataTable({
                    processing: true,
                    serverSide: true,
                    searching: false,
                    pageLength: 200,
                    lengthMenu: [[10, 25, 50, 100, 200], [10, 25, 50, 100, 200]],
                    ajax: "/tblTransaction?clientId=" + $('#clientId').val(),
                    columns: [
                        { data: 'trx_datetime', name: 'Date Time'},
                        { data: 'tracecode', name: 'Trace Code'},
                        { data: 'client_name', name: 'Client Name'},
                        { data: 'product_code', name: 'Product'},
                        { data: 'transaction_code', name: 'Trx. Code'},
                        { data: 'acc_number', name: 'Acc. Number'},
                        { data: 'status_name', name: 'Status'},
                        { data: 'before_balance', name: 'Before Balance'},
                        { data: 'deduction', name: 'Deduction'},
                        { data: 'after_balance', name: 'After Balance'},
                        { data: 'serial_number', name: 'Serial Number'},
                        { data: 'reference_code', name: 'Reference Code'},
                        { data: 'ref01', name: 'Ref 1'},
                        { data: 'ref02', name: 'Ref 2'},
                        { data: 'ref03', name: 'Ref 3'},
                        { data: 'prepaid_client_price', name: 'Prepaid Price'},
                        { data: 'postpaid_nominal', name: 'Postpaid Nominal'},
                        { data: 'postpaid_adminfee_total_to_enduser', name: 'Postpaid Admin Fee'},
                    ],
                    columnDefs: [
                        { "targets": [0, 1, 2, 4, 6], "className": "text-center"},
                        { "targets": [7, 8, 9, 15, 16, 17], "className": "text-right"}
                    ]
                }
            )

            $('#btnTopUp').on('click', function() {
                if (validateForm()) {   
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    })

                    let formData = new FormData()
                    formData.append('productId', $('#productId').val())
                    formData.append('accNumber', $('#accNumber').val())

                    $.ajax({
                        type: 'POST',
                        url: '/dotopuppulsa',
                        data: formData,
                        processData: false,
                        contentType: false,
                        beforeSend:function() {
                            $('#loading').show()
                        },
                        success: function(dataX) {
                            console.log(dataX)
                            let msg
                            if (dataX == '000') {
                                alert('SUCCESS')
                            } else {
                                switch (dataX) {
                                    case "002":
                                        msg = "TRANSAKSI PENDING"
                                        break
                                    case "200":
                                        msg = "GAGAL, PRODUK TIDAK TERSEDIA"
                                        break
                                    case "201":
                                        msg = "GAGAL (201)"
                                        break
                                    case "202":
                                        msg = "GAGAL, GANGGUAN SERVER"
                                        break
                                    case "203":
                                        msg = "GAGAL, SALDO HABIS"
                                        break;
                                    case "204":
                                        msg = "GAGAL, NOMOR TUJUAN TOP UP TIDAK VALID"
                                        break
                                    case "208":
                                        msg = "GAGAL, DUPLIKASI TRANSAKSI"
                                        break                                    
                                    case "233":
                                        msg = "GAGAL, GAGAL, NO TUJUAN TELAH MELAMPAUI BATAS BILL"
                                        break                                    
                                    case "234":
                                        msg = "GAGAL, TRANSAKSI DIGAGALKAN"
                                        break                                    
                                    case "500":
                                        msg = "NOMOR TUJUAN DALAM BLACKLIST"
                                        break       
                                    default:
                                        msg = dataX                             
                                }
                                alert('FAILED, '+ msg)
                            }
                            $('#loading').hide()
                            refreshTrxTable()
                        },
                        fail: function(){
                            alert('Failed to push client callback transaction with tracecode: ' + traceCode)
                            $('#loading').hide()
                            refreshTrxTable()
                        },
                        error: function(){
                            alert('Failed to push client callback transaction with tracecode: ' + traceCode)
                            $('#loading').hide()
                            refreshTrxTable()
                        }
                    })
                }
            })


            $('#btnTopUpFile').on('click', function() {
                if ($('#csvFile').get(0).files.length === 0) {
                    alert('Please upload the csv file.')
                    return false
                }

                const name = $('#csvFile').get(0).files[0].name
                const lastDot = name.lastIndexOf('.')
                const ext = name.substring(lastDot + 1)
                if (ext != 'csv' && ext != 'CSV') {
                    alert('The file must be CSV.')
                    return false
                }

                $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    })

                    let formData = new FormData()
                    formData.append('file', $('#csvFile').get(0).files[0])

                    $.ajax({
                        type: 'POST',
                        url: '/dobulktopuppulsa',
                        data: formData,
                        processData: false,
                        contentType: false,
                        beforeSend:function() {
                            $('#loading').show()
                        },
                        success: function(dataX) {
                            if (confirm("success, Click to download the result")) {
                                window.location.href = '/getbulkreport/' + dataX
                            }
                            $('#loading').hide()
                            refreshTrxTable()
                            
                        },
                        fail: function(){
                            alert('Failed')
                            $('#loading').hide()
                            refreshTrxTable()
                        },
                        error: function(){
                            alert('Failed')
                            $('#loading').hide()
                            refreshTrxTable()
                        }
                    })
            })

            function validateForm() {
                let p = $('#productId').val()
                let a = $('#accNumber').val()
                
                if (p == "") {
                    alert("Please choose the product")
                    return false
                } else if (a == "") {
                    alert("Please fill the Phone Number")
                    return false
                }
                return true;
            }

            function refreshTrxTable() {
                    tableView.ajax.url('/tblTransaction?clientId=' + $('#clientId').val()).load()
            }

        })
    </script>
@endsection

