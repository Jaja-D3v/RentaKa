<header class="sticky top-0 z-30 h-16 border-b border-rentspace-line bg-white/95 backdrop-blur">
    <div class="flex h-full items-center justify-between px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-3">
            <button type="button" class="grid size-10 place-items-center rounded-lg border border-rentspace-line text-rentspace-muted lg:hidden" aria-label="Open navigation" aria-expanded="false" data-mobile-menu-button>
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
</header>
<div class="mobile-navigation-drawer lg:hidden" data-mobile-navigation aria-hidden="true">
        <button type="button" class="mobile-navigation-drawer__overlay" data-mobile-navigation-close aria-label="Close navigation"></button>
        <aside class="mobile-navigation-drawer__panel" role="dialog" aria-modal="true" aria-label="Landlord navigation">
            <div class="flex h-16 shrink-0 items-center justify-between border-b border-rentspace-line px-5"><a href="{{ route('dashboard') }}" data-mobile-navigation-link><x-brand-logo class="brand-logo brand-logo-sidebar mobile-navigation-drawer__brand" /></a><button type="button" class="grid size-10 place-items-center rounded-lg text-rentspace-muted transition hover:bg-rentspace-paper" data-mobile-navigation-close aria-label="Close navigation"><i data-lucide="x" aria-hidden="true"></i></button></div>
            <nav class="flex-1 space-y-1 p-3" aria-label="Mobile landlord navigation">
                <a href="{{ route('dashboard') }}" data-mobile-navigation-link class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('dashboard') ? 'bg-rentspace-green text-white' : 'text-rentspace-muted hover:bg-rentspace-paper hover:text-rentspace-ink' }}"><i data-lucide="layout-dashboard" aria-hidden="true"></i><span>Overview</span></a>
                <a href="{{ route('landlord.properties') }}" data-mobile-navigation-link class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('landlord.properties') ? 'bg-rentspace-green text-white' : 'text-rentspace-muted hover:bg-rentspace-paper hover:text-rentspace-ink' }}"><i data-lucide="building-2" aria-hidden="true"></i><span>Properties</span></a>
                <a href="{{ route('landlord.listings') }}" data-mobile-navigation-link class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('landlord.listings') ? 'bg-rentspace-green text-white' : 'text-rentspace-muted hover:bg-rentspace-paper hover:text-rentspace-ink' }}"><i data-lucide="list" aria-hidden="true"></i><span>My listings</span></a>
                <a href="{{ route('landlord.maintenance') }}" data-mobile-navigation-link class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('landlord.maintenance') ? 'bg-rentspace-green text-white' : 'text-rentspace-muted hover:bg-rentspace-paper hover:text-rentspace-ink' }}"><i data-lucide="wrench" aria-hidden="true"></i><span>Maintenance</span></a>
                <a href="{{ route('landlord.leases') }}" data-mobile-navigation-link class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('landlord.leases') ? 'bg-rentspace-green text-white' : 'text-rentspace-muted hover:bg-rentspace-paper hover:text-rentspace-ink' }}"><i data-lucide="file-text" aria-hidden="true"></i><span>Leases</span></a>
                <a href="{{ route('landlord.invoices') }}" data-mobile-navigation-link class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('landlord.invoices') ? 'bg-rentspace-green text-white' : 'text-rentspace-muted hover:bg-rentspace-paper hover:text-rentspace-ink' }}"><i data-lucide="receipt-text" aria-hidden="true"></i><span>Invoices</span></a>
                <a href="{{ route('landlord.utilities') }}" data-mobile-navigation-link class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('landlord.utilities*') ? 'bg-rentspace-green text-white' : 'text-rentspace-muted hover:bg-rentspace-paper hover:text-rentspace-ink' }}"><i data-lucide="waves" aria-hidden="true"></i><span>Utility billing</span></a>
                <a href="{{ route('landlord.tenants') }}" data-mobile-navigation-link class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('landlord.tenants') ? 'bg-rentspace-green text-white' : 'text-rentspace-muted hover:bg-rentspace-paper hover:text-rentspace-ink' }}"><i data-lucide="users" aria-hidden="true"></i><span>Tenants</span></a>
                <a href="{{ route('landlord.reports') }}" data-mobile-navigation-link class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('landlord.reports') ? 'bg-rentspace-green text-white' : 'text-rentspace-muted hover:bg-rentspace-paper hover:text-rentspace-ink' }}"><i data-lucide="chart-no-axes-combined" aria-hidden="true"></i><span>Reports</span></a>
                <a href="{{ route('account.settings') }}" data-mobile-navigation-link class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('account.settings') ? 'bg-rentspace-green text-white' : 'text-rentspace-muted hover:bg-rentspace-paper hover:text-rentspace-ink' }}"><i data-lucide="settings" aria-hidden="true"></i><span>Settings</span></a>
            </nav>
            <div class="shrink-0 border-t border-rentspace-line p-3"><div class="flex items-center gap-3 rounded-lg px-3 py-2"><div class="grid size-8 shrink-0 place-items-center rounded-full bg-rentspace-lime text-xs font-bold text-rentspace-green">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div><div class="min-w-0 flex-1"><p class="truncate text-sm font-semibold">{{ auth()->user()->name }}</p><p class="truncate text-xs text-rentspace-muted">Landlord workspace</p></div><form method="post" action="{{ route('logout') }}" data-logout-form class="shrink-0">@csrf<button type="submit" class="grid size-9 place-items-center rounded-lg text-rentspace-muted transition hover:bg-rentspace-paper hover:text-rentspace-ink active:bg-rentspace-line focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rentspace-green" aria-label="Sign out"><i data-lucide="log-out" class="size-4" aria-hidden="true"></i></button></form></div></div>
        </aside>
    </div>
