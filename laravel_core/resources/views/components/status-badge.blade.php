@props([
    'status' => null,
    'size' => 'md',
    'class' => null,
])

@php
    $normalizedStatus = strtolower(trim((string) $status));

    $variants = [
        // Payment status (+ alias/legacy)
        'pending'         => ['bg' => 'bg-amber-50', 'border' => 'border-amber-100', 'text' => 'text-amber-600', 'label' => 'Menunggu Pembayaran'],
        'pending payment' => ['bg' => 'bg-amber-50', 'border' => 'border-amber-100', 'text' => 'text-amber-600', 'label' => 'Menunggu Pembayaran'],
        'unpaid'          => ['bg' => 'bg-amber-50', 'border' => 'border-amber-100', 'text' => 'text-amber-600', 'label' => 'Menunggu Pembayaran'],
        'paid'            => ['bg' => 'bg-emerald-50', 'border' => 'border-emerald-100', 'text' => 'text-emerald-600', 'label' => 'Lunas'],
        'success'         => ['bg' => 'bg-emerald-50', 'border' => 'border-emerald-100', 'text' => 'text-emerald-600', 'label' => 'Lunas'],
        'settlement'      => ['bg' => 'bg-emerald-50', 'border' => 'border-emerald-100', 'text' => 'text-emerald-600', 'label' => 'Lunas'],
        'failed'          => ['bg' => 'bg-red-50', 'border' => 'border-red-100', 'text' => 'text-red-600', 'label' => 'Gagal'],
        'deny'            => ['bg' => 'bg-red-50', 'border' => 'border-red-100', 'text' => 'text-red-600', 'label' => 'Gagal'],
        'expired'         => ['bg' => 'bg-slate-100', 'border' => 'border-slate-200', 'text' => 'text-slate-600', 'label' => 'Kedaluwarsa'],
        'refunded'        => ['bg' => 'bg-slate-100', 'border' => 'border-slate-200', 'text' => 'text-slate-600', 'label' => 'Dikembalikan'],
        // Fulfillment status (+ alias/legacy)
        'awaiting_ticket' => ['bg' => 'bg-amber-50', 'border' => 'border-amber-100', 'text' => 'text-amber-600', 'label' => 'Menunggu Tiket'],
        'ticket_uploaded' => ['bg' => 'bg-blue-50', 'border' => 'border-blue-100', 'text' => 'text-blue-600', 'label' => 'Tiket Diupload'],
        'completed'       => ['bg' => 'bg-emerald-50', 'border' => 'border-emerald-100', 'text' => 'text-emerald-600', 'label' => 'Selesai'],
        'cancelled'       => ['bg' => 'bg-red-50', 'border' => 'border-red-100', 'text' => 'text-red-600', 'label' => 'Dibatalkan'],
        'cancel'          => ['bg' => 'bg-red-50', 'border' => 'border-red-100', 'text' => 'text-red-600', 'label' => 'Dibatalkan'],
    ];

    $variant = $variants[$normalizedStatus] ?? [
        'bg' => 'bg-slate-100',
        'border' => 'border-slate-200',
        'text' => 'text-slate-600',
        'label' => $normalizedStatus !== '' ? ucfirst(str_replace('_', ' ', $normalizedStatus)) : '-',
    ];

    $sizes = [
        'xs' => 'text-[9px] px-2 py-0.5',
        'sm' => 'text-[10px] px-2.5 py-1',
        'md' => 'text-[10px] font-bold px-3 py-1.5',
        'lg' => 'text-xs font-bold px-3.5 py-2',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
@endphp

<span {{ $attributes->merge(['class' => trim('inline-flex items-center whitespace-nowrap rounded-full border ' . $variant['border'] . ' ' . $variant['bg'] . ' ' . $variant['text'] . ' ' . $sizeClass . ' ' . ($class ?? ''))]) }}>
    {{ $variant['label'] }}
</span>