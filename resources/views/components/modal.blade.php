@props(['title', 'id'])
<dialog id="{{ $id }}" {{ $attributes->merge(['class' => 'm-auto w-[calc(100%-2rem)] max-w-lg rounded-xl border border-rentspace-line bg-white p-0 text-rentspace-ink shadow-rentspace-card backdrop:bg-rentspace-ink/30']) }}>
    <div class="flex items-center justify-between border-b border-rentspace-line px-5 py-4">
        <h2 class="font-semibold">{{ $title }}</h2>
        <button type="button" class="grid size-9 place-items-center rounded-lg text-rentspace-muted transition hover:bg-rentspace-paper" onclick="document.getElementById('{{ $id }}').close()" aria-label="Close dialog">
            <i data-lucide="x" aria-hidden="true"></i>
        </button>
    </div>
    <div class="p-5">{{ $slot }}</div>
</dialog>
