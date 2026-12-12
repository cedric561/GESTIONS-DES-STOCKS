{{--
    Table Component
    Props:
    - columns: array of column definitions [{ key, label, sortable?, class?, format? }]
    - data: array of row objects
    - key: unique key field for rows (default: 'id')
    - striped: bool
    - hoverable: bool
    - bordered: bool
    - compact: bool
    - emptyMessage: string
    - sortField: current sort field
    - sortDirection: asc | desc
    - class: additional classes
    - onSort: callback function name (for JavaScript sorting)
--}}
@props([
    'columns' => [],
    'data' => [],
    'key' => 'id',
    'striped' => true,
    'hoverable' => true,
    'bordered' => true,
    'compact' => false,
    'emptyMessage' => 'Aucune donnée disponible',
    'sortField' => null,
    'sortDirection' => 'asc',
    'class' => '',
    'onSort' => null,
])

@php
    $tableClasses = 'w-full';
    $tableClasses .= $bordered ? ' border-collapse' : '';
    $tableClasses .= $class ? ' ' . $class : '';

    $thClasses = 'px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider bg-gray-50 border-b border-gray-200';
    $thClasses .= $compact ? ' py-2' : '';

    $tdClasses = 'px-4 py-3 text-sm text-gray-900 border-b border-gray-100';
    $tdClasses .= $compact ? ' py-2' : '';

    $trClasses = $hoverable ? 'hover:bg-gray-50' : '';
    $trClasses .= $striped ? ' odd:bg-gray-50/50' : '';
@endphp

<div class="overflow-x-auto {{ $attributes->class ?? '' }}">
    <table class="{{ $tableClasses }}" {{ $attributes->except(['class']) }}>
        <thead>
            <tr>
                @foreach($columns as $column)
                    <th
                        class="{{ $thClasses }} {{ $column['class'] ?? '' }}"
                        {{ isset($column['sortable']) && $column['sortable'] && $onSort ? 'data-sortable="true" data-sort-field="' . $column['key'] . '" style="cursor: pointer; user-select: none;"' : '' }}
                    >
                        <div class="flex items-center gap-2">
                            {{ $column['label'] }}
                            @if(isset($column['sortable']) && $column['sortable'] && $onSort)
                                @if($sortField === $column['key'])
                                    <svg class="w-4 h-4 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        @if($sortDirection === 'asc')
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
                                        @else
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 9l7 7 7-7"></path>
                                        @endif
                                    </svg>
                                @else
                                    <svg class="w-4 h-4 text-gray-300 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4M17 16V4m0 0l-4 4m4-4l4 4"></path>
                                    </svg>
                                @endif
                            @endif
                        </div>
                    </th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($data as $row)
                <tr class="{{ $trClasses }}" data-key="{{ $row[$key] ?? $loop->index }}">
                    @foreach($columns as $column)
                        <td class="{{ $tdClasses }} {{ $column['class'] ?? '' }}">
                            @php
                                $value = data_get($row, $column['key']);
                                $formatted = isset($column['format']) ? $column['format']($value, $row) : $value;
                            @endphp
                            {{ $formatted }}
                        </td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($columns) }}" class="px-4 py-12 text-center text-gray-500">
                        <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <p class="mt-2 text-sm">{{ $emptyMessage }}</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@push('scripts')
@if($onSort)
<script>
document.addEventListener('DOMContentLoaded', function() {
    const table = document.currentScript.closest('table');
    if (!table) return;

    table.querySelectorAll('th[data-sortable="true"]').forEach(th => {
        th.addEventListener('click', function() {
            const field = this.dataset.sortField;
            if (typeof window.{{ $onSort }} === 'function') {
                window.{{ $onSort }}(field);
            }
        });
    });
});
</script>
@endif
@endpush