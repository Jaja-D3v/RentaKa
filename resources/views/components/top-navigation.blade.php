<header class="sticky top-0 z-30 h-16 border-b border-rentspace-line bg-white/95 backdrop-blur">
    <div class="flex h-full items-center justify-between px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-3">
            <button type="button" class="grid size-10 place-items-center rounded-lg border border-rentspace-line text-rentspace-muted lg:hidden" aria-label="Open navigation" data-mobile-menu-button>
                <i data-lucide="menu" aria-hidden="true"></i>
            </button>
            <div class="hidden items-center gap-2 text-sm sm:flex">
                <span class="text-rentspace-muted">Workspace</span>
                <i data-lucide="chevron-right" class="size-4" aria-hidden="true"></i>
                <span class="font-semibold text-rentspace-ink">Overview</span>
            </div>
        </div>
        <div class="flex items-center gap-2">
            @php($unreadNotifications = auth()->user()->unreadNotifications()->count())
            <a href="{{ route('notifications') }}" class="relative grid size-10 place-items-center rounded-lg border border-rentspace-line text-rentspace-muted transition hover:bg-rentspace-paper" aria-label="Notifications{{ $unreadNotifications ? ', '.$unreadNotifications.' unread' : '' }}"><i data-lucide="bell" aria-hidden="true"></i>@if($unreadNotifications)<span class="absolute -right-1 -top-1 grid min-w-5 place-items-center rounded-full bg-rentspace-green px-1 text-xs font-bold text-white">{{ min($unreadNotifications, 99) }}</span>@endif</a>
            <form method="post" action="{{ route('logout') }}" data-logout-form>
                @csrf
                <button type="submit" class="inline-flex h-10 items-center gap-2 rounded-lg border border-rentspace-line px-3 text-sm font-semibold text-rentspace-ink transition hover:bg-rentspace-paper">
                    <i data-lucide="log-out" aria-hidden="true"></i><span class="hidden sm:inline">Sign out</span>
                </button>
            </form>
        </div>
    </div>
    <div id="mobile-navigation" class="hidden border-t border-rentspace-line bg-white px-4 py-3 lg:hidden">
        <nav class="grid gap-1" aria-label="Mobile landlord navigation">
            <a href="{{ route('dashboard') }}" class="rounded-lg bg-rentspace-green px-3 py-2 text-sm font-semibold text-white">Overview</a>
            <a href="{{ route('landlord.properties') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-rentspace-muted">Properties</a>
            <a href="{{ route('landlord.listings') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-rentspace-muted">My listings</a>
            <a href="{{ route('landlord.maintenance') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-rentspace-muted">Maintenance</a>
            <a href="{{ route('landlord.leases') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-rentspace-muted">Leases</a>
            <a href="{{ route('landlord.invoices') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-rentspace-muted">Invoices</a>
            <a href="{{ route('landlord.tenants') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-rentspace-muted">Tenants</a>
            <a href="{{ route('landlord.reports') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-rentspace-muted">Reports</a>
            <a href="{{ route('account.settings') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-rentspace-muted">Settings</a>
        </nav>
    </div>
</header>
