@props([
    'caption' => null,
    'class' => null,
])

<div {{ $attributes->merge(['class' => 'overflow-x-auto rounded-xl border border-slate-200 ' . $class]) }}>
    @if ($caption)
        <caption class="sr-only">{{ $caption }}</caption>
    @endif

    <table class="min-w-full divide-y divide-slate-200">
        {{ $slot }}
    </table>
</div>
