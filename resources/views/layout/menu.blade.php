<div class="col-12 col-md-4 col-lg-3 col-xl-2">
    <a class="card d-block d-md-none mt-4" data-toggle="collapse" data-target="#sidebar">
        <div class="card-header">
            <h5 class="card-title mb-0">Menu</h5>
        </div>
    </a>

    <nav id="sidebar" class="collapse collapse-disabled-md sidebar sidebar-sticky">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Client Report</h5>
            </div>
            <div class="sidebar-content">
                <a href="/dashboard" class="sidebar-item">
                    <i class="align-middle mr-1 fas fa-fw fa-home"></i> <span class="align-middle">Dashboard</span>
                </a>
                <a class="sidebar-item" href="#transaction" data-toggle="collapse">
                    <i class="align-middle mr-1 fas fa-fw fa-desktop"></i> <span class="align-middle">Transaction</span>
                </a>
                <div class="sidebar-dropdown collapse" id="transaction" data-parent="#sidebar">
                    <a class="sidebar-item" href="/transactionweb" >Transaction Report</a>
                </div>
                @if(Auth::user()->client_id == 'JSA201118021134')
                <div class="sidebar-dropdown collapse" id="transaction" data-parent="#sidebar">
                    <a class="sidebar-item" href="/topuppulsa">TopUp Pulsa</a>
                </div>
                @endif
                <div class="sidebar-dropdown collapse" id="transaction" data-parent="#sidebar">
                    <a class="sidebar-item" href="/transactioncsv" >Generated CSV Report</a>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Routing</h5>
            </div>
            <div class="sidebar-content">
                <a class="sidebar-item" href="#routing" data-toggle="collapse">
                    <i class="align-middle mr-1 fas fa-fw fa-desktop"></i> <span class="align-middle">Routing</span>
                </a>
                <div class="sidebar-dropdown collapse" id="routing" data-parent="#sidebar">
                    <a class="sidebar-item" href="/routinglist" >Routing List</a>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">BPJS</h5>
            </div>
            <div class="sidebar-content">
                <a class="sidebar-item" href="#BPJS" data-toggle="collapse">
                    <i class="align-middle mr-1 fas fa-fw fa-desktop"></i> <span class="align-middle">AutoDebet</span>
                </a>
                <div class="sidebar-dropdown collapse" id="BPJS" data-parent="#sidebar">
                    <a class="sidebar-item" href="/autodebetbpjs">AutoDebet BPJSKes</a>
                </div>
            </div>
        </div>
    </nav>
</div>
