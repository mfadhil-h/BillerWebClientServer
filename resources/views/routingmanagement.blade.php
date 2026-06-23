@extends('layout.app')

@section('content')
    <div class="col-12 col-md-12 col-lg-9 col-xl-10 pl-lg-4">
        <div class="row">
            <div class="col-12 col-xl-12 d-flex">
                <div class="card flex-fill w-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Find Client</h5>
                    </div>
                    <div class="card-body" align="right">
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group row">
                                    <label for="findClientId" class="col-sm-4 col-form-label">Client</label>
                                    <div class="col-sm-8">
                                        <select class="form-control pull-right" id="findClientId">
                                            @if(isset($dataClient))
                                                <?php
                                                    $counter = 0;
                                                ?>
                                                @foreach($dataClient as $data)
                                                    @if($counter === 0)
                                                        <option value="{{ $data->client_id }}" selected>{{ $data->client_name }}</option>
                                                    @else
                                                        <option value="{{ $data->client_id }}">{{ $data->client_name }}</option>
                                                    @endif

                                                    <?php
                                                        $counter = $counter + 1;
                                                    ?>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 clearfix">
                                <button type="submit" class="btn btn-info float-right" id="btnView"><i class="fa fa-search"></i> View</button>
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
                        <h5 class="card-title mb-0">Routing Table</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="table-responsive">
                                <table id="tableView" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                                    <thead>
                                    <tr>
                                        <th style="text-align: center">Client</th>
                                        <th style="text-align: center">Product Code</th>
                                        <th style="text-align: center">Product Name</th>
                                        <th style="text-align: center">Client Prepaid Price</th>
                                        <th style="text-align: center">End User Admin Fee</th>
                                        <th style="text-align: center">Client Allocation Admin Fee</th>
                                        <th style="text-align: center">Fee Other</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                    <tfoot>
                                    <tr>
                                        <th style="text-align: center">Client</th>
                                        <th style="text-align: center">Product Code</th>
                                        <th style="text-align: center">Product Name</th>
                                        <th style="text-align: center">Client Prepaid Price</th>
                                        <th style="text-align: center">End User Admin Fee</th>
                                        <th style="text-align: center">Client Allocation Admin Fee</th>
                                        <th style="text-align: center">Fee Other</th>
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
            // let tableView = $('#tableView').DataTable({
            //         processing: true,
            //         serverSide: true,
            //         searching: false,
            //         ajax: "/tblRoutingTable?clientId=" + $('#findClientId').val(),
            //         columns: [
            //             { data: 'action', name: 'Action'},
            //
            //             { data: 'route_id', name: 'Routing ID'},
            //             { data: 'client_name', name: 'Client'},
            //             { data: 'product_id', name: 'Product Code'},
            //             { data: 'product_name', name: 'Product Name'},
            //             { data: 'prepaid_price_for_client', name: 'Client Prepaid Price'},
            //             { data: 'postpaid_adminfee_total_to_enduser', name: 'End User Admin Fee'},
            //             { data: 'postpaid_adminfee_share_to_client', name: 'Client Allocation Admin Fee'},
            //             { data: 'fee_other_partner', name: 'Fee Other'},
            //
            //             { data: 'active01', name: '01. Active'},
            //             { data: '01_vendor_id', name: '01. Vendor ID'},
            //             { data: '01_vendor_name', name: '01. Vendor Name'},
            //             { data: '01_prepaid_cost_setup', name: '01. Prepaid Cost'},
            //             { data: '01_prepaid_margin_setup', name: '01. Prepaid Margin'},
            //             { data: '01_postpaid_adminfee_total_from_vendor', name: '01. Postpaid Admin Fee Total From Vendor'},
            //             { data: '01_postpaid_adminfee_share_from_vendor', name: '01. Postpaid Admin Fee Share From Vendor'},
            //             { data: '01_postpaid_margin', name: '01. Postpaid Margin'},
            //
            //             { data: 'active02', name: '02. Active'},
            //             { data: '02_vendor_id', name: '02. Vendor ID'},
            //             { data: '02_vendor_name', name: '02. Vendor Name'},
            //             { data: '02_prepaid_cost_setup', name: '02. Prepaid Cost'},
            //             { data: '02_prepaid_margin_setup', name: '02. Prepaid Margin'},
            //             { data: '02_postpaid_adminfee_total_from_vendor', name: '02. Postpaid Admin Fee Total From Vendor'},
            //             { data: '02_postpaid_adminfee_share_from_vendor', name: '02. Postpaid Admin Fee Share From Vendor'},
            //             { data: '02_postpaid_margin', name: '02. Postpaid Margin'},
            //
            //             { data: 'active03', name: '03. Active'},
            //             { data: '03_vendor_id', name: '03. Vendor ID'},
            //             { data: '03_vendor_name', name: '03. Vendor Name'},
            //             { data: '03_prepaid_cost_setup', name: '03. Prepaid Cost'},
            //             { data: '03_prepaid_margin_setup', name: '03. Prepaid Margin'},
            //             { data: '03_postpaid_adminfee_total_from_vendor', name: '03. Postpaid Admin Fee Total From Vendor'},
            //             { data: '03_postpaid_adminfee_share_from_vendor', name: '03. Postpaid Admin Fee Share From Vendor'},
            //             { data: '03_postpaid_margin', name: '03. Postpaid Margin'},
            //         ],
            //         columnDefs: [
            //             { "targets": [0, 9, 11, 17, 19, 25, 27], "className": "text-center"},
            //             { "targets": [4, 5, 6, 7, 8, 12, 13, 14, 15, 16, 20, 21, 22, 23, 24, 28, 29, 20, 31, 32], "className": "text-right"}
            //         ]
            //     }
            // )

            let tableView = $('#tableView').DataTable({
                    processing: true,
                    serverSide: true,
                    searching: false,
                    ajax: {
                        "url": "/tblRoutingTable",
                        "beforeSend": function(request) {
                            request.setRequestHeader("X-CSRF-TOKEN", $('meta[name="csrf-token"]').attr('content'));
                        },
                        "data": function (d) {
                            d.clientId = $('#findClientId').val()
                        },
                        "type": "POST"
                    },
                    columns: [
                        { data: 'client_name', name: 'Client'},
                        { data: 'product_id', name: 'Product Code'},
                        { data: 'product_name', name: 'Product Name'},
                        { data: 'prepaid_price_for_client', name: 'Client Prepaid Price'},
                        { data: 'postpaid_adminfee_total_to_enduser', name: 'End User Admin Fee'},
                        { data: 'postpaid_adminfee_share_to_client', name: 'Client Allocation Admin Fee'},
                        { data: 'fee_other_partner', name: 'Fee Other'},
                    ],
                    columnDefs: [
                        { "targets": [0, 1, 2, 3, 4, 5, 6], "className": "text-right"}
                    ]
                }
            )

            $('#btnView').on('click', function () {
                tableView.ajax.reload()

                //tableView.ajax.url('/tblRoutingTable?clientId=' + $('#findVendorId').val()).load()
                // $.ajax({
                //     "url": "/tblRoutingTable",
                //     "beforeSend": function(request) {
                //         request.setRequestHeader("X-CSRF-TOKEN", $('meta[name="csrf-token"]').attr('content'));
                //     },
                //     "data": { clientId: $('#findClientId').val()},
                //     "type": "POST"
                // }).done(function (result) {
                //     console.log(result)
                //     tableView.clear().draw()
                //     tableView.rows.add(result).draw()
                // }).fail(function (jqXHR, textStatus, errorThrown) {
                //     tableView.clear().draw()
                // })
            })

            $('#btnSaveNew').on('click', function (e) {
                e.preventDefault()

                let isOK = false
                if (newProductType.val().startsWith('PREPAID')) {
                    // Product prepaid
                    if (Number(newPrepaidClientPrice.val()) > 0) {
                        isOK = true
                    }
                } else {
                    if (Number(newPostpaidAdminFeeUser.val()) > 0 && Number(newPostpaidAdminFeeShareClient.val()) > 0) {
                        isOK = true
                    }
                }

                if (isOK === true) {
                    let btnSaveNew = $('#btnSaveNew')
                    btnSaveNew.attr('disabled', true)
                    btnSaveNew.html('<span class="spinner-grow spinner-grow-sm align-middle" role="status" aria-hidden="true"></span> Saving')

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    })

                    let formData = new FormData()
                    formData.append('clientId', newClientId.val())

                    let wholeProductId = newProductCode.val()
                    console.log(wholeProductId)
                    let splittedWholeProduct = wholeProductId.split('--')
                    formData.append('productId', splittedWholeProduct[0])

                    formData.append('prepaidPriceForClient', newPrepaidClientPrice.val())
                    formData.append('postpaidAdminFeeTotalEndUser', newPostpaidAdminFeeUser.val())
                    formData.append('postpaidAdminFeeShareClient', newPostpaidAdminFeeShareClient.val())
                    formData.append('otherFee', newOtherFee.val())

                    // Route I
                    let route01IsActive = newRouteOneIsActive.val()
                    let route01VendorId = newRouteOneVendorId.val()
                    let route01PrepaidCostSetup = '0'
                    let route01PrepaidMarginSetup = '0'
                    let route01PostpaidAdminFeeTotalFromVendor = '0'
                    let route01PostpaidAdminFeeShareFromVendor = '0'
                    let route01PostpaidMargin = '0'

                    if (route01IsActive === 'TRUE') {
                        route01PrepaidCostSetup = newRouteOnePrepaidCost.val()
                        route01PrepaidMarginSetup = newRouteOnePrepaidMargin.val()
                        route01PostpaidAdminFeeTotalFromVendor = newRouteOnePostpaidAdminFeeTotalFromVendor.val()
                        route01PostpaidAdminFeeShareFromVendor = newRouteOnePostpaidAdminFeeShareFromVendor.val()
                        route01PostpaidMargin = newRouteOnePostpaidMargin.val()
                    }

                    formData.append('01_isActive', route01IsActive)
                    formData.append('01_vendorId', route01VendorId)
                    formData.append('01_prepaidCostSetup', route01PrepaidCostSetup)
                    formData.append('01_prepaidMarginSetup', route01PrepaidMarginSetup)
                    formData.append('01_postpaidAdminFeeTotalFromVendor', route01PostpaidAdminFeeTotalFromVendor)
                    formData.append('01_postpaidAdminFeeShareFromVendor', route01PostpaidAdminFeeShareFromVendor)
                    formData.append('01_postpaidMargin', route01PostpaidMargin)

                    // Route 2
                    let route02IsActive = newRouteTwoIsActive.val()
                    let route02VendorId = newRouteTwoVendorId.val()
                    let route02PrepaidCostSetup = '0'
                    let route02PrepaidMarginSetup = '0'
                    let route02PostpaidAdminFeeTotalFromVendor = '0'
                    let route02PostpaidAdminFeeShareFromVendor = '0'
                    let route02PostpaidMargin = '0'

                    if (route02IsActive === 'TRUE') {
                        route02PrepaidCostSetup = newRouteTwoPrepaidCost.val()
                        route02PrepaidMarginSetup = newRouteTwoPrepaidMargin.val()
                        route02PostpaidAdminFeeTotalFromVendor = newRouteTwoPostpaidAdminFeeTotalFromVendor.val()
                        route02PostpaidAdminFeeShareFromVendor = newRouteTwoPostpaidAdminFeeShareFromVendor.val()
                        route02PostpaidMargin = newRouteTwoPostpaidMargin.val()
                    }

                    formData.append('02_isActive', route02IsActive)
                    formData.append('02_vendorId', route02VendorId)
                    formData.append('02_prepaidCostSetup', route02PrepaidCostSetup)
                    formData.append('02_prepaidMarginSetup', route02PrepaidMarginSetup)
                    formData.append('02_postpaidAdminFeeTotalFromVendor', route02PostpaidAdminFeeTotalFromVendor)
                    formData.append('02_postpaidAdminFeeShareFromVendor', route02PostpaidAdminFeeShareFromVendor)
                    formData.append('02_postpaidMargin', route02PostpaidMargin)

                    // Route III
                    let route03IsActive = newRouteThreeIsActive.val()
                    let route03VendorId = newRouteThreeVendorId.val()
                    let route03PrepaidCostSetup = '0'
                    let route03PrepaidMarginSetup = '0'
                    let route03PostpaidAdminFeeTotalFromVendor = '0'
                    let route03PostpaidAdminFeeShareFromVendor = '0'
                    let route03PostpaidMargin = '0'

                    if (route03IsActive === 'TRUE') {
                        route03PrepaidCostSetup = newRouteThreePrepaidCost.val()
                        route03PrepaidMarginSetup = newRouteThreePrepaidMargin.val()
                        route03PostpaidAdminFeeTotalFromVendor = newRouteThreePostpaidAdminFeeTotalFromVendor.val()
                        route03PostpaidAdminFeeShareFromVendor = newRouteThreePostpaidAdminFeeShareFromVendor.val()
                        route03PostpaidMargin = newRouteThreePostpaidMargin.val()
                    }

                    formData.append('03_isActive', route03IsActive)
                    formData.append('03_vendorId', route03VendorId)
                    formData.append('03_prepaidCostSetup', route03PrepaidCostSetup)
                    formData.append('03_prepaidMarginSetup', route03PrepaidMarginSetup)
                    formData.append('03_postpaidAdminFeeTotalFromVendor', route03PostpaidAdminFeeTotalFromVendor)
                    formData.append('03_postpaidAdminFeeShareFromVendor', route03PostpaidAdminFeeShareFromVendor)
                    formData.append('03_postpaidMargin', route03PostpaidMargin)

                    $.ajax({
                        type: 'POST',
                        url: '/dosavenewroutingtable',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(dataX) {
                            console.log(dataX)
                            if (dataX === '0') {
                                alert('Data is saved.')
                            } else {
                                alert('Failed to save the data.')
                            }

                            btnSaveNew.attr('disabled', false)
                            btnSaveNew.html('Save')

                            tableView.ajax.reload(null, false)

                            // Reset and hit window
                            btnCancelNew.click()
                        },
                        fail: function(){
                            btnSaveNew.attr('disabled', false)
                            btnSaveNew.html('Save')

                            alert('Failed to save the data.')

                            // Reset and hit window
                            btnCancelNew.click()
                        },
                        error: function(){
                            btnSaveNew.attr('disabled', false)
                            btnSaveNew.html('Save')

                            alert('Failed to save the data.')

                            // Reset and hit window
                            btnCancelNew.click()
                        }
                    })
                } else {
                    alert('Data is not configured correctly. Please check before saving.')
                }
            })

            $('#btnSaveEdit').on('click', function (e) {
                e.preventDefault()

                let btnSaveEdit = $('#btnSaveEdit')
                btnSaveEdit.attr('disabled', true)
                btnSaveEdit.html('<span class="spinner-grow spinner-grow-sm align-middle" role="status" aria-hidden="true"></span> Updating')

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                })

                let formData = new FormData()
                formData.append('origRoutingId', editOrigRoutingId.val())
                formData.append('clientId', editClientId.val())

                formData.append('productId', editProductCode.val())

                formData.append('prepaidPriceForClient', editPrepaidClientPrice.val())
                formData.append('postpaidAdminFeeTotalEndUser', editPostpaidAdminFeeEndUser.val())
                formData.append('postpaidAdminFeeShareClient', editPostpaidAdminFeeShareClient.val())
                formData.append('otherFee', editOtherFee.val())

                // Route I
                let route01IsActive = editRouteOneIsActive.val()
                let route01VendorId = editRouteOneVendorId.val()
                let route01PrepaidCostSetup = '0'
                let route01PrepaidMarginSetup = '0'
                let route01PostpaidAdminFeeTotalFromVendor = '0'
                let route01PostpaidAdminFeeShareFromVendor = '0'
                let route01PostpaidMargin = '0'

                if (route01IsActive === 'TRUE') {
                    route01PrepaidCostSetup = editRouteOnePrepaidCost.val()
                    route01PrepaidMarginSetup = editRouteOnePrepaidMargin.val()
                    route01PostpaidAdminFeeTotalFromVendor = editRouteOnePostpaidAdminFeeTotalFromVendor.val()
                    route01PostpaidAdminFeeShareFromVendor = editRouteOnePostpaidAdminFeeShareFromVendor.val()
                    route01PostpaidMargin = editRouteOnePostpaidMargin.val()
                }

                formData.append('01_isActive', route01IsActive)
                formData.append('01_vendorId', route01VendorId)
                formData.append('01_prepaidCostSetup', route01PrepaidCostSetup)
                formData.append('01_prepaidMarginSetup', route01PrepaidMarginSetup)
                formData.append('01_postpaidAdminFeeTotalFromVendor', route01PostpaidAdminFeeTotalFromVendor)
                formData.append('01_postpaidAdminFeeShareFromVendor', route01PostpaidAdminFeeShareFromVendor)
                formData.append('01_postpaidMargin', route01PostpaidMargin)

                // Route 2
                let route02IsActive = editRouteTwoIsActive.val()
                let route02VendorId = editRouteTwoVendorId.val()
                let route02PrepaidCostSetup = '0'
                let route02PrepaidMarginSetup = '0'
                let route02PostpaidAdminFeeTotalFromVendor = '0'
                let route02PostpaidAdminFeeShareFromVendor = '0'
                let route02PostpaidMargin = '0'

                if (route02IsActive === 'TRUE') {
                    route02PrepaidCostSetup = editRouteTwoPrepaidCost.val()
                    route02PrepaidMarginSetup = editRouteTwoPrepaidMargin.val()
                    route02PostpaidAdminFeeTotalFromVendor = editRouteTwoPostpaidAdminFeeTotalFromVendor.val()
                    route02PostpaidAdminFeeShareFromVendor = editRouteTwoPostpaidAdminFeeShareFromVendor.val()
                    route02PostpaidMargin = editRouteTwoPostpaidMargin.val()
                }

                formData.append('02_isActive', route02IsActive)
                formData.append('02_vendorId', route02VendorId)
                formData.append('02_prepaidCostSetup', route02PrepaidCostSetup)
                formData.append('02_prepaidMarginSetup', route02PrepaidMarginSetup)
                formData.append('02_postpaidAdminFeeTotalFromVendor', route02PostpaidAdminFeeTotalFromVendor)
                formData.append('02_postpaidAdminFeeShareFromVendor', route02PostpaidAdminFeeShareFromVendor)
                formData.append('02_postpaidMargin', route02PostpaidMargin)

                // Route III
                let route03IsActive = editRouteThreeIsActive.val()
                let route03VendorId = editRouteThreeVendorId.val()
                let route03PrepaidCostSetup = '0'
                let route03PrepaidMarginSetup = '0'
                let route03PostpaidAdminFeeTotalFromVendor = '0'
                let route03PostpaidAdminFeeShareFromVendor = '0'
                let route03PostpaidMargin = '0'

                if (route03IsActive === 'TRUE') {
                    route03PrepaidCostSetup = editRouteThreePrepaidCost.val()
                    route03PrepaidMarginSetup = editRouteThreePrepaidMargin.val()
                    route03PostpaidAdminFeeTotalFromVendor = editRouteThreePostpaidAdminFeeTotalFromVendor.val()
                    route03PostpaidAdminFeeShareFromVendor = editRouteThreePostpaidAdminFeeShareFromVendor.val()
                    route03PostpaidMargin = editRouteThreePostpaidMargin.val()
                }

                formData.append('03_isActive', route03IsActive)
                formData.append('03_vendorId', route03VendorId)
                formData.append('03_prepaidCostSetup', route03PrepaidCostSetup)
                formData.append('03_prepaidMarginSetup', route03PrepaidMarginSetup)
                formData.append('03_postpaidAdminFeeTotalFromVendor', route03PostpaidAdminFeeTotalFromVendor)
                formData.append('03_postpaidAdminFeeShareFromVendor', route03PostpaidAdminFeeShareFromVendor)
                formData.append('03_postpaidMargin', route03PostpaidMargin)

                let divEdit = $('#divEdit')
                divEdit.collapse('hide')
                divEdit.collapse({"toggle": false})

                $.ajax({
                    type: 'POST',
                    url: '/dosaveeditroutingtable',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(dataX) {
                        console.log(dataX)
                        if (dataX === '0') {
                            alert('Data is updated.')
                        } else {
                            alert('Failed to update the data.')
                        }

                        btnSaveEdit.attr('disabled', false)
                        btnSaveEdit.html('Update')

                        tableView.ajax.reload(null, false)
                    },
                    fail: function(){
                        btnSaveEdit.attr('disabled', false)
                        btnSaveEdit.html('Update')

                        alert('Failed to save the data.')
                    },
                    error: function(){
                        btnSaveEdit.attr('disabled', false)
                        btnSaveEdit.html('Update')

                        alert('Failed to save the data.')
                    }
                })
            })

            $('#btnConfirmDelete').on('click', function (e) {
                e.preventDefault()

                let btnConfirmDel = $('#btnConfirmDelete')
                btnConfirmDel.attr('disabled', true)
                btnConfirmDel.html('<span class="spinner-grow spinner-grow-sm align-middle" role="status" aria-hidden="true"></span> Deleting')

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                })

                let formData = new FormData()
                formData.append('routingId', delRoutingId.val())

                resetDelFields()
                let divDelete = $('#divDelete')
                divDelete.collapse('hide')
                divDelete.collapse({"toggle": false})

                $.ajax({
                    type: 'POST',
                    url: '/dodeleteroutingtable',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(dataX) {
                        console.log(dataX)
                        if (dataX === '0') {
                            alert('Data is deleted.')
                        } else {
                            alert('Failed to delete the data.')
                        }

                        btnConfirmDel.attr('disabled', false)
                        btnConfirmDel.html('Delete')

                        tableView.ajax.reload(null, false)
                    },
                    fail: function(){
                        btnConfirmDel.attr('disabled', false)
                        btnConfirmDel.html('Delete')

                        alert('Failed to delete the data.')
                    },
                    error: function(){
                        btnConfirmDel.attr('disabled', false)
                        btnConfirmDel.html('Delete')

                        alert('Failed to delete the data.')
                    }
                })
            })
        })

        let findClientId = $('#findClientId')

        let newDivPrepaid = $('#divPrepaid')
        let newDivPostpaid = $('#divPostpaid')

        let divNew = $('#divNew')
        let btnNew = $('#btnNew')
        let btnCancelNew = $('#btnCancelSaveNew')

        let newClientId = $('#newClientID')
        let newClientName = $('#newClientName')
        let newProductCode = $('#newProductCode')
        let newProductType = $('#newProductType')

        let newPrepaidClientPrice = $('#newPrepaidClientPrice')
        let newPostpaidAdminFeeUser = $('#newPostpaidAdminFeeEndUser')
        let newPostpaidAdminFeeShareClient = $('#newPostpaidAdminFeeShareClient')
        let newOtherFee = $('#newOtherFee')

        let newRouteOneIsActive = $('#newRouteOneIsActive')
        let newRouteOneVendorId = $('#newRouteOneVendorID')
        let newRouteOneVendorProductCode = $('#newRouteOneVendorProductCode')
        let newRouteOnePrepaidCost = $('#newRouteOnePrepaidCostSetup')
        let newRouteOnePrepaidMargin = $('#newRouteOnePrepaidMarginSetup')
        let newRouteOnePostpaidAdminFeeTotalFromVendor = $('#newRouteOnePostpaidAdminFeeTotalVendor')
        let newRouteOnePostpaidAdminFeeShareFromVendor = $('#newRouteOnePostpaidAdminFeeShareVendor')
        let newRouteOnePostpaidMargin = $('#newRouteOnePostpaidMargin')

        let newRouteTwoIsActive = $('#newRouteTwoIsActive')
        let newRouteTwoVendorId = $('#newRouteTwoVendorID')
        let newRouteTwoVendorProductCode = $('#newRouteTwoVendorProductCode')
        let newRouteTwoPrepaidCost = $('#newRouteTwoPrepaidCostSetup')
        let newRouteTwoPrepaidMargin = $('#newRouteTwoPrepaidMarginSetup')
        let newRouteTwoPostpaidAdminFeeTotalFromVendor = $('#newRouteTwoPostpaidAdminFeeTotalVendor')
        let newRouteTwoPostpaidAdminFeeShareFromVendor = $('#newRouteTwoPostpaidAdminFeeShareVendor')
        let newRouteTwoPostpaidMargin = $('#newRouteTwoPostpaidMargin')

        let newRouteThreeIsActive = $('#newRouteThreeIsActive')
        let newRouteThreeVendorId = $('#newRouteThreeVendorID')
        let newRouteThreeVendorProductCode = $('#newRouteThreeVendorProductCode')
        let newRouteThreePrepaidCost = $('#newRouteThreePrepaidCostSetup')
        let newRouteThreePrepaidMargin = $('#newRouteThreePrepaidMarginSetup')
        let newRouteThreePostpaidAdminFeeTotalFromVendor = $('#newRouteThreePostpaidAdminFeeTotalVendor')
        let newRouteThreePostpaidAdminFeeShareFromVendor = $('#newRouteThreePostpaidAdminFeeShareVendor')
        let newRouteThreePostpaidMargin = $('#newRouteThreePostpaidMargin')

        // Matching in select2
        function matchCustom(params, data) {
            // If there are no search terms, return all of the data
            if ($.trim(params.term) === '') {
                return data;
            }

            // Do not display the item if there is no 'text' property
            if (typeof data.text === 'undefined') {
                return null;
            }

            // `params.term` should be the term that is used for searching
            // `data.text` is the text that is displayed for the data object
            if (data.text.indexOf(params.term) > -1) {
                let modifiedData = $.extend({}, data, true);
                modifiedData.text += ' (matched)';

                // You can return modified objects from here
                // This includes matching the `children` how you want in nested data sets
                return modifiedData;
            }

            // Return `null` if the term should not be displayed
            return null;
        }

        newProductCode.select2({
            matcher: matchCustom
        });

        // If newProductCode is selected -> change the newProductType content
        newProductCode.on('select2:select', function(e) {
            let theVal = e.params.data.id

            let splittedVal = theVal.split('--')

            newProductType.val(splittedVal[1])
            newProductType.trigger('change')
        })

        // If newProductType is change, defined prepaid or postpaid div will be shown
        newProductType.on('change', function () {
            if (newProductType.val().startsWith('POSTPAID')) {
                newDivPrepaid.hide()

                // clean fields div prepaid
                newPrepaidClientPrice.val('0')

                newDivPostpaid.show()
            } else {
                newDivPrepaid.show()
                newDivPostpaid.hide()

                // clean fields div postpaid
                newPostpaidAdminFeeUser.val('0')
                newPostpaidAdminFeeShareClient.val('0')
            }
        })

        // Hide div new
        divNew.hide()

        // Show div new
        btnNew.on('click', function() {
            resetNewFields()

            resetEditFields()
            hideEditDiv()

            resetDelFields()
            hideDeleteDiv()

            divNew.toggle(500)
        })

        btnCancelNew.on('click', function () {
            resetNewFields();
            divNew.toggle(500)
        })

        function resetNewFields() {
            // Initial newProductType based on selected newProductCode
            let theData = newProductCode.select2('data')[0].id
            let splittedVal = theData.split('--')
            newProductType.val(splittedVal[1])
            newProductType.change()

            newClientId.val(findClientId.val())
            newClientName.val($('#findClientId option:selected').text())

            newPrepaidClientPrice.val('0')
            newPostpaidAdminFeeUser.val('0')
            newPostpaidAdminFeeShareClient.val('0')
            newOtherFee.val('0')

            newRouteOneIsActive.val('FALSE')
            newRouteOneIsActive.change()

            newRouteTwoIsActive.val('FALSE')
            newRouteTwoIsActive.change()

            newRouteThreeIsActive.val('FALSE')
            newRouteThreeIsActive.change()
        }

        // newRouteActiveI change
        newRouteOneIsActive.on('change', function() {
            newRouteOneVendorId.change()

            calculateMargin()
        })

        // newRouteVendorI change
        newRouteOneVendorId.on('change', function() {
            if (newRouteOneIsActive.val() === 'TRUE') {
                console.log('Route I vendor ID changed')

                getVendorProductMappingDetail('NEW', newRouteOneVendorId.val(), newRouteOneVendorProductCode, newRouteOnePrepaidCost, newRouteOnePrepaidMargin,
                newRouteOnePostpaidAdminFeeTotalFromVendor, newRouteOnePostpaidAdminFeeShareFromVendor, newRouteOnePostpaidMargin)
            } else {
                resetDetailRoute(newRouteOneVendorProductCode, newRouteOnePrepaidCost, newRouteOnePrepaidMargin, newRouteOnePostpaidAdminFeeTotalFromVendor,
                newRouteOnePostpaidAdminFeeShareFromVendor, newRouteOnePostpaidMargin)
            }

            calculateMargin()
        })

        // newRouteActiveII change
        newRouteTwoIsActive.on('change', function() {
            newRouteTwoVendorId.change()

            calculateMargin()
        })

        // newRouteVendorII change
        newRouteTwoVendorId.on('change', function() {
            if (newRouteTwoIsActive.val() === 'TRUE') {
                console.log('Route II vendor ID changed')

                getVendorProductMappingDetail('NEW', newRouteTwoVendorId.val(), newRouteTwoVendorProductCode, newRouteTwoPrepaidCost, newRouteTwoPrepaidMargin,
                    newRouteTwoPostpaidAdminFeeTotalFromVendor, newRouteTwoPostpaidAdminFeeShareFromVendor, newRouteTwoPostpaidMargin)
            } else {
                resetDetailRoute(newRouteTwoVendorProductCode, newRouteTwoPrepaidCost, newRouteTwoPrepaidMargin, newRouteTwoPostpaidAdminFeeTotalFromVendor,
                    newRouteTwoPostpaidAdminFeeShareFromVendor, newRouteTwoPostpaidMargin)
            }

            calculateMargin()
        })

        // newRouteActiveIII change
        newRouteThreeIsActive.on('change', function() {
            newRouteThreeVendorId.change()

            calculateMargin()
        })

        // newRouteVendorIII change
        newRouteThreeVendorId.on('change', function() {
            if (newRouteThreeIsActive.val() === 'TRUE') {
                console.log('Route III vendor ID changed')

                getVendorProductMappingDetail('NEW', newRouteThreeVendorId.val(), newRouteThreeVendorProductCode, newRouteThreePrepaidCost, newRouteThreePrepaidMargin,
                    newRouteThreePostpaidAdminFeeTotalFromVendor, newRouteThreePostpaidAdminFeeShareFromVendor, newRouteThreePostpaidMargin)
            } else {
                resetDetailRoute(newRouteThreeVendorProductCode, newRouteThreePrepaidCost, newRouteThreePrepaidMargin, newRouteThreePostpaidAdminFeeTotalFromVendor,
                    newRouteThreePostpaidAdminFeeShareFromVendor, newRouteThreePostpaidMargin)
            }

            calculateMargin()
        })

        function calculateMargin() {
            newRouteOnePrepaidMargin.val(Number(newPrepaidClientPrice.val()) - Number(newRouteOnePrepaidCost.val()))
            newRouteTwoPrepaidMargin.val(Number(newPrepaidClientPrice.val()) - Number(newRouteTwoPrepaidCost.val()))
            newRouteThreePrepaidMargin.val(Number(newPrepaidClientPrice.val()) - Number(newRouteThreePrepaidCost.val()))

            newRouteOnePostpaidMargin.val((Number(newPostpaidAdminFeeUser.val()) - Number(newRouteOnePostpaidAdminFeeTotalFromVendor.val())) +
                (Number(newRouteOnePostpaidAdminFeeShareFromVendor.val()) - Number(newPostpaidAdminFeeShareClient.val())) -
                Number(newOtherFee.val()))
            newRouteTwoPostpaidMargin.val((Number(newPostpaidAdminFeeUser.val()) - Number(newRouteTwoPostpaidAdminFeeTotalFromVendor.val())) +
                (Number(newRouteTwoPostpaidAdminFeeShareFromVendor.val()) - Number(newPostpaidAdminFeeShareClient.val())) -
                Number(newOtherFee.val()))
            newRouteThreePostpaidMargin.val((Number(newPostpaidAdminFeeUser.val()) - Number(newRouteThreePostpaidAdminFeeTotalFromVendor.val())) +
                (Number(newRouteThreePostpaidAdminFeeShareFromVendor.val()) - Number(newPostpaidAdminFeeShareClient.val())) -
                Number(newOtherFee.val()))
        }

        newPrepaidClientPrice.on('input', function() {
            calculateMargin()
        })

        newPostpaidAdminFeeUser.on('input', function() {
            calculateMargin()
        })

        newPostpaidAdminFeeShareClient.on('input', function () {
            calculateMargin()
        })

        newOtherFee.on('input', function() {
            calculateMargin()
        })

        newProductCode.on('change', function() {
            newRouteOneVendorId.change()
            newRouteTwoVendorId.change()
            newRouteThreeVendorId.change()

            calculateMargin()
        })

        // Edit -
        let divEdit = $('#divEdit')

        let editOrigRoutingId = $('#editOrigRoutingId')

        let editDivPrepaid = $('#divEditPrepaid')
        let editDivPostpaid = $('#divEditPostpaid')
        let editProductCode = $("#editProductCode")
        let editProductType = $('#editProductType')
        let editClientId = $('#editClientID')
        let editClientName = $('#editClientName')

        let editPrepaidClientPrice = $('#editPrepaidClientPrice')
        let editPostpaidAdminFeeEndUser = $('#editPostpaidAdminFeeEndUser')
        let editPostpaidAdminFeeShareClient = $('#editPostpaidAdminFeeShareClient')
        let editOtherFee = $('#editOtherFee')

        let editRouteOneIsActive = $('#editRouteOneIsActive')
        let editRouteOneVendorId = $('#editRouteOneVendorID')
        let editRouteOneVendorProductCode = $('#editRouteOneVendorProductCode')
        let editRouteOnePrepaidCost = $('#editRouteOnePrepaidCostSetup')
        let editRouteOnePrepaidMargin = $('#editRouteOnePrepaidMarginSetup')
        let editRouteOnePostpaidAdminFeeTotalFromVendor = $('#editRouteOnePostpaidAdminFeeTotalVendor')
        let editRouteOnePostpaidAdminFeeShareFromVendor = $('#editRouteOnePostpaidAdminFeeShareVendor')
        let editRouteOnePostpaidMargin = $('#editRouteOnePostpaidMargin')

        let editRouteTwoIsActive = $('#editRouteTwoIsActive')
        let editRouteTwoVendorId = $('#editRouteTwoVendorID')
        let editRouteTwoVendorProductCode = $('#editRouteTwoVendorProductCode')
        let editRouteTwoPrepaidCost = $('#editRouteTwoPrepaidCostSetup')
        let editRouteTwoPrepaidMargin = $('#editRouteTwoPrepaidMarginSetup')
        let editRouteTwoPostpaidAdminFeeTotalFromVendor = $('#editRouteTwoPostpaidAdminFeeTotalVendor')
        let editRouteTwoPostpaidAdminFeeShareFromVendor = $('#editRouteTwoPostpaidAdminFeeShareVendor')
        let editRouteTwoPostpaidMargin = $('#editRouteTwoPostpaidMargin')

        let editRouteThreeIsActive = $('#editRouteThreeIsActive')
        let editRouteThreeVendorId = $('#editRouteThreeVendorID')
        let editRouteThreeVendorProductCode = $('#editRouteThreeVendorProductCode')
        let editRouteThreePrepaidCost = $('#editRouteThreePrepaidCostSetup')
        let editRouteThreePrepaidMargin = $('#editRouteThreePrepaidMarginSetup')
        let editRouteThreePostpaidAdminFeeTotalFromVendor = $('#editRouteThreePostpaidAdminFeeTotalVendor')
        let editRouteThreePostpaidAdminFeeShareFromVendor = $('#editRouteThreePostpaidAdminFeeShareVendor')
        let editRouteThreePostpaidMargin = $('#editRouteThreePostpaidMargin')

        // editProductCode.select2({
        //     matcher: matchCustom
        // });
        //
        // // If editProductCode is selected -> change the newProductType content
        // editProductCode.on('select2:select', function(e) {
        //     let theVal = e.params.data.id
        //
        //     let splittedVal = theVal.split('--')
        //
        //     editProductType.val(splittedVal[1])
        //     editProductType.trigger('change')
        // })

        // If editProductType is change, defined prepaid or postpaid div will be shown
        editProductType.on('change', function () {
            showHidePrice()
        })

        function showHidePrice(){
            if (editProductType.val().startsWith('POSTPAID')) {
                editDivPrepaid.hide()

                // clear prepaid fields
                editPrepaidClientPrice.val('0')

                editDivPostpaid.show()
            } else {
                editDivPrepaid.show()
                editDivPostpaid.hide()

                // clear postpaid fields
                editPostpaidAdminFeeEndUser.val('0')
                editPostpaidAdminFeeShareClient.val('0')
            }
        }

        function resetEditFields() {
            // Initial newProductType based on selected newProductCode
            //let theData = editProductCode.select2('data')[0].id
            //let splittedVal = theData.split('--')
            editProductType.val('PREPAID')
            editProductType.change()

            editClientId.val(findClientId.val())
            editClientName.val($('#findClientId option:selected').text())

            editPrepaidClientPrice.val('0')
            editPostpaidAdminFeeEndUser.val('0')
            editPostpaidAdminFeeShareClient.val('0')
            editOtherFee.val('0')

            editRouteOneIsActive.val('FALSE')
            editRouteOneIsActive.change()

            editRouteTwoIsActive.val('FALSE')
            editRouteTwoIsActive.change()

            editRouteThreeIsActive.val('FALSE')
            editRouteThreeIsActive.change()
        }

        function hideEditDiv() {
            divEdit.collapse('hide')
            divEdit.collapse({"toggle": false})
        }

        divEdit.on('show.bs.collapse', function (e) {
            let eventTarget = e.target.id
            if (eventTarget !== 'collapseEditRouteOne' && eventTarget !== 'collapseEditRouteTwo' && eventTarget !== 'collapseEditRouteThree') {
                divNew.hide()

                resetEditFields()
            }
        }).on('shown.bs.collapse', function(e) {
            let eventTarget = e.target.id
            if (eventTarget !== 'collapseEditRouteOne' && eventTarget !== 'collapseEditRouteTwo' && eventTarget !== 'collapseEditRouteThree') {
                $("html, body").animate({ scrollTop: 0 }, 300)
            }
        })

        function calculateMarginEdit() {
            editRouteOnePrepaidMargin.val(Number(editPrepaidClientPrice.val()) - Number(editRouteOnePrepaidCost.val()))
            editRouteTwoPrepaidMargin.val(Number(editPrepaidClientPrice.val()) - Number(editRouteTwoPrepaidCost.val()))
            editRouteThreePrepaidMargin.val(Number(editPrepaidClientPrice.val()) - Number(editRouteThreePrepaidCost.val()))

            editRouteOnePostpaidMargin.val((Number(editPostpaidAdminFeeEndUser.val()) - Number(editRouteOnePostpaidAdminFeeTotalFromVendor.val())) +
                (Number(editRouteOnePostpaidAdminFeeShareFromVendor.val()) - Number(editPostpaidAdminFeeShareClient.val())) -
                Number(editOtherFee.val()))
            editRouteTwoPostpaidMargin.val((Number(editPostpaidAdminFeeEndUser.val()) - Number(editRouteTwoPostpaidAdminFeeTotalFromVendor.val())) +
                (Number(editRouteTwoPostpaidAdminFeeShareFromVendor.val()) - Number(editPostpaidAdminFeeShareClient.val())) -
                Number(editOtherFee.val()))
            editRouteThreePostpaidMargin.val((Number(editPostpaidAdminFeeEndUser.val()) - Number(editRouteThreePostpaidAdminFeeTotalFromVendor.val())) +
                (Number(editRouteThreePostpaidAdminFeeShareFromVendor.val()) - Number(editPostpaidAdminFeeShareClient.val())) -
                Number(editOtherFee.val()))
        }

        editPrepaidClientPrice.on('input', function() {
            calculateMarginEdit()
        })

        editPostpaidAdminFeeEndUser.on('input', function() {
            calculateMarginEdit()
        })

        editPostpaidAdminFeeShareClient.on('input', function() {
            calculateMarginEdit()
        })

        function getVendorProductMappingDetail(newOrEdit, vendorId, compVendorProductCode, compPrepaidCost, compPrepaidMargin, compPostpaidAdminFeeTotalFromVendor,
        compPostpaidAdminFeeShareFromVendor, compPostpaidMargin) {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })

            let wholeProductCode = ''

            if (newOrEdit === 'NEW') {
                console.log('This is NEW')
                wholeProductCode = newProductCode.val()
            } else {
                console.log('This is EDIT')
                wholeProductCode = editProductCode.val()
            }

            // split by --
            let splittedWholeCode = wholeProductCode.split("--")
            let thePastiProductCode = splittedWholeCode[0]
            console.log('ppC: ' + thePastiProductCode)

            let formData = new FormData()
            formData.append('vendorId', vendorId)
            formData.append('pastiProductCode', thePastiProductCode)
            console.log(vendorId + '-' + thePastiProductCode)

            $.ajax({
                type: 'POST',
                url: '/getVendorProductMapping',
                data: formData,
                processData: false,
                contentType: false,
                success: function(dataX) {
                    if (dataX.length > 0) {
                        let jsonData = JSON.parse(dataX)
                        console.log(jsonData)

                        if (typeof jsonData[0] != 'undefined') {
                            compVendorProductCode.val(jsonData[0]['vendor_product_code'])
                            compPrepaidCost.val(jsonData[0]['vendor_prepaid_price'])
                            compPostpaidMargin.val(Number(editPrepaidClientPrice.val()) - Number(compPrepaidCost.val()))

                            compPostpaidAdminFeeTotalFromVendor.val(jsonData[0]['vendor_total_postpaid_adminfee'])
                            compPostpaidAdminFeeShareFromVendor.val(jsonData[0]['vendor_shared_postpaid_adminfee'])
                            compPostpaidMargin.val((Number(editPostpaidAdminFeeEndUser.val()) - Number(compPostpaidAdminFeeTotalFromVendor.val())) +
                                (Number(compPostpaidAdminFeeShareFromVendor.val()) - Number(editPostpaidAdminFeeShareClient.val())) -
                                Number(editOtherFee.val()))
                        } else {
                            compVendorProductCode.val('')
                            compPrepaidCost.val('0')
                            compPostpaidMargin.val(Number(editPrepaidClientPrice.val()) - Number(compPrepaidCost.val()))

                            compPostpaidAdminFeeTotalFromVendor.val('0')
                            compPostpaidAdminFeeShareFromVendor.val('0')
                            compPostpaidMargin.val((Number(editPostpaidAdminFeeEndUser.val()) - Number(compPostpaidAdminFeeTotalFromVendor.val())) +
                                (Number(compPostpaidAdminFeeShareFromVendor.val()) - Number(editPostpaidAdminFeeShareClient.val())) -
                                Number(editOtherFee.val()))
                        }
                    }
                },
                fail: function(){
                    compPrepaidCost.val('0')
                    compPrepaidMargin.val('0')
                    compPostpaidAdminFeeTotalFromVendor.val('0')
                    compPostpaidAdminFeeShareFromVendor.val('0')
                    compPostpaidMargin.val('0')
                    console.log('fail bro')
                },
                error: function(){
                    compPrepaidCost.val('0')
                    compPrepaidMargin.val('0')
                    compPostpaidAdminFeeTotalFromVendor.val('0')
                    compPostpaidAdminFeeShareFromVendor.val('0')
                    compPostpaidMargin.val('0')
                    console.log('error bro')
                }
            })
            showHidePrice()
        }

        function resetDetailRoute(compVendorProductCode, compPrepaidCost, compPrepaidMargin, compPostpaidAdminFeeTotalFromVendor,
                                  compPostpaidAdminFeeShareFromVendor, compPostpaidMargin) {
            compVendorProductCode.val('')
            compPrepaidCost.val('0')
            compPrepaidMargin.val('0')

            compPostpaidAdminFeeTotalFromVendor.val('0')
            compPostpaidAdminFeeShareFromVendor.val('0')
            compPostpaidMargin.val('0')
        }

        // Route One Change
        editRouteOneIsActive.on('change', function() {
            if (editRouteOneIsActive.val() === 'TRUE') {
                getVendorProductMappingDetail('EDIT', editRouteOneVendorId.val(), editRouteOneVendorProductCode, editRouteOnePrepaidCost,
                    editRouteOnePrepaidMargin, editRouteOnePostpaidAdminFeeTotalFromVendor, editRouteOnePostpaidAdminFeeShareFromVendor,
                    editRouteOnePostpaidMargin)
            } else {
                resetDetailRoute(editRouteOneVendorProductCode, editRouteOnePrepaidCost, editRouteOnePrepaidMargin, editRouteOnePostpaidAdminFeeTotalFromVendor,
                editRouteOnePostpaidAdminFeeShareFromVendor, editRouteOnePostpaidMargin)
            }

            calculateMarginEdit()
        })

        editRouteOneVendorId.on('change', function() {
            if (editRouteOneIsActive.val() === 'TRUE') {
                getVendorProductMappingDetail('EDIT', editRouteOneVendorId.val(), editRouteOneVendorProductCode, editRouteOnePrepaidCost,
                    editRouteOnePrepaidMargin, editRouteOnePostpaidAdminFeeTotalFromVendor, editRouteOnePostpaidAdminFeeShareFromVendor,
                    editRouteOnePostpaidMargin)
            } else {
                resetDetailRoute(editRouteOneVendorProductCode, editRouteOnePrepaidCost, editRouteOnePrepaidMargin, editRouteOnePostpaidAdminFeeTotalFromVendor,
                    editRouteOnePostpaidAdminFeeShareFromVendor, editRouteOnePostpaidMargin)
            }

            calculateMarginEdit()
        })

        // Route Two Change
        editRouteTwoIsActive.on('change', function() {
            if (editRouteTwoIsActive.val() === 'TRUE') {
                getVendorProductMappingDetail('EDIT', editRouteTwoVendorId.val(), editRouteTwoVendorProductCode, editRouteTwoPrepaidCost,
                    editRouteTwoPrepaidMargin, editRouteTwoPostpaidAdminFeeTotalFromVendor, editRouteTwoPostpaidAdminFeeShareFromVendor,
                    editRouteTwoPostpaidMargin)
            } else {
                resetDetailRoute(editRouteTwoVendorProductCode, editRouteTwoPrepaidCost, editRouteTwoPrepaidMargin, editRouteTwoPostpaidAdminFeeTotalFromVendor,
                    editRouteTwoPostpaidAdminFeeShareFromVendor, editRouteTwoPostpaidMargin)
            }

            calculateMarginEdit()
        })

        editRouteTwoVendorId.on('change', function() {
            if (editRouteTwoIsActive.val() === 'TRUE') {
                getVendorProductMappingDetail('EDIT', editRouteTwoVendorId.val(), editRouteTwoVendorProductCode, editRouteTwoPrepaidCost,
                    editRouteTwoPrepaidMargin, editRouteTwoPostpaidAdminFeeTotalFromVendor, editRouteTwoPostpaidAdminFeeShareFromVendor,
                    editRouteTwoPostpaidMargin)
            } else {
                resetDetailRoute(editRouteTwoVendorProductCode,editRouteTwoPrepaidCost, editRouteTwoPrepaidMargin, editRouteTwoPostpaidAdminFeeTotalFromVendor,
                    editRouteTwoPostpaidAdminFeeShareFromVendor, editRouteTwoPostpaidMargin)
            }

            calculateMarginEdit()
        })

        // Route Three Change
        editRouteThreeIsActive.on('change', function() {
            if (editRouteThreeIsActive.val() === 'TRUE') {
                getVendorProductMappingDetail('EDIT', editRouteThreeVendorId.val(), editRouteThreeVendorProductCode, editRouteThreePrepaidCost,
                    editRouteThreePrepaidMargin, editRouteThreePostpaidAdminFeeTotalFromVendor, editRouteThreePostpaidAdminFeeShareFromVendor,
                    editRouteThreePostpaidMargin)
            } else {
                resetDetailRoute(editRouteThreeVendorProductCode, editRouteThreePrepaidCost, editRouteThreePrepaidMargin, editRouteThreePostpaidAdminFeeTotalFromVendor,
                    editRouteThreePostpaidAdminFeeShareFromVendor, editRouteThreePostpaidMargin)
            }

            calculateMarginEdit()
        })

        editRouteThreeVendorId.on('change', function() {
            if (editRouteThreeIsActive.val() === 'TRUE') {
                getVendorProductMappingDetail('EDIT', editRouteThreeVendorId.val(), editRouteThreeVendorProductCode, editRouteThreePrepaidCost,
                    editRouteThreePrepaidMargin, editRouteThreePostpaidAdminFeeTotalFromVendor, editRouteThreePostpaidAdminFeeShareFromVendor,
                    editRouteThreePostpaidMargin)
            } else {
                resetDetailRoute(editRouteThreeVendorProductCode, editRouteThreePrepaidCost, editRouteThreePrepaidMargin, editRouteThreePostpaidAdminFeeTotalFromVendor,
                    editRouteThreePostpaidAdminFeeShareFromVendor, editRouteThreePostpaidMargin)
            }

            calculateMarginEdit()
        })

        $('#btnCancelSaveEdit').on('click', function() {
            resetEditFields()
            hideEditDiv()
        })

        function getEditDetail(eh) {
            let selectedData = $(eh).data('routingid')
            console.log('sd: ' + selectedData)

            let formData = new FormData()
            formData.append('routingId', selectedData)

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })

            let btnEdit = $('#btnSaveEdit')
            btnEdit.attr('disabled', true)

            $.ajax({
                type: 'POST',
                url: '/getroutingtabledetail',
                data: formData,
                processData: false,
                contentType: false,
                success: function(dataX) {
                    let jsonObj = JSON.parse(dataX)

                    if (typeof jsonObj[0] != 'undefined' && Object.keys(jsonObj).length > 0) {
                        console.log(jsonObj[0])

                        editOrigRoutingId.val(jsonObj[0]['route_id'])
                        editClientId.val(jsonObj[0]['client_id'])
                        editClientName.val(jsonObj[0]['client_name'])
                        editProductCode.val(jsonObj[0]['product_id'])
                        editProductCode.prop('disabled', true)
                        editProductType.val(jsonObj[0]['product_type'])
                        editPrepaidClientPrice.val(jsonObj[0]['prepaid_price_for_client'])
                        editPostpaidAdminFeeShareClient.val(jsonObj[0]['postpaid_adminfee_share_to_client'])
                        editPostpaidAdminFeeEndUser.val(jsonObj[0]['postpaid_adminfee_total_to_enduser'])
                        editOtherFee.val(jsonObj[0]['fee_other_partner'])

                        editRouteOneIsActive.val(jsonObj[0]['01_active'].toString().toUpperCase())
                        editRouteOneVendorId.val(jsonObj[0]['01_vendor_id'])
                        editRouteOneVendorId.change()
                        editRouteOnePrepaidCost.val(jsonObj[0]['01_prepaid_cost_setup'])
                        editRouteOnePrepaidMargin.val(jsonObj[0]['01_prepaid_margin_setup'])
                        editRouteOnePostpaidAdminFeeTotalFromVendor.val(jsonObj[0]['01_postpaid_adminfee_total_from_vendor'])
                        editRouteOnePostpaidAdminFeeShareFromVendor.val(jsonObj[0]['01_postpaid_adminfee_share_from_vendor'])
                        editRouteOnePostpaidMargin.val(jsonObj[0]['01_postpaid_margin'])

                        editRouteTwoIsActive.val(jsonObj[0]['02_active'].toString().toUpperCase())
                        editRouteTwoVendorId.val(jsonObj[0]['02_vendor_id'])
                        editRouteTwoVendorId.change()
                        editRouteTwoPrepaidCost.val(jsonObj[0]['02_prepaid_cost_setup'])
                        editRouteTwoPrepaidMargin.val(jsonObj[0]['02_prepaid_margin_setup'])
                        editRouteTwoPostpaidAdminFeeTotalFromVendor.val(jsonObj[0]['02_postpaid_adminfee_total_from_vendor'])
                        editRouteTwoPostpaidAdminFeeShareFromVendor.val(jsonObj[0]['02_postpaid_adminfee_share_from_vendor'])
                        editRouteTwoPostpaidMargin.val(jsonObj[0]['02_postpaid_margin'])

                        editRouteThreeIsActive.val(jsonObj[0]['03_active'].toString().toUpperCase())
                        editRouteThreeVendorId.val(jsonObj[0]['03_vendor_id'])
                        editRouteThreeVendorId.change()
                        editRouteThreePrepaidCost.val(jsonObj[0]['03_prepaid_cost_setup'])
                        editRouteThreePrepaidMargin.val(jsonObj[0]['03_prepaid_margin_setup'])
                        editRouteThreePostpaidAdminFeeTotalFromVendor.val(jsonObj[0]['03_postpaid_adminfee_total_from_vendor'])
                        editRouteThreePostpaidAdminFeeShareFromVendor.val(jsonObj[0]['03_postpaid_adminfee_share_from_vendor'])
                        editRouteThreePostpaidMargin.val(jsonObj[0]['03_postpaid_margin'])
                    }

                    btnEdit.attr('disabled', false)
                },
                fail: function(){
                    btnEdit.attr('disabled', false)

                    alert('Can not edit. App error.')
                },
                error: function(){
                    btnEdit.attr('disabled', false)

                    alert('Can not edit. App error.')
                }
            })
        }

        // Delete
        let divDel = $('#divDelete')
        let delText1 = $('#delText1')
        let delText2 = $('#delText2')
        let delRoutingId = $('#delRoutingId')
        function resetDelFields() {
            delText1.html("Confirming data. Please wait ...")
            delText2.html("")
        }

        function hideDeleteDiv() {
            divDel.collapse('hide')
            divDel.collapse({"toggle": false})
        }

        divDel.on('show.bs.collapse', function (){
            divNew.hide()
            $('#btnCancelEdit').click()
        }).on('shown.bs.collapse', function() {
            $("html, body").animate({ scrollTop: 0 }, 300)
        })

        $('#btnCancelDelete').on('click', function() {
            resetDelFields()
            hideDeleteDiv()
        })

        function  getDeleteDetail(eh) {
            let selectedData = $(eh).data('routingid')
            console.log('sD: ' + selectedData)

            let formData = new FormData()
            formData.append('routingId', selectedData)

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })

            let btnConfirmDelete = $('#btnConfirmDelete')
            btnConfirmDelete.attr('disabled', true)

            $.ajax({
                type: 'POST',
                url: '/getroutingtabledetail',
                data: formData,
                processData: false,
                contentType: false,
                success: function(dataX) {
                    let jsonObj = JSON.parse(dataX)
                    console.log(jsonObj)

                    if (Object.keys(jsonObj).length > 0) {

                        delRoutingId.val(selectedData)

                        delText1.html("Are you sure want to delete routing for product code: <b>" +
                            jsonObj[0]['product_id'] + "</b>, client: <b>" + jsonObj[0]['client_name'] + "</b>?")

                        delText2.html("Deleting data is permanent and can not be reversed.")
                    }

                    btnConfirmDelete.attr('disabled', false)
                },
                fail: function(){
                    btnConfirmDelete.attr('disabled', false)

                    alert('Can not delete the data. App error.')
                },
                error: function(){
                    btnConfirmDelete.attr('disabled', false)

                    alert('Can not delete the data. App error.')
                }
            })
        }

    </script>
@endsection

