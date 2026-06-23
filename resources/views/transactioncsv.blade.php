@extends('layout.app')

@section('content')
    <div class="col-12 col-md-12 col-lg-9 col-xl-10 pl-lg-4">
        <div class="row">
            <div class="col-12 col-xl-12 d-flex">
                <div class="card flex-fill w-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Exported Report List</h5>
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
        $(document).ready(function () {
            let tableReport = $('#tableReport').DataTable({
                    processing: true,
                    serverSide: true,
                    searching: false,
                    ajax: "/tblExportedReport",
                    columns: [
                        { data: 'action', name: 'action'},
                        { data: 'request_datetime', name: 'request_datetime'},
                        { data: 'username', name: 'username'},
                        { data: 'start_datetime', name: 'start_datetime'},
                        { data: 'end_datetime', name: 'end_datetime'},
                        { data: 'search_keyword', name: 'search_keyword'},
                        { data: 'search_parameter', name: 'search_parameter'},
                        { data: 'is_generated', name: 'is_generated'}
                    ],
                    columnDefs: [
                        { "targets": [0, 1, 2, 3, 4, 5, 6, 7], "className": "text-center"}
                    ]
                }
            )

            $('#btnView').on('click', function () {
                tableReport.ajax.url('/tblExportedReport').val().load()
            })
        })
    </script>
@endsection

