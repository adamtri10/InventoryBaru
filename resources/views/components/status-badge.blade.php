@props(['status'])

@php
    $class = match ($status) {
        'aktif', 'paid' => 'bg-success',
        'pending' => 'bg-warning',
        'failed', 'cancelled', 'nonaktif' => 'bg-danger',
        'expired' => 'bg-primary',
        default => 'bg-primary',
    };
@endphp

<span {{ $attributes->merge(['class' => 'badge '.$class]) }}>{{ ucfirst($status) }}</span>
