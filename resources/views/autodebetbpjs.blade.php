@extends('layout.app')

@section('content')
    <div class="col-12 col-md-12 col-lg-9 col-xl-10 pl-lg-4">
        <div class="row">
            <div class="col-12 col-xl-12 d-flex">
                <div class="card flex-fill w-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Search Peserta</h5>
                    </div>
                    <div class="card-body" align="right">
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group row">
                                    <label for="clientId" class="col-sm-4 col-form-label">Client</label>
                                    <div class="col-sm-8">
                                        <select class="form-control pull-right" id="clientId">
                                            @if(Auth::user()->privilege === 'ROOT' || Auth::user()->privilege === 'ADMIN' ||
                                            Auth::user()->privilege === 'FINANCE' || Auth::user()->privilege === 'REPORT')
                                                <option value="ALL" selected>ALL</option>
                                            @endif

                                            @if(isset($clientData))
                                                <?php
                                                    $counter = 0;
                                                ?>
                                                @foreach($clientData as $data)
                                                        @if(Auth::user()->privilege === 'ROOT' || Auth::user()->privilege === 'ADMIN' ||
                                                            Auth::user()->privilege === 'FINANCE' || Auth::user()->privilege === 'REPORT')
                                                            @if($counter === 0)
                                                                <option value="{{ $data->client_id }}">{{ $data->client_name }}</option>
                                                            @else
                                                                <option value="{{ $data->client_id }}">{{ $data->client_name }}</option>
                                                            @endif
                                                        @else
                                                            @if($counter === 0)
                                                                <option value="{{ $data->client_id }}" selected>{{ $data->client_name }}</option>
                                                            @else
                                                                <option value="{{ $data->client_id }}">{{ $data->client_name }}</option>
                                                            @endif
                                                        @endif
                                                    <?php
                                                        $counter = $counter + 1;
                                                    ?>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="searchCategory" class="col-sm-4 col-form-label">Search Category</label>
                                    <div class="col-sm-8">
                                        <select class="form-control pull-right" id="searchCategory">
                                            <option value="nik_daftar">NIK</option>
                                            <option value="nama_daftar" selected>Nama Pendaftar</option>
                                            <option value="nohp">No. HP</option>
                                            <option value="email">E-mail</option>
                                            <option value="nmcab_channel">Cabang Channel</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="searchKeyword" class="col-sm-4 col-form-label">Search Keyword</label>
                                    <div class="col-sm-8" id="input-text">
                                        <input type="text" class="form-control pull-right" id="searchKeyword">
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
                        <h5 class="card-title mb-0">Peserta Auto Debet BPJS Kes</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="table-responsive">
                                <table id="tableView" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                                    <thead>
                                    <tr>
                                        <th style="text-align: center">Participant ID</th>
                                        <th style="text-align: center">Client ID</th>
                                        <th style="text-align: center">API Username</th>
                                        <th style="text-align: center">NIK Daftar</th>
                                        <th style="text-align: center">Nama Daftar</th>
                                        <th style="text-align: center">NIK Pendaftar</th>
                                        <th style="text-align: center">Nama Pendaftar</th>
                                        <th style="text-align: center">No. Rekening</th>
                                        <th style="text-align: center">Nama Rekening</th>
                                        <th style="text-align: center">No. HP</th>
                                        <th style="text-align: center">Cabang Channel</th>
                                        <th style="text-align: center">E-mail</th>
                                        <th style="text-align: center">Catatan 1</th>
                                        <th style="text-align: center">Catatan 2</th>
                                        <th style="text-align: center">Created At</th>
                                    </tr>
                                    </thead>
                                    <tbody style="font-size: 12px">
                                    </tbody>
                                    <tfoot>
                                    <tr>
                                        <th style="text-align: center">Participant ID</th>
                                        <th style="text-align: center">Client ID</th>
                                        <th style="text-align: center">API Username</th>
                                        <th style="text-align: center">NIK Daftar</th>
                                        <th style="text-align: center">Nama Daftar</th>
                                        <th style="text-align: center">NIK Pendaftar</th>
                                        <th style="text-align: center">Nama Pendaftar</th>
                                        <th style="text-align: center">No. Rekening</th>
                                        <th style="text-align: center">Nama Rekening</th>
                                        <th style="text-align: center">No. HP</th>
                                        <th style="text-align: center">Cabang Channel</th>
                                        <th style="text-align: center">E-mail</th>
                                        <th style="text-align: center">Catatan 1</th>
                                        <th style="text-align: center">Catatan 2</th>
                                        <th style="text-align: center">Created At</th>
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
            let tableView = $('#tableView').DataTable({
                    processing: true,
                    serverSide: true,
                    searching: false,
                    ajax: "/tblAutoDebetbpjs?clientId=" + $('#clientId').val(),
                    columns: [
                        { data: 'participant_id', name: 'Participant ID'},
                        { data: 'client_id', name: 'Client ID'},
                        { data: 'api_username', name: 'API Username'},
                        { data: 'nik_daftar', name: 'NIK Daftar'},
                        { data: 'nama_daftar', name: 'Nama Daftar'},
                        { data: 'nik_pendaftar', name: 'NIK Pendaftar'},
                        { data: 'nama_pendaftar', name: 'Nama Pendaftar'},
                        { data: 'no_rek', name: 'No. Rekening'},
                        { data: 'nama_rek', name: 'Nama Rekening'},
                        { data: 'nohp', name: 'No. HP'},
                        { data: 'nmcab_channel', name: 'Cabang Channel'},
                        { data: 'email', name: 'E-mail'},
                        { data: 'catatan1', name: 'Catatan 1'},
                        { data: 'catatan2', name: 'Catatan 2'},
                        { data: 'created_at', name: 'Created At'},
                    ],
                    columnDefs: [
                        { "targets": [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14], "className": "text-center"},
                    ]
                }
            )

            $('#btnView').on('click', function () {
                tableView.ajax.url('/tblAutoDebetbpjs?clientId=' + $('#clientId').val() +
                '&searchKeyword=' + $('#searchKeyword').val() + '&searchCategory=' + $('#searchCategory').val()).load()
            })

            // $('#trxDate').daterangepicker({
            //     opens: 'left',
            // }, function(start, end, label) {
            //     //console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
            // });
        })

    </script>
@endsection

