<x-app-layout>
    <x-slot name="title">Patients</x-slot>

    @php $canEdit = auth()->user()->hasRole('admin', 'dentist'); @endphp

    <x-slot name="header">
        <x-page-header title="Patients" :subtitle="number_format($total).' registered '.\Illuminate\Support\Str::plural('patient', $total)">
            <x-slot name="actions">
                <x-link-button :href="route('patients.create')" icon="plus">Add Patient</x-link-button>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="px-4 py-6 sm:px-6 lg:px-8">
        <x-data-table :search="true" search-placeholder="Search name, contact or address...">
            <x-slot name="filters">
                <x-filter-tabs label="Filter by gender" :tabs="collect(['' => 'All'] + array_combine($genders, $genders))->map(fn ($label, $value) => [
                    'label' => $label,
                    'href' => route('patients.index', array_filter(['gender' => $value, 'search' => request('search')])),
                    'active' => (string) $gender === (string) $value,
                ])->values()->all()" />
            </x-slot>

            <x-slot name="head">
                <th>Patient</th>
                <th>Age / Gender</th>
                <th>Contact</th>
                <th>Address</th>
                <th>Records</th>
                <th class="text-right">Actions</th>
            </x-slot>

            @forelse ($patients as $patient)
                <tr>
                    <td>
                        <a href="{{ route('patients.show', $patient) }}" class="group flex items-center gap-3">
                            <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-primary-100 text-xs font-extrabold text-primary-700">
                                {{ \Illuminate\Support\Str::upper(collect(explode(' ', $patient->patient_name))->filter()->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('')) }}
                            </span>
                            <span>
                                <span class="block font-extrabold text-slate-800 group-hover:text-primary-700">{{ $patient->patient_name }}</span>
                                <span class="block text-xs text-slate-500">ID #{{ str_pad($patient->patient_id, 4, '0', STR_PAD_LEFT) }}</span>
                            </span>
                        </a>
                    </td>
                    <td class="whitespace-nowrap">
                        {{ $patient->date_of_birth?->age }} yrs
                        <span class="text-slate-500">· {{ $patient->gender }}</span>
                    </td>
                    <td class="whitespace-nowrap">{{ $patient->contact_information ?: '—' }}</td>
                    <td class="max-w-56 truncate text-slate-600" title="{{ $patient->address }}">{{ $patient->address ?: '—' }}</td>
                    <td class="whitespace-nowrap text-xs text-slate-600">
                        {{ $patient->appointments_count }} {{ \Illuminate\Support\Str::plural('appointment', $patient->appointments_count) }}
                        @if ($canEdit)
                            <br>{{ $patient->treatment_records_count }} {{ \Illuminate\Support\Str::plural('treatment', $patient->treatment_records_count) }}
                        @endif
                    </td>
                    <td>
                        <x-table-actions
                            :view="route('patients.show', $patient)"
                            :edit="$canEdit ? route('patients.edit', $patient) : null"
                            :delete="auth()->user()->isAdmin() ? route('patients.destroy', $patient) : null"
                            :item="$patient->patient_name" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        <x-empty-state icon="users"
                            :title="request('search') || $gender ? 'No patients match your search' : 'No patients yet'"
                            :message="request('search') || $gender ? 'Try a different name or filter.' : 'Add your first patient to get started.'">
                            @unless (request('search') || $gender)
                                <x-link-button :href="route('patients.create')" icon="plus">Add Patient</x-link-button>
                            @endunless
                        </x-empty-state>
                    </td>
                </tr>
            @endforelse

            @if ($patients->hasPages())
                <x-slot name="footer">{{ $patients->links() }}</x-slot>
            @endif
        </x-data-table>
    </div>
</x-app-layout>
