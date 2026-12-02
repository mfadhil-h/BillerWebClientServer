<aside class="pt-sidebar">
    <div class="pt-brand">
        <a class="pt-brand-logo" href="/dashboard">
            <img src="/images/LogoPasti.png" alt="Pintar">
        </a>
        <button type="button" class="pt-nav-toggle" data-toggle="collapse" data-target="#ptSidebarBody" aria-controls="ptSidebarBody" aria-expanded="false" aria-label="Toggle menu">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    <div class="pt-sidebar-body collapse" id="ptSidebarBody">
        <nav class="pt-nav" aria-label="Main">
            <a href="/dashboard" class="pt-nav-link {{ request()->is('dashboard') ? 'active' : '' }}" @if(request()->is('dashboard')) aria-current="page" @endif>
                <i class="fas fa-th-large"></i> <span>Dashboard</span>
            </a>

            <div class="pt-nav-label">Transactions</div>
            <a href="/transactionweb" class="pt-nav-link {{ request()->is('/') || request()->is('transactionweb') ? 'active' : '' }}" @if(request()->is('/') || request()->is('transactionweb')) aria-current="page" @endif>
                <i class="fas fa-list-ul"></i> <span>Transaction Report</span>
            </a>
            @if(Auth::user()->client_id == 'JSA201118021134')
            <a href="/topuppulsa" class="pt-nav-link {{ request()->is('topuppulsa') ? 'active' : '' }}" @if(request()->is('topuppulsa')) aria-current="page" @endif>
                <i class="fas fa-mobile-alt"></i> <span>Top Up Pulsa</span>
            </a>
            @endif
            <a href="/transactioncsv" class="pt-nav-link {{ request()->is('transactioncsv') ? 'active' : '' }}" @if(request()->is('transactioncsv')) aria-current="page" @endif>
                <i class="fas fa-file-download"></i> <span>Exported CSV</span>
            </a>

            <div class="pt-nav-label">Configuration</div>
            <a href="/routinglist" class="pt-nav-link {{ request()->is('routinglist') ? 'active' : '' }}" @if(request()->is('routinglist')) aria-current="page" @endif>
                <i class="fas fa-code-branch"></i> <span>Routing List</span>
            </a>
            <a href="/autodebetbpjs" class="pt-nav-link {{ request()->is('autodebetbpjs') ? 'active' : '' }}" @if(request()->is('autodebetbpjs')) aria-current="page" @endif>
                <i class="fas fa-shield-alt"></i> <span>AutoDebet BPJS Kes</span>
            </a>
        </nav>

        <div class="pt-balance-mini">
            <small>Balance</small>
            <strong id="ptSideBalance">–</strong>
        </div>
    </div>
</aside>
