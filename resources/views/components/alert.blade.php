@props(['type' => 'success'])

@php
    $styles = [
        'success' => 'border-green-300 bg-green-50 text-green-800',
        'status' => 'border-green-300 bg-green-50 text-green-800',
        'error' => 'border-red-300 bg-red-50 text-red-800',
    ];
    $alertClasses = $styles[$type] ?? 'border-green-300 bg-green-50 text-green-800';
@endphp

@if (session($type))
    <div role="alert" {{ $attributes->merge(['class' => "mb-4 rounded-md border px-4 py-3 text-sm {$alertClasses}"]) }}>
        {{ session($type) }}
    </div>
@endif