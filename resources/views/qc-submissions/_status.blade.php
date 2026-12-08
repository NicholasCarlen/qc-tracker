@php
    $colors = [
        'draft' => 'bg-gray-100 text-gray-700',
        'in_qc' => 'bg-blue-100 text-blue-800',
        'needs_revision' => 'bg-amber-100 text-amber-800',
        'approved' => 'bg-green-100 text-green-800',
    ];
@endphp

<span class="inline-block rounded px-2 py-0.5 text-xs font-medium {{ $colors[$status->value] }}">
    {{ ucfirst(str_replace('_', ' ', $status->value)) }}
</span>
