@props([
    'type' => 'info',
    'dismissible' => true,
    'message' => null,
    'class' => null,
])

@php
    $variants = [
        'success' => ['bg' => 'bg-emerald-50', 'border' => 'border-emerald-200/60', 'text' => 'text-emerald-700', 'icon' => 'text-emerald-500', 'iconName' => 'check-circle'],
        'error'   => ['bg' => 'bg-red-50', 'border' => 'border-red-200/60', 'text' => 'text-red-700', 'icon' => 'text-red-500', 'iconName' => 'circle-alert'],
        'warning' => ['bg' => 'bg-amber-50', 'border' => 'border-amber-200/60', 'text' => 'text-amber-700', 'icon' => 'text-amber-500', 'iconName' => 'triangle-alert'],
        'info'    => ['bg' => 'bg-blue-50', 'border' => 'border-blue-200/60', 'text' => 'text-blue-700', 'icon' => 'text-blue-500', 'iconName' => 'circle-info'],
    ];
    $variant = $variants[$type] ?? $variants['info'];
    $role = in_array($type, ['error', 'warning'], true) ? 'alert' : 'status';

    $baseClass = 'flex items-start gap-3 p-4 rounded-xl border ' . $variant['border'] . ' ' . $variant['bg'] . ' ' . $variant['text'];
    if ($class) {
        $baseClass .= ' ' . $class;
    }
@endphp

<div {{ $attributes->merge(['class' => $baseClass, 'role' => $role]) }}>
    <div class="flex-shrink-0 w-8 h-8 rounded-lg flex items-center justify-center {{ $variant['bg'] }} {{ $variant['icon'] }}">
        <i data-lucide="{{ $variant['iconName'] }}" class="w-5 h-5"></i>
    </div>

    <div class="flex-1 text-sm leading-relaxed">
        {{ $message ?? $slot }}
    </div>

    @if ($dismissible)
        <button type="button"
            class="flex-shrink-0 w-6 h-6 rounded-md {{ $variant['bg'] }} hover:opacity-70 transition focus:outline-none"
            onclick="this.closest('[role]').style.display='none'"
            aria-label="Tutup notifikasi">
            <i data-lucide="x" class="w-3.5 h-3.5"></i>
        </button>
    @endif
</div>

@if ($dismissible)
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    </script>
@endif
