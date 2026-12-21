<aside class="fixed inset-y-0 left-0 z-40 hidden w-64 border-r border-rentspace-line bg-white lg:block">
    <div class="flex h-full flex-col">
        <a href="{{ route('dashboard') }}" class="flex h-16 items-center px-6"><x-brand-logo class="brand-logo brand-logo-sidebar" /></a>
        <nav class="flex-1 space-y-1 px-3 py-4" aria-label="Landlord navigation">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-lg bg-rentspace-green px-3 py-2.5 text-sm font-semibold text-white">
                <i data-lucide="layout-dashboard" aria-hidden="true"></i><span>Overview</span>
            </a>
            <a href="{{ route('landlord.properties') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-rentspace-muted transition hover:bg-rentspace-paper hover:text-rentspace-ink">
                <i data-lucide="building-2" aria-hidden="true"></i><span>Properties</span>
            </a>
            <a href="{{ route('landlord.listings') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-rentspace-muted transition hover:bg-rentspace-paper hover:text-rentspace-ink">
                <i data-lucide="list" aria-hidden="true"></i><span>My Listings</span>
            </a>
            <a href="{{ route('landlord.maintenance') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-rentspace-muted transition hover:bg-rentspace-paper hover:text-rentspace-ink">
                <i data-lucide="wrench" aria-hidden="true"></i><span>Maintenance</span>
            </a>
            <a href="{{ route('landlord.leases') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-rentspace-muted transition hover:bg-rentspace-paper hover:text-rentspace-ink">
                <i data-lucide="file-text" aria-hidden="true"></i><span>Leases</span>
            </a>
            <a href="{{ route('landlord.invoices') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-rentspace-muted transition hover:bg-rentspace-paper hover:text-rentspace-ink">
                <i data-lucide="receipt-text" aria-hidden="true"></i><span>Invoices</span>
            </a>
            <a href="{{ route('landlord.utilities') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-rentspace-muted transition hover:bg-rentspace-paper hover:text-rentspace-ink">
                <i data-lucide="waves" aria-hidden="true"></i><span>Utility billing</span>
            </a>
            <a href="{{ route('landlord.tenants') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-rentspace-muted transition hover:bg-rentspace-paper hover:text-rentspace-ink">
                <i data-lucide="users" aria-hidden="true"></i><span>Tenants</span>
            </a>
            <a href="{{ route('landlord.reports') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-rentspace-muted transition hover:bg-rentspace-paper hover:text-rentspace-ink">
                <i data-lucide="chart-no-axes-combined" aria-hidden="true"></i><span>Reports</span>
            </a>
            <a href="{{ route('account.settings') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-rentspace-muted transition hover:bg-rentspace-paper hover:text-rentspace-ink">
                <i data-lucide="settings" aria-hidden="true"></i><span>Settings</span>
            </a>
        </nav>
        <div class="border-t border-rentspace-line p-3">
            <div class="flex items-center gap-3 rounded-lg px-3 py-2">
                <div class="grid size-8 place-items-center rounded-full bg-rentspace-lime text-xs font-bold text-rentspace-green">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold">{{ auth()->user()->name }}</p>
                    <p class="truncate text-xs text-rentspace-muted">Landlord workspace</p>
                </div>
            </div>
        </div>
    </div>
</aside>
