@props(['title', 'eyebrow' => null, 'description' => null, 'breadcrumbs' => null])
<header class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        @if($breadcrumbs)<nav aria-label="Breadcrumb" class="mb-3 flex items-center gap-2 text-xs text-rentspace-muted">{{ $breadcrumbs }}</nav>@endif
        @if($eyebrow)<p class="mb-2 text-xs font-bold uppercase tracking-[0.16em] text-rentspace-green">{{ $eyebrow }}</p>@endif
        <h1 class="text-2xl font-semibold tracking-tight text-rentspace-ink sm:text-[32px]">{{ $title }}</h1>
        @if($description)<p class="mt-2 max-w-2xl text-sm leading-6 text-rentspace-muted">{{ $description }}</p>@endif
    </div>
    @isset($actions)<div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>@endisset
</header>
