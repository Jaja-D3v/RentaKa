<aside class="fixed inset-y-0 left-0 z-40 hidden w-64 border-r border-rentspace-line bg-white lg:block">
    <div class="flex h-full flex-col">
        <a href="{{ route('dashboard') }}" class="flex h-16 items-center px-6 text-lg font-semibold tracking-tight text-rentspace-ink">Rent<span class="text-rentspace-green">Space</span></a>
        <nav class="flex-1 space-y-1 px-3 py-4" aria-label="Super Admin navigation">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold text-rentspace-muted transition hover:bg-rentspace-paper hover:text-rentspace-ink"><i data-lucide="layout-dashboard" aria-hidden="true"></i><span>Overview</span></a>
            <a href="{{ route('admin.landlords') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-rentspace-muted transition hover:bg-rentspace-paper hover:text-rentspace-ink"><i data-lucide="building-2" aria-hidden="true"></i><span>Landlords</span></a>
            <a href="{{ route('admin.listing-controls') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-rentspace-muted transition hover:bg-rentspace-paper hover:text-rentspace-ink"><i data-lucide="list-checks" aria-hidden="true"></i><span>Listing Controls</span></a>
            <a href="{{ route('admin.security') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-rentspace-muted transition hover:bg-rentspace-paper hover:text-rentspace-ink"><i data-lucide="shield-check" aria-hidden="true"></i><span>Security Center</span></a>
            <a href="{{ route('admin.authentication-logs') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-rentspace-muted transition hover:bg-rentspace-paper hover:text-rentspace-ink"><i data-lucide="scroll-text" aria-hidden="true"></i><span>Authentication Logs</span></a>
            <a href="{{ route('account.settings') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-rentspace-muted transition hover:bg-rentspace-paper hover:text-rentspace-ink"><i data-lucide="settings" aria-hidden="true"></i><span>Settings</span></a>
        </nav>
        <div class="border-t border-rentspace-line p-3">
            <div class="flex items-center gap-3 rounded-lg px-3 py-2">
                <div class="grid size-8 place-items-center rounded-full bg-rentspace-green text-xs font-bold text-white">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div class="min-w-0"><p class="truncate text-sm font-semibold">{{ auth()->user()->name }}</p><p class="text-xs text-rentspace-muted">Super Admin</p></div>
            </div>
        </div>
    </div>
</aside>
