<header class="sticky top-0 z-30 h-16 border-b border-rentspace-line bg-white/95 backdrop-blur">
    <div class="flex h-full items-center justify-between px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-3">
            <button type="button" class="grid size-10 place-items-center rounded-lg border border-rentspace-line text-rentspace-muted lg:hidden" aria-label="Open tenant navigation" data-mobile-menu-button><i data-lucide="menu" aria-hidden="true"></i></button>
            <div class="hidden items-center gap-2 text-sm sm:flex"><span class="text-rentspace-muted">Tenant portal</span><i data-lucide="chevron-right" class="size-4" aria-hidden="true"></i><span class="font-semibold">Overview</span></div>
        </div>
        <div class="flex items-center gap-2"><a href="{{ route('notifications') }}" class="grid size-10 place-items-center rounded-lg border border-rentspace-line text-rentspace-muted" aria-label="Notifications"><i data-lucide="bell" aria-hidden="true"></i></a><form method="post" action="{{ route('logout') }}" data-logout-form>@csrf<button type="submit" class="inline-flex h-10 items-center gap-2 rounded-lg border border-rentspace-line px-3 text-sm font-semibold transition hover:bg-rentspace-paper"><i data-lucide="log-out" aria-hidden="true"></i><span class="hidden sm:inline">Sign out</span></button></form></div>
    </div>
    <div id="mobile-navigation" class="hidden border-t border-rentspace-line bg-white px-4 py-3 lg:hidden">
        <nav class="grid gap-1" aria-label="Mobile tenant navigation"><a href="{{ route('dashboard') }}" class="rounded-lg px-3 py-2 text-sm font-semibold">Overview</a><a href="{{ route('tenant.maintenance') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-rentspace-muted">Maintenance</a><a href="{{ route('tenant.leases') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-rentspace-muted">Lease</a><a href="{{ route('account.settings') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-rentspace-muted">Settings</a></nav>
    </div>
</header>
