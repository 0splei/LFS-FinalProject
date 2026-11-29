@props(['status' => 'pending'])

@php
    $classes = 'inline-block rounded-full border px-2 py-1 text-xs font-medium';

    if ($status === 'pending') {
        $classes .= ' bg-gray-500/10 text-gray-500 border-gray-500/20';
    }

    if ($status === 'in_progress') {
        $classes .= ' bg-yellow-500/10 text-yellow-500 border-yellow-500/20';
    }

    if ($status === 'completed') {
        $classes .= ' bg-green-500/10 text-green-500 border-green-500/20';
    }

@endphp

<span {{ $attributes(['class' => $classes]) }}>
    {{ $slot }}
</span>
