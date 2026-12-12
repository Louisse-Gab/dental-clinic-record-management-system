<x-app-layout>
    @php $back = \App\Support\BackLink::resolve(route('patients.index'), 'Patients'); @endphp

    <x-slot name="title">{{ $patient->patient_name }}</x-slot>

    @php
        $canEdit = $user->hasRole('admin', 'dentist');
        $patientCode = '#'.str_pad($patient->patient_id, 4, '0', STR_PAD_LEFT);
        $upcoming = $appointments->filter(fn ($a) => $a->appointment_date->gte(now()->startOfDay()));
        $initials = \Illuminate\Support\Str::upper(collect(explode(' ', $patient->patient_name))->filter()->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode(''));
    @endphp

    <x-slot name="header">
        <x-page-header :title="$patient->patient_name" :eyebrow="'Patient Record · '.$patientCode">
            <x-slot name="actions">
                <x-link-button :href="$back['url']" variant="secondary" icon="arrow-left">Back to {{ $back['label'] }}</x-link-button>
                @if (Route::has('appointments.create'))
                    <x-link-button :href="route('appointments.create', ['patient' => $patient->patient_id])" variant="secondary" icon="calendar">Book Appointment</x-link-button>
                @endif
                @if ($canEdit && Route::has('treatment-records.create'))
                    <x-link-button :href="route('treatment-records.create', ['patient' => $patient->patient_id])" variant="secondary" icon="clipboard">Add Treatment</x-link-button>
                @endif
                @if ($canEdit)
                    <x-link-button :href="route('patients.edit', $patient)" icon="pencil">Edit</x-link-button>
                @endif
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="grid gap-6 px-4 py-6 sm:px-6 lg:px-8 xl:grid-cols-3">

        {{-- Left: patient details --}}
        <div class="space-y-6">
            <x-card :padding="false">
                <div class="flex items-center gap-4 border-b border-slate-100 p-6">
                    <span class="flex size-14 shrink-0 items-center justify-center rounded-2xl bg-primary-700 font-display text-xl font-extrabold text-white">{{ $initials }}</span>
                    <div>
                        <div class="font-display text-lg font-extrabold text-slate-900">{{ $patient->patient_name }}</div>
                        <div class="text-sm text-slate-500">{{ $patient->date_of_birth->age }} years old · {{ $patient->gender }}</div>
                    </div>
                </div>

                <dl class="divide-y divide-slate-100 text-sm">
                    @foreach ([
                        ['calendar', 'Date of Birth', $patient->date_of_birth->format('F j, Y')],
                        ['phone', 'Contact Number', $patient->contact_information ?: 'Not provided'],
                        ['home', 'Address', $patient->address ?: 'Not provided'],
                        ['clock', 'Registered', $patient->created_at?->format('F j, Y') ?? '—'],
                    ] as [$icon, $label, $value])
                        <div class="flex gap-3 px-4 py-3.5 sm:px-6">
                            <x-icon :name="$icon" class="mt-0.5 size-5 shrink-0 text-slate-400" />
                            <div class="min-w-0">
                                <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">{{ $label }}</dt>
                                <dd class="mt-0.5 break-words font-semibold text-slate-800">{{ $value }}</dd>
                            </div>
                        </div>
                    @endforeach
                </dl>
            </x-card>

            <div class="grid grid-cols-2 gap-4">
                <div class="rounded-card border border-line bg-surface p-4 shadow-sm">
                    <div class="text-xs font-bold uppercase tracking-wide text-slate-500">Appointments</div>
                    <div class="mt-1 font-display text-2xl font-extrabold text-slate-900">{{ $appointments->count() }}</div>
                    <div class="text-xs text-slate-500">{{ $upcoming->count() }} upcoming</div>
                </div>
                @if ($treatments !== null)
                    <div class="rounded-card border border-line bg-surface p-4 shadow-sm">
                        <div class="text-xs font-bold uppercase tracking-wide text-slate-500">Treatments</div>
                        <div class="mt-1 font-display text-2xl font-extrabold text-slate-900">{{ $treatments->count() }}</div>
                        <div class="text-xs text-slate-500">
                            @if ($treatments->isNotEmpty())
                                last {{ $treatments->first()->treatment_date->format('M j, Y') }}
                            @else
                                none yet
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Right: history --}}
        <div class="space-y-6 xl:col-span-2">
            <x-card title="Appointment History" :subtitle="$appointments->count().' total'" :padding="false">
                @if ($appointments->isEmpty())
                    <x-empty-state icon="calendar" title="No appointments yet" message="Book this patient's first appointment." />
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach ($appointments as $appointment)
                            @php
                                $date = $appointment->appointment_date;
                                [$tag, $color] = $appointment->statusTag();
                            @endphp
                            <li class="flex items-center gap-4 px-4 py-4 sm:px-6">
                                <div class="flex w-14 shrink-0 flex-col items-center rounded-control bg-primary-50 py-1.5 text-primary-700">
                                    <span class="text-[11px] font-extrabold uppercase">{{ $date->format('M') }}</span>
                                    <span class="font-display text-xl font-extrabold leading-none">{{ $date->format('d') }}</span>
                                    <span class="text-[10px] font-bold">{{ $date->format('Y') }}</span>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="font-bold text-slate-800">{{ $appointment->purpose_of_appointment }}</div>
                                    <div class="text-sm text-slate-500">{{ $date->format('g:i A') }} · {{ $appointment->dentist->dentist_name ?? 'No dentist' }}</div>
                                </div>
                                <div class="flex shrink-0 flex-col items-end gap-2 sm:flex-row sm:items-center">
                                    <x-badge :color="$color">{{ $tag }}</x-badge>
                                    <x-appointment-done :appointment="$appointment" />
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-card>

            @if ($treatments !== null)
                <x-card :title="$user->isDentist() ? 'My Treatment Records' : 'Treatment Records'" :subtitle="$treatments->count().($user->isDentist() ? ' done by you' : ' total')" :padding="false">
                    @if ($treatments->isEmpty())
                        <x-empty-state icon="clipboard" title="No treatments recorded" message="Treatments done for this patient will appear here." />
                    @else
                        <ol class="relative space-y-0 px-4 py-5 sm:px-6">
                            @foreach ($treatments as $treatment)
                                <li class="relative flex gap-4 pb-6 last:pb-0">
                                    @unless ($loop->last)
                                        <span class="absolute left-[7px] top-5 h-full w-0.5 bg-slate-200" aria-hidden="true"></span>
                                    @endunless
                                    <span class="relative mt-1 size-4 shrink-0 rounded-full border-4 border-accent-100 bg-accent-500"></span>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-baseline justify-between gap-2">
                                            <div class="font-extrabold text-slate-800">{{ $treatment->treatment_type }}</div>
                                            <div class="text-xs font-bold text-slate-500">{{ $treatment->treatment_date->format('M j, Y') }}</div>
                                        </div>
                                        <p class="mt-1 text-sm text-slate-600">{{ $treatment->treatment_details }}</p>
                                        <p class="mt-1 text-xs text-slate-500">by {{ $treatment->dentist->dentist_name ?? 'Unknown dentist' }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </x-card>
            @endif

            @if ($user->isAdmin())
                <div class="flex flex-wrap items-center justify-between gap-4 rounded-card border border-danger-200 bg-danger-50 px-5 py-4">
                    <div>
                        <div class="font-extrabold text-danger-900">Delete patient</div>
                        <div class="text-sm text-danger-800">Only possible when the patient has no appointments or treatment records.</div>
                    </div>
                    <x-confirm-delete :action="route('patients.destroy', $patient)" :item="$patient->patient_name" />
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
