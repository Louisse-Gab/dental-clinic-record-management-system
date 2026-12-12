{{--
    Standard list table: toolbar (filters + search) on top, table, pagination below.

    <x-data-table :search="true" search-placeholder="Search patients...">
        <x-slot name="filters"> ...status tabs... </x-slot>   (optional, left of the search box)
        <x-slot name="head">
            <th>Name</th> <th>Contact</th> <th class="text-right">Actions</th>
        </x-slot>

        @forelse ($patients as $patient)
            <tr> <td>...</td> </tr>
        @empty
            <tr><td colspan="3"><x-empty-state icon="users" title="No patients yet" /></td></tr>
        @endforelse

        <x-slot name="footer">{{ $patients->links() }}</x-slot>
    </x-data-table>

    The search box submits ?search=... to the current page.
    On phones the rows show as stacked cards (labels come from the <th> titles).
--}}
@props(['search' => false, 'searchPlaceholder' => 'Search...'])

<div {{ $attributes->merge(['class' => 'overflow-hidden rounded-card border border-line bg-surface shadow-sm']) }}>
    @if ($search || isset($toolbar) || isset($filters))
        {{-- Row 1: tabs. Row 2: search box + dropdown filters. Same order on every page. --}}
        <div class="space-y-3 border-b border-slate-100 p-4">
            @isset($filters)
                <div class="flex flex-wrap items-center gap-2">{{ $filters }}</div>
            @endisset

            @if ($search || isset($toolbar))
                <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center">
                    @if ($search)
                        <form method="GET" class="relative w-full sm:w-80">
                            {{-- keep the other filters (e.g. ?status=) when searching --}}
                            @foreach (request()->except(['search', 'page']) as $key => $value)
                                @if (is_scalar($value))
                                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                @endif
                            @endforeach
                            <label for="table-search" class="sr-only">{{ $searchPlaceholder }}</label>
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-500">
                                <x-icon name="search" class="size-4" />
                            </span>
                            <input id="table-search" type="search" name="search" value="{{ request('search') }}" placeholder="{{ $searchPlaceholder }}"
                                class="block w-full rounded-control border-slate-300 py-2 pl-9 pr-3 text-sm placeholder:text-slate-400 focus:border-primary-500 focus:ring-4 focus:ring-primary-100">
                        </form>
                    @endif

                    @isset($toolbar)
                        <div class="flex flex-wrap items-center gap-2">{{ $toolbar }}</div>
                    @endisset
                </div>
            @endif
        </div>
    @endif

    {{--
        If the table is wider than its box (phones, tablets, narrow windows), each row
        turns into a stacked card (class dt-stacked, see app.css). Column titles are
        copied into data-label so every value keeps its label. Re-checked on resize.
    --}}
    <div class="overflow-x-auto">
        <table class="dt-responsive min-w-full text-left text-sm"
               x-data
               x-init="
                   const labels = [...$el.querySelectorAll('thead th')].map(th => th.textContent.trim());
                   $el.querySelectorAll('tbody tr').forEach(tr => [...tr.children].forEach((td, i) => {
                       if (! labels[i] || td.hasAttribute('colspan')) return;
                       td.dataset.label = labels[i];
                       // keep the cell's content together (one block on the right of the label)
                       const value = document.createElement('div');
                       value.className = 'dt-value';
                       while (td.firstChild) value.appendChild(td.firstChild);
                       td.appendChild(value);
                   }));

                   const box = $el.parentElement;
                   let lastWidth = 0;
                   const fit = () => {
                       if (box.clientWidth === lastWidth) return;
                       lastWidth = box.clientWidth;
                       $el.classList.remove('dt-stacked');
                       if ($el.scrollWidth > box.clientWidth + 1) $el.classList.add('dt-stacked');
                   };
                   fit();
                   new ResizeObserver(fit).observe(box);
               ">
            <thead class="bg-slate-50 text-xs font-extrabold uppercase tracking-wide text-slate-600 [&_th]:whitespace-nowrap [&_th]:px-5 [&_th]:py-3">
                <tr>{{ $head }}</tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700 [&_td]:px-5 [&_td]:py-3.5 [&_tr:hover]:bg-primary-50/40">
                {{ $slot }}
            </tbody>
        </table>
    </div>

    @isset($footer)
        <div class="border-t border-slate-100 px-5 py-3">{{ $footer }}</div>
    @endisset
</div>
