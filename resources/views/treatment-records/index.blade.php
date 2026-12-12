<x-app-layout>
    <x-slot name="title">Treatment Records</x-slot>

    <x-slot name="header">
        <x-page-header :title="$user->isDentist() ? 'My Treatment Records' : 'Treatment Records'"
                       :subtitle="$user->isDentist() ? 'Procedures you have done for your patients.' : 'Procedures done for each patient, with the dentist who did them.'">
            <x-slot name="actions">
                <x-link-button :href="route('treatment-records.create')" icon="plus">Add Treatment</x-link-button>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="px-4 py-6 sm:px-6 lg:px-8">
        <x-data-table :search="true" search-placeholder="Search patient, treatment or details...">

            <x-slot name="toolbar">
                <form method="GET" class="flex items-center gap-2">
                    @foreach (request()->only(['search']) as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach
                    <label for="type-filter" class="sr-only">Filter by treatment</label>
                    <select id="type-filter" name="type" onchange="this.form.submit()"
                            class="rounded-control border-slate-300 py-2 pr-9 text-sm focus:border-primary-500 focus:ring-4 focus:ring-primary-100">
                        <option value="">All treatments</option>
                        @foreach ($types as $type)
                            <option value="{{ $type }}" @selected(request('type') === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                </form>
            </x-slot>

            <x-slot name="head">
                <th>Date</th>
                <th>Patient</th>
                <th>Treatment</th>
                <th>Dentist</th>
                <th class="text-right">Actions</th>
            </x-slot>

            @forelse ($records as $record)
                <tr>
                    <td class="whitespace-nowrap">
                        <div class="font-bold text-slate-800">{{ $record->treatment_date->format('M j, Y') }}</div>
                        <div class="text-xs text-slate-500">{{ $record->treatment_date->diffForHumans() }}</div>
                    </td>
                    <td>
                        @if ($record->patient)
                            <a href="{{ route('patients.show', $record->patient) }}" class="font-extrabold text-slate-800 hover:text-primary-700">{{ $record->patient->patient_name }}</a>
                        @else
                            <span class="text-slate-500">Unknown patient</span>
                        @endif
                    </td>
                    <td class="max-w-md">
                        <x-badge color="sky">{{ $record->treatment_type }}</x-badge>
                        <p class="mt-1 text-xs text-slate-600">{{ \Illuminate\Support\Str::limit($record->treatment_details, 90) }}</p>
                    </td>
                    <td class="whitespace-nowrap">{{ $record->dentist->dentist_name ?? '—' }}</td>
                    <td>
                        <x-table-actions
                            :edit="route('treatment-records.edit', $record)"
                            :delete="$user->isAdmin() ? route('treatment-records.destroy', $record) : null"
                            :item="$record->treatment_type.' of '.($record->patient->patient_name ?? 'this patient')" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        <x-empty-state icon="clipboard"
                            :title="request('search') || request('type') ? 'No records match your search' : 'No treatment records yet'"
                            message="Recorded treatments will appear here.">
                            <x-link-button :href="route('treatment-records.create')" icon="plus">Add Treatment</x-link-button>
                        </x-empty-state>
                    </td>
                </tr>
            @endforelse

            @if ($records->hasPages())
                <x-slot name="footer">{{ $records->links() }}</x-slot>
            @endif
        </x-data-table>
    </div>
</x-app-layout>
