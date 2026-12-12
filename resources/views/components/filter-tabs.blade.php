{{--
    Segmented tabs used above every list (one look everywhere).

    <x-filter-tabs label="Filter by status" :tabs="[
        ['label' => 'Pending', 'href' => route('users.index', ['status' => 'pending']), 'active' => true, 'count' => 3, 'alert' => true],
        ['label' => 'All',     'href' => route('users.index', ['status' => 'all']),     'active' => false, 'count' => 9],
    ]" />

    count (optional) shows a number pill; alert = true makes that pill amber (needs attention).
--}}
@props(['tabs' => [], 'label' => 'Filter'])

<nav class="inline-flex max-w-full flex-wrap gap-1 rounded-control bg-slate-100 p-1" aria-label="{{ $label }}">
    @foreach ($tabs as $tab)
        @php
            $on = (bool) ($tab['active'] ?? false);
            $hasCount = array_key_exists('count', $tab) && $tab['count'] !== null;
            $alert = ($tab['alert'] ?? false) && ($tab['count'] ?? 0) > 0;
        @endphp
        <a href="{{ $tab['href'] }}"
           @if ($on) aria-current="page" @endif
           @class([
               'inline-flex items-center gap-2 rounded-lg px-3 py-1.5 text-sm font-bold transition',
               'bg-surface text-primary-700 shadow-sm' => $on,
               'text-slate-600 hover:text-slate-900' => ! $on,
           ])>
            {{ $tab['label'] }}
            @if ($hasCount)
                <span @class([
                    'rounded-full px-2 py-0.5 text-[11px] font-extrabold',
                    'bg-warning-100 text-warning-800' => $alert,
                    'bg-slate-200 text-slate-700' => ! $alert,
                ])>{{ $tab['count'] }}</span>
            @endif
        </a>
    @endforeach
</nav>
