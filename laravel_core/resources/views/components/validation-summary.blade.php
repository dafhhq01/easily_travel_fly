@props([
    'title' => null,
    'class' => null,
])

@if ($errors->any())
    <div {{ $attributes->merge(['class' => 'rounded-xl border border-red-200 bg-red-50 text-red-700 p-4 ' . $class, 'role' => 'alert']) }}>
        @if ($title)
            <h3 class="text-sm font-extrabold tracking-tight mb-2 flex items-center gap-1.5">
                <i data-lucide="circle-alert" class="w-4 h-4 text-red-500 flex-shrink-0"></i>
                {{ $title }}
            </h3>
        @endif

        <ul class="list-disc list-inside text-sm space-y-1 leading-relaxed">
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif
