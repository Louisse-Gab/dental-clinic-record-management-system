<x-app-layout>
    <x-slot name="title">Appointments</x-slot>

    @php
        // Admins and dentists can edit any appointment; employees only add and view.
        $canChange = $user->hasRole('admin', 'dentist');
    @endphp

    <x-slot name="header">
        <x-page-header :title="$mine ? 'My Appointments' : 'Appointments'"
                       :subtitle="$user->isEmployee() ? 'Book appointments and check the clinic schedule.' : 'Schedule, reschedule and track patient visits.'">
            <x-slot name="actions">
                <x-link-button :href="route('appointments.create')" icon="plus">New Appointment</x-link-button>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="px-4 py-6 sm:px-6 lg:px-8">
        @if ($mine && ! $myDentistId)
            <div class="mb-4 flex items-start gap-2 rounded-card border border-warning-200 bg-warning-50 px-4 py-3 text-sm text-warning-900">
                <x-icon name="warning" class="mt-0.5 size-5 shrink-0" />
                Your account is not linked to a dentist record yet, so no appointments can be shown. Ask the clinic admin to update your account.
            </div>
        @endif

        <x-data-table :search="true" search-placeholder="Search patient or purpose...">
            <x-slot name="filters">
                @if ($user->isDentist())
                    <x-filter-tabs label="Whose appointments" :tabs="collect(['mine' => 'My Appointments', 'all' => 'All Appointments'])->map(fn ($label, $key) => [
                        'label' => $label,
                        'href' => route('appointments.index', array_filter(['scope' => $key, 'view' => $view, 'search' => request('search')])),
                        'active' => ($key === 'mine') === $mine,
                    ])->values()->all()" />
                @endif

                <x-filter-tabs label="Filter appointments" :tabs="collect($views)->map(fn ($label, $key) => [
                    'label' => $label,
                    'href' => route('appointments.index', array_filter([
                        'view' => $key,
                        'scope' => $user->isDentist() && ! $mine ? 'all' : null,
                        'dentist' => $dentistId && ! $mine ? $dentistId : null,
                        'search' => request('search'),
                    ])),
                    'active' => $view === $key,
                    'count' => $counts[$key],
                    'alert' => $key === 'today',
                ])->values()->all()" />
            </x-slot>

            @unless ($mine)
                <x-slot name="toolbar">
                    <form method="GET" class="flex items-center gap-2">
                        <input type="hidden" name="view" value="{{ $view }}">
                        @if ($user->isDentist())
                            <input type="hidden" name="scope" value="all">
                        @endif
                        @if (request('search'))
                            <input type="hidden" name="search" value="{{ request('search') }}">
                        @endif
                        <label for="dentist-filter" class="sr-only">Filter by dentist</label>
                        <select id="dentist-filter" name="dentist" onchange="this.form.submit()"
                                class="rounded-control border-slate-300 py-2 pr-9 text-sm focus:border-primary-500 focus:ring-4 focus:ring-primary-100">
                            <option value="">All dentists</option>
                            @foreach ($dentists as $id => $name)
                                <option value="{{ $id }}" @selected((int) $dentistId === (int) $id)>{{ $name }}</option>
                            @endforeach
                        </select>
                    </form>
                </x-slot>
            @endunless

            <x-slot name="head">
                <th>Date &amp; Time</th>
                <th>Patient</th>
                <th>Purpose</th>
                @unless ($mine)
                    <th>Dentist</th>
                @endunless
                <th>Status</th>
                <th class="text-right">Actions</th>
            </x-slot>

            @forelse ($appointments as $appointment)
                @php
                    $date = $appointment->appointment_date;
                    [$tag, $color] = $appointment->statusTag();
                @endphp
                <tr>
                    <td class="whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            <div class="flex w-12 shrink-0 flex-col items-center rounded-control bg-primary-50 py-1 text-primary-700">
                                <span class="text-[10px] font-extrabold uppercase">{{ $date->format('M') }}</span>
                                <span class="font-display text-lg font-extrabold leading-none">{{ $date->format('d') }}</span>
                            </div>
                            <div>
                                <div class="font-bold text-slate-800">{{ $date->format('g:i A') }}</div>
                                <div class="text-xs text-slate-500">{{ $date->format('D, Y') }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        @if ($appointment->patient)
                            <a href="{{ route('patients.show', $appointment->patient) }}" class="font-extrabold text-slate-800 hover:text-primary-700">{{ $appointment->patient->patient_name }}</a>
                        @else
                            <span class="text-slate-500">Unknown patient</span>
                        @endif
                    </td>
                    <td class="max-w-64 text-slate-600">{{ \Illuminate\Support\Str::limit($appointment->purpose_of_appointment, 70) }}</td>
                    @unless ($mine)
                        <td class="whitespace-nowrap">{{ $appointment->dentist->dentist_name ?? '—' }}</td>
                    @endunless
                    <td><x-badge :color="$color">{{ $tag }}</x-badge></td>
                    <td>
                        <div class="flex flex-wrap items-center justify-end gap-1.5">
                            <x-appointment-done :appointment="$appointment" />
                            @if ($canChange)
                                <x-table-actions
                                    :edit="route('appointments.edit', $appointment)"
                                    :delete="$user->isAdmin() ? route('appointments.destroy', $appointment) : null"
                                    :item="'the appointment of '.($appointment->patient->patient_name ?? 'this patient')" />
                            @else
                                <span class="text-xs text-slate-400">View only</span>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $mine ? 5 : 6 }}">
                        <x-empty-state icon="calendar"
                            :title="request('search') ? 'No appointments match your search' : 'No '.strtolower($views[$view]).' appointments'"
                            message="Booked appointments will appear here.">
                            <x-link-button :href="route('appointments.create')" icon="plus">New Appointment</x-link-button>
                        </x-empty-state>
                    </td>
                </tr>
            @endforelse

            @if ($appointments->hasPages())
                <x-slot name="footer">{{ $appointments->links() }}</x-slot>
            @endif
        </x-data-table>
    </div>
</x-app-layout>
