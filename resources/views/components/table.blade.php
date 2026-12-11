<div {{ $attributes->merge(['class' => 'overflow-x-auto overscroll-x-contain [scrollbar-width:thin]']) }}>
    <table class="min-w-full border-collapse text-left text-sm">
        {{ $slot }}
    </table>
</div>
