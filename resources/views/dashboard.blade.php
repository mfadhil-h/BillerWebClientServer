@extends('layout.app')

@section('content')
    <div class="col-12 col-md-8 col-lg-9 col-xl-10 pl-lg-4">
        <div class="row">
            <div class="col-12 col-xl-12 d-flex">
                <div class="card flex-fill w-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Period</h5>
                    </div>
                    <div class="card-body" align="right">
                        <div class="form-group row">
                            <label for="trxDate" class="col-sm-4 col-form-label">Transaction Date</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control pull-right" id="trxDate">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-12 clearfix">
                                <button type="submit" class="btn btn-info float-right" id="btnView"><i class="fa fa-search"></i> View</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 col-md-6 col-xl-3 d-flex">
                <div class="card flex-fill w-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Traffics Today (inq. excluded)</h5>
                    </div>
                    <div class="card-body" align="right">
                        <span id="spanTrafficToday">0</span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-xl-3 d-flex">
                <div class="card flex-fill w-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Success Rate (inq. excluded)</h5>
                    </div>
                    <div class="card-body" align="right">
                        <span id="spanSuccessRateToday">0.00 %</span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-xl-3 d-flex">
                <div class="card flex-fill w-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Usage Today</h5>
                    </div>
                    <div class="card-body" align="right">
                        <span id="spanUsageToday">0</span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-xl-3 d-flex">
                <div class="card flex-fill w-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Total Top-up Today</h5>
                    </div>
                    <div class="card-body" align="right">
                        <span id="spanTotalBalanceToday">0</span>
                    </div>
                </div>
            </div>

        </div>

        <div class="row">
            <div class="col-12 col-md-6 col-xl-3 d-flex">
                <div class="card flex-fill w-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Traffics Month (inq. excluded)</h5>
                    </div>
                    <div class="card-body" align="right">
                        <span id="spanTrafficMonthly">0</span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-xl-3 d-flex">
                <div class="card flex-fill w-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Success Rate (inq. excluded)</h5>
                    </div>
                    <div class="card-body" align="right">
                        <span id="spanSuccessRateMonthly">0.00 %</span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-xl-3 d-flex">
                <div class="card flex-fill w-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Usage This Month</h5>
                    </div>
                    <div class="card-body" align="right">
                        <span id="spanUsageMonthly">0</span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-xl-3 d-flex">
                <div class="card flex-fill w-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Total Top-up This Month</h5>
                    </div>
                    <div class="card-body" align="right">
                        <span id="spanTotalBalanceMonthly">0</span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-xl-3 d-flex">
                <div class="card flex-fill w-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Balance</h5>
                    </div>
                    <div class="card-body" align="right">
                        <span id="spanBalance">0</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 col-xl-12 d-flex">
                <div class="card flex-fill w-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Traffics Summary (inq. excluded)</h5>
                    </div>
                    <div class="card-body" align="right">
                        <div id="trafficsChart">


                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@section('jscript')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <script>
        $(document).ready(function () {
            function parseAjaxJson(data) {
                if (typeof data === 'string') {
                    return JSON.parse(data)
                }

                return data
            }

            function parseAjaxFirstRow(data) {
                let jsonData = parseAjaxJson(data)

                if (Array.isArray(jsonData) && jsonData.length > 0) {
                    return jsonData[0]
                }

                return {}
            }

            function startChart() {
                let options = {
                    chart: {
                        id: 'trafficChart',
                        height: 500,
                        type: 'area'
                    },
                    series: [{
                        name: ' ',
                        data: [0, 0, 0, 0, 0, 0, 0]
                    }],
                    dataLabels: {
                        enabled: false
                    },
                    stroke: {
                        curve: 'smooth'
                    },
                    xaxis: {
                        type: 'datetime',
                        categories: ["2018-09-19T00:00:00.000Z", "2018-09-19T01:30:00.000Z", "2018-09-19T02:30:00.000Z", "2018-09-19T03:30:00.000Z", "2018-09-19T04:30:00.000Z", "2018-09-19T05:30:00.000Z", "2018-09-19T06:30:00.000Z"]
                    },
                    tooltip: {
                        x: {
                            format: 'dd/MM/yy HH:mm'
                        },
                    },
                };

                let chart = new ApexCharts(document.querySelector("#trafficsChart"), options);
                chart.render()
            }

            startChart()

            $('#trxDate').daterangepicker({
                singleDatePicker: true,
                opens: 'left',
            }, function(start, end, label) {
                //console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
            });

            $('#btnView').on('click', function () {
                // Block repeated clicks while the previous requests are still running
                let btnView = $(this)
                if (btnView.prop('disabled')) {
                    return
                }
                btnView.prop('disabled', true)

                let pendingRequests = 4
                function finishRequest() {
                    pendingRequests--
                    if (pendingRequests <= 0) {
                        btnView.prop('disabled', false)
                    }
                }

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                })

                let formData = new FormData()
                formData.append('date', $('#trxDate').val())

                // Daily summary
                $.ajax({
                    type: 'POST',
                    url: '/getdailysummary',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(dataX) {
                        let jsonData = parseAjaxFirstRow(dataX)
                        console.log(jsonData)

                        let totalTraffic = 0
                        if (jsonData['traffic_all'] > 0) {
                            totalTraffic = jsonData['traffic_all']
                        }
                        $('#spanTrafficToday').text(totalTraffic)

                        let successTraffic = 0
                        if (jsonData['traffic_success'] > 0) {
                            successTraffic = jsonData['traffic_success']
                        }

                        let successRate = 0.00
                        if (totalTraffic > 0) {
                            successRate = (successTraffic / totalTraffic) * 100
                        }
                        $('#spanSuccessRateToday').text(successRate.toFixed(2) + ' %')

                        let usageValue = 0.00
                        if (jsonData['trx_usage'] != null) {
                            usageValue = parseFloat(jsonData['trx_usage']).toLocaleString('en')
                        }
                        $('#spanUsageToday').text(usageValue)

                        let totalBalanceToday = 0
                        if (jsonData['balance_total'] > 0) {
                            totalBalanceToday = parseFloat(jsonData['balance_total']).toLocaleString('en')
                        }
                        $('#spanTotalBalanceToday').text(totalBalanceToday)
                    },
                    complete: finishRequest,
                    fail: function(){
                        alert('Failed to get chart data. Error occur.')
                    },
                    error: function(){
                        alert('Failed to get chart data. Error occur.')
                    }
                })

                // Montly summary
                $.ajax({
                    type: 'POST',
                    url: '/getmontlysummary',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(dataX) {
                        let jsonData = parseAjaxFirstRow(dataX)
                        console.log(jsonData)

                        let totalTraffic = 0
                        if (jsonData['traffic_all'] > 0) {
                            totalTraffic = jsonData['traffic_all']
                        }
                        $('#spanTrafficMonthly').text(totalTraffic)

                        let successTraffic = 0
                        if (jsonData['traffic_success'] > 0) {
                            successTraffic = jsonData['traffic_success']
                        }

                        let successRate = 0.00
                        if (totalTraffic > 0) {
                            successRate = (successTraffic / totalTraffic) * 100
                        }
                        $('#spanSuccessRateMonthly').text(successRate.toFixed(2) + ' %')

                        let usageValue = 0.00
                        if (jsonData['trx_usage'] != null) {
                            usageValue = parseFloat(jsonData['trx_usage']).toLocaleString('en')
                        }
                        $('#spanUsageMonthly').text(usageValue)

                        let totalBalanceMonthly = 0
                        if (jsonData['balance_total'] > 0) {
                            totalBalanceMonthly = parseFloat(jsonData['balance_total']).toLocaleString('en')
                        }
                        $('#spanTotalBalanceMonthly').text(totalBalanceMonthly)
                    },
                    complete: finishRequest,
                    fail: function(){
                        alert('Failed to get chart data. Error occur.')
                    },
                    error: function(){
                        alert('Failed to get chart data. Error occur.')
                    }
                })

                $.ajax({
                    type: 'POST',
                    url: '/gettrafficchart',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(dataX) {
                        let jsonData = parseAjaxJson(dataX)
                        console.log(jsonData)

                        // Re-render the chart
                        ApexCharts.exec('trafficChart', 'updateOptions', {
                            series: jsonData['seriesData'],
                            xaxis: {
                                type: 'datetime',
                                categories: jsonData['axisData']
                            }
                        }, true, true, true);
                    },
                    complete: finishRequest,
                    fail: function(){
                        alert('Failed to get chart data. Error occur.')
                    },
                    error: function(){
                        alert('Failed to get chart data. Error occur.')
                    }
                })

                // Get Balance
                $.ajax({
                    type: 'POST',
                    url: '/getbalance',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(dataX) {
                        let jsonData = parseAjaxFirstRow(dataX)
                        let balance = 0
                        if (jsonData['after_balance'] != null) {
                            balance = parseFloat(jsonData['after_balance']).toLocaleString('en')
                        }
                        $('#spanBalance').text(balance)

                    },
                    complete: finishRequest,
                    fail: function(){
                        alert('Failed to get balance. Error occur.')
                    },
                    error: function(){
                        alert('Failed to get balance. Error occur.')
                    }
                })
            })

            // Render chart with data from ajax
            $('#btnView').trigger( "click" )
        })
    </script>
@endsection
