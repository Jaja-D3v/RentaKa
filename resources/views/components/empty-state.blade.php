@props(['title', 'description' => null])
<div {{ $attributes->merge(['class' => 'grid min-h-52 place-items-center px-6 py-10 text-center']) }}>
    <div>
        <div class="mx-auto grid size-12 place-items-center rounded-xl bg-rentspace-lime/55 text-rentspace-green"><i data-lucide="inbox" aria-hidden="true"></i></div>
        <h2 class="mt-4 font-semibold text-rentspace-ink">{{ $title }}</h2>
        @if($description)<p class="mt-1 text-sm text-rentspace-muted">{{ $description }}</p>@endif
    </div>
</div>
