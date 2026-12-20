@props([
    'caption' => null,
    'class' => null,
])

<div {{ $attributes->merge(['class' => trim('overflow-x-auto w-full ' . ($class ?? ''))]) }}>
    <table class="w-full text-left text-xs border-collapse">
        @if ($caption)
            <caption class="sr-only">{{ $caption }}</caption>
        @endif
        {{ $slot }}
    </table>
</div>