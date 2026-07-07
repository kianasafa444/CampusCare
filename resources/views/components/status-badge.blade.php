@php
    $styles = [
        'Pending' => 'bg-yellow-100 text-yellow-700',
        'On Progress' => 'bg-blue-100 text-blue-700',
        'Completed' => 'bg-teal-100 text-teal-700',
        'Rejected' => 'bg-red-100 text-red-700',
    ];
    $style = $styles[$status] ?? 'bg-gray-100 text-gray-700';
@endphp

<span class="px-2 py-1 rounded-full text-xs font-medium {{ $style }}">
    {{ $status }}
</span>
