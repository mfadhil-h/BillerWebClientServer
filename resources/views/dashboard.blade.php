@extends('layout.app')

@section('content')
    <div class="col-12">
        <div class="pt-toolbar">
            <h1 class="pt-page-title">Overview</h1>
            <div class="pt-toolbar-actions">
                <label for="trxDate" class="sr-only">Transaction Date</label>
                <div class="pt-date">
                    <i class="far fa-calendar-alt"></i>
                    <input type="text" class="form-control" id="trxDate">
                </div>
                <button type="submit" class="btn btn-primary" id="btnView"><i class="fas fa-sync-alt mr-1"></i> View</button>
            </div>
        </div>

        <div class="pt-section-label">Today</div>
        <div class="pt-grid">
            <div class="pt-kpi">
                <div class="pt-kpi-head"><span class="pt-kpi-label">Traffic</span><span class="pt-kpi-tag">TRX</span></div>
                <div class="pt-kpi-value" id="spanTrafficToday">0</div>
                <div class="pt-kpi-sub">Inquiry excluded</div>
            </div>
            <div class="pt-kpi">
                <div class="pt-kpi-head"><span class="pt-kpi-label">Success rate</span><span class="pt-kpi-tag is-ok">OK</span></div>
                <div class="pt-kpi-value" id="spanSuccessRateToday">0.00 %</div>
                <div class="pt-kpi-sub">Inquiry excluded</div>
            </div>
            <div class="pt-kpi">
                <div class="pt-kpi-head"><span class="pt-kpi-label">Usage</span><span class="pt-kpi-tag is-money">IDR</span></div>
                <div class="pt-kpi-value" id="spanUsageToday">0</div>
                <div class="pt-kpi-sub">Balance deducted today</div>
            </div>
            <div class="pt-kpi">
                <div class="pt-kpi-head"><span class="pt-kpi-label">Top-up</span><span class="pt-kpi-tag is-neutral">IN</span></div>
                <div class="pt-kpi-value" id="spanTotalBalanceToday">0</div>
                <div class="pt-kpi-sub">Total top-up today</div>
            </div>
        </div>

        <div class="pt-section-label">This month</div>
        <div class="pt-grid is-five">
            <div class="pt-kpi is-hero">
                <div class="pt-kpi-head"><span class="pt-kpi-label">Available balance</span></div>
                <div class="pt-kpi-value" id="spanBalance">0</div>
                <div class="pt-kpi-sub">Current client balance</div>
            </div>
            <div class="pt-kpi">
                <div class="pt-kpi-head"><span class="pt-kpi-label">Traffic</span><span class="pt-kpi-tag">TRX</span></div>
                <div class="pt-kpi-value" id="spanTrafficMonthly">0</div>
                <div class="pt-kpi-sub">Inquiry excluded</div>
            </div>
            <div class="pt-kpi">
                <div class="pt-kpi-head"><span class="pt-kpi-label">Success rate</span><span class="pt-kpi-tag is-ok">OK</span></div>
                <div class="pt-kpi-value" id="spanSuccessRateMonthly">0.00 %</div>
                <div class="pt-kpi-sub">Inquiry excluded</div>
            </div>
            <div class="pt-kpi">
                <div class="pt-kpi-head"><span class="pt-kpi-label">Usage</span><span class="pt-kpi-tag is-money">IDR</span></div>
                <div class="pt-kpi-value" id="spanUsageMonthly">0</div>
                <div class="pt-kpi-sub">Balance deducted this month</div>
            </div>
            <div class="pt-kpi">
                <div class="pt-kpi-head"><span class="pt-kpi-label">Top-up</span><span class="pt-kpi-tag is-neutral">IN</span></div>
                <div class="pt-kpi-value" id="spanTotalBalanceMonthly">0</div>
                <div class="pt-kpi-sub">Total top-up this month</div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Traffic summary <small class="text-muted font-weight-normal">· inquiry excluded</small></h5>
            </div>
            <div class="card-body">
                <div id="trafficsChart"></div>
            </div>
        </div>
    </div>
@endsection

@section('jscript')
    {{-- app.js bundles an old ApexCharts and sets a global window.Apex config that breaks
         newer versions (the chart never rendered). Reset it and pin the CDN version. --}}
    <script>window.Apex = {};</script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.54.1/dist/apexcharts.min.js"></script>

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
                        height: 360,
                        type: 'area',
                        fontFamily: "'Plus Jakarta Sans', system-ui, sans-serif",
                        toolbar: { show: false }
                    },
                    colors: ['#0B2A78', '#8FA3D6', '#FF7A00'],
                    fill: {
                        type: 'gradient',
                        gradient: { shadeIntensity: 1, opacityFrom: 0.25, opacityTo: 0.02 }
                    },
                    grid: { borderColor: '#EEF1F7' },
                    legend: { position: 'top', horizontalAlign: 'right' },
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

                // Loading state: skeleton on every figure, overlay on the chart, spinner on the button
                const groups = {
                    daily: '#spanTrafficToday, #spanSuccessRateToday, #spanUsageToday, #spanTotalBalanceToday',
                    monthly: '#spanTrafficMonthly, #spanSuccessRateMonthly, #spanUsageMonthly, #spanTotalBalanceMonthly',
                    balance: '#spanBalance'
                }
                function setGroupLoading(selector, on) {
                    $(selector).toggleClass('is-loading', on).attr('aria-busy', on ? 'true' : 'false')
                }
                function setChartLoading(on) {
                    let card = $('#trafficsChart').closest('.card')
                    card.toggleClass('is-loading', on).attr('aria-busy', on ? 'true' : 'false')
                    card.find('.pt-chart-loading').remove()
                    if (on) {
                        card.find('.card-body').append('<div class="pt-chart-loading" role="status"><span class="pt-chart-spinner" aria-hidden="true"></span>Calculating traffic…</div>')
                    }
                }
                Object.values(groups).forEach(function (sel) { setGroupLoading(sel, true) })
                setChartLoading(true)
                if (!btnView.data('label')) {
                    btnView.data('label', btnView.html())
                }
                btnView.html('<span class="pt-btn-spinner" aria-hidden="true"></span> Calculating…')

                let pendingRequests = 4
                function finishRequest() {
                    pendingRequests--
                    if (pendingRequests <= 0) {
                        btnView.prop('disabled', false)
                        btnView.html(btnView.data('label'))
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
                    complete: function () { setGroupLoading(groups.daily, false); finishRequest() },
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
                    complete: function () { setGroupLoading(groups.monthly, false); finishRequest() },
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
                            series: (jsonData['seriesData'] || []).map(function (serie) {
                                // "Client Name --- SUCCESS" -> "Success" (one client per dashboard)
                                let parts = String(serie.name).split(' --- ')
                                let label = parts.length > 1 ? parts[parts.length - 1] : serie.name
                                return { name: label.charAt(0) + label.slice(1).toLowerCase(), data: serie.data }
                            }),
                            xaxis: {
                                type: 'datetime',
                                categories: jsonData['axisData']
                            }
                        }, true, true, true);
                    },
                    complete: function () { setChartLoading(false); finishRequest() },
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
                    complete: function () { setGroupLoading(groups.balance, false); finishRequest() },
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
