@extends('layout.app')

@section('content')
    <div class="col-12 col-md-12 col-lg-9 col-xl-10 pl-lg-4">
        <div class="row">
            <div class="col-12 col-xl-12 d-flex">
                <div class="card flex-fill w-100">
                    <div class="card-header pt-card-header-actions">
                        <div>
                            <h5 class="card-title mb-0">Exported Report List</h5>
                            <small class="text-muted" id="ptLastUpdated"></small>
                        </div>
                        <button type="button" class="btn btn-pt-ghost" id="btnRefresh" title="Reload the list">
                            <svg class="pt-refresh-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 11a8 8 0 1 0-2.3 5.7M20 4v7h-7" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <span>Refresh</span>
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="table-responsive">
                                <table id="tableReport" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                                    <thead>
                                    <tr>
                                        <th style="text-align: center">Action</th>
                                        <th style="text-align: center">Date Time</th>
                                        <th style="text-align: center">Username</th>
                                        <th style="text-align: center">Start Date Time</th>
                                        <th style="text-align: center">End Date Time</th>
                                        <th style="text-align: center">Search Keyword</th>
                                        <th style="text-align: center">Search Parameter</th>
                                        <th style="text-align: center">Generated</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                    <tfoot>
                                    <tr>
                                        <th style="text-align: center">Action</th>
                                        <th style="text-align: center">Date Time</th>
                                        <th style="text-align: center">Username</th>
                                        <th style="text-align: center">Start Date Time</th>
                                        <th style="text-align: center">End Date Time</th>
                                        <th style="text-align: center">Search Keyword</th>
                                        <th style="text-align: center">Search Parameter</th>
                                        <th style="text-align: center">Generated</th>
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
        function formatExpiry(value) {
            if (!value) { return '' }
            let date = new Date(String(value).replace(' ', 'T').replace(/\.\d+$/, ''))
            if (isNaN(date)) { return '' }
            return date.toLocaleString('id-ID', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' })
        }

        // DONE = green, PROGRESS = yellow (pulsing dot), EXPIRED = grey, FAILED = red
        function renderStatus(data, type) {
            if (type !== 'display') { return data }
            let status = String(data || '').trim().toUpperCase()
            let variants = { DONE: 'is-done', PROGRESS: 'is-progress', EXPIRED: 'is-expired', FAILED: 'is-failed' }
            let labels = { DONE: 'Done', PROGRESS: 'In progress', EXPIRED: 'Expired', FAILED: 'Failed' }
            let titles = {
                EXPIRED: 'The file was deleted after its 7-day retention period. Export the report again to get a new file.'
            }
            let cls = variants[status] || 'is-progress'
            let label = labels[status] || $('<div>').text(status).html()
            let title = titles[status] ? ' title="' + titles[status] + '"' : ''
            return '<span class="pt-status ' + cls + '"' + title + '><span class="pt-status-dot"></span>' + label + '</span>'
        }

        // Download button + "available until", or a way to export again once the file has expired
        function renderAction(data, type, row) {
            if (type !== 'display') { return data }
            let status = String(row.is_generated || '').trim().toUpperCase()
            if (status === 'EXPIRED') {
                return '<a href="/transactionweb" class="pt-link-small" title="Export the report again">Export again</a>'
            }
            if (!data) { return '' }
            let until = formatExpiry(row.expired_at)
            return data + (until ? '<div class="pt-expiry">Until ' + until + '</div>' : '')
        }

        $(document).ready(function () {
            let tableReport = $('#tableReport').DataTable({
                    processing: true,
                    serverSide: true,
                    searching: false,
                    ajax: "/tblExportedReport",
                    columns: [
                        { data: 'action', name: 'action', render: renderAction },
                        { data: 'request_datetime', name: 'request_datetime'},
                        { data: 'username', name: 'username'},
                        { data: 'start_datetime', name: 'start_datetime'},
                        { data: 'end_datetime', name: 'end_datetime'},
                        { data: 'search_keyword', name: 'search_keyword'},
                        { data: 'search_parameter', name: 'search_parameter'},
                        { data: 'is_generated', name: 'is_generated', render: renderStatus }
                    ],
                    columnDefs: [
                        { "targets": [0, 1, 2, 3, 4, 5, 6, 7], "className": "text-center"}
                    ]
                }
            )

            let $btnRefresh = $('#btnRefresh')

            $btnRefresh.on('click', function () {
                if ($btnRefresh.prop('disabled')) { return }
                $btnRefresh.prop('disabled', true).addClass('is-loading')
                tableReport.ajax.reload(null, false) // keep the current page
            })

            // Runs after every load (first load, paging, refresh)
            tableReport.on('xhr.dt', function () {
                $btnRefresh.prop('disabled', false).removeClass('is-loading')
                $('#ptLastUpdated').text('Last updated ' + new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }))
            })

            $('#btnView').on('click', function () {
                tableReport.ajax.url('/tblExportedReport').val().load()
            })
        })
    </script>
@endsection

