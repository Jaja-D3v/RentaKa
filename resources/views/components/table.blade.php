<div {{ $attributes->merge(['class' => 'overflow-x-auto']) }}>
    <table class="min-w-full border-collapse text-left text-sm">
        {{ $slot }}
    </table>
</div>
