@props(['type' => 'edit'])

<button type="button" {{ $attributes->class([
    'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold transition',
    'bg-blue-50 text-blue-700 hover:bg-blue-100' => $type === 'edit',
    'bg-red-50 text-red-700 hover:bg-red-100' => $type === 'delete',
]) }}>
    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        @if ($type === 'delete')
            <path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14M10 11v5M14 11v5"/>
        @else
            <path d="M12 20h9M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4z"/>
        @endif
    </svg>
    {{ $slot }}
</button>