@extends('layouts.app')
@section('content')
<section class="mx-auto max-w-[1440px] px-4 pb-10 pt-14 sm:px-6 lg:px-8 lg:pb-16 lg:pt-20">
    <div class="grid items-center gap-10 rounded-xl border border-rentspace-line bg-white px-6 py-12 shadow-rentspace-card sm:px-10 lg:grid-cols-[minmax(0,1.1fr)_minmax(280px,.55fr)] lg:px-14 lg:py-16 rentspace-enter">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-rentspace-green">Apartment rentals, made simple</p>
            <h1 class="mt-4 max-w-3xl text-4xl font-semibold leading-[1.08] tracking-tight text-rentspace-ink sm:text-5xl lg:text-6xl">Find your <span class="text-rentspace-green">space.</span></h1>
            <p class="mt-5 max-w-xl text-base leading-7 text-rentspace-muted sm:text-lg">Thoughtfully managed apartments for every next chapter.</p>
            <form method="get" action="{{ route('home') }}" class="mt-8 flex max-w-xl flex-col gap-2 sm:flex-row">
                <label class="sr-only" for="city">Search by city</label>
                <div class="relative flex-1"><i data-lucide="search" class="absolute left-3 top-1/2 size-5 -translate-y-1/2 text-rentspace-muted" aria-hidden="true"></i><input id="city" name="city" value="{{ request('city') }}" placeholder="Search by city" class="min-h-12 w-full rounded-lg border border-rentspace-line bg-white pl-10 pr-3 text-rentspace-ink"></div>
                <x-button type="submit" class="min-h-12">Search homes</x-button>
            </form>
        </div>
        <div class="hidden min-h-64 rounded-xl border border-rentspace-line bg-rentspace-lime/45 p-6 lg:flex lg:items-end">
            <div><p class="text-xs font-bold uppercase tracking-wider text-rentspace-green">Available now</p><p class="mt-2 text-2xl font-semibold">{{ $listings->total() }} spaces</p></div>
        </div>
    </div>
</section>

<section class="mx-auto max-w-[1440px] px-4 pb-16 sm:px-6 lg:px-8">
    <div class="mb-6 flex items-end justify-between gap-4"><div><p class="text-xs font-bold uppercase tracking-[0.16em] text-rentspace-green">Available now</p><h2 class="mt-2 text-2xl font-semibold tracking-tight sm:text-3xl">Spaces worth coming home to</h2></div></div>
    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        @forelse($listings as $listing)
            <article class="group overflow-hidden rounded-xl border border-rentspace-line bg-white shadow-rentspace-card transition duration-200 hover:-translate-y-0.5 hover:border-rentspace-muted/50 rentspace-enter">
                @php($cover = $listing->unit->images->firstWhere('is_primary', true) ?: $listing->unit->images->first())
                @if($cover)<img class="h-44 w-full border-b border-rentspace-line object-cover" src="{{ route('media.apartments.show', $cover) }}" alt="{{ $cover->alt_text ?: $listing->title }}">@else<div class="grid h-44 place-items-center border-b border-rentspace-line bg-rentspace-lime/35"><div class="grid size-14 place-items-center rounded-full bg-white text-rentspace-green shadow-rentspace-card"><i data-lucide="building-2" aria-hidden="true"></i></div></div>@endif
                <div class="p-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-rentspace-green">{{ $listing->unit->property->city }}</p>
                    <h3 class="mt-2 line-clamp-2 text-lg font-semibold">{{ $listing->title }}</h3>
                    <p class="mt-2 text-sm text-rentspace-muted">{{ $listing->unit->bedrooms }} {{ \Illuminate\Support\Str::plural('bedroom', $listing->unit->bedrooms) }} · <strong class="text-rentspace-ink">₱{{ number_format($listing->unit->monthly_rent_centavos/100,2) }}</strong>/month</p>
                    <div class="mt-5 flex flex-wrap gap-3"><a href="{{ route('listings.show',$listing) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-rentspace-green">View apartment<i data-lucide="arrow-right" class="size-4 transition group-hover:translate-x-0.5" aria-hidden="true"></i></a>@if($listing->unit->property->latitude !== null && $listing->unit->property->longitude !== null)<a href="{{ route('listings.show',$listing) }}#location-map" class="inline-flex items-center gap-1 text-sm font-semibold text-rentspace-ink">View map</a>@else<span class="text-sm text-rentspace-muted">Map unavailable</span>@endif</div>
                </div>
            </article>
        @empty
            <div class="md:col-span-2 xl:col-span-3"><x-card><x-empty-state title="No available apartments" description="Try another city or check again later." /></x-card></div>
        @endforelse
    </div>
    @if($listings->hasPages())<div class="mt-8">{{ $listings->links() }}</div>@endif
</section>
@endsection
