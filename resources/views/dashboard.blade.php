<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>

    <x-slot name="header">
        <x-page-header :title="$greeting"
                       :eyebrow="now()->format('l, F j, Y')"
                       :subtitle="$user->portalName()">
            <x-slot name="actions">
                @foreach ($quickActions as $action)
                    @if (Route::has($action['route']))
                        <x-link-button :href="route($action['route'])" icon="plus" :variant="$loop->first ? 'primary' : 'secondary'">{{ $action['label'] }}</x-link-button>
                    @endif
                @endforeach
            </x-slot>
        </x-page-header>
    </x-slot>

    @php
        // A stat with a link and a value above zero (e.g. pending sign-ups) becomes the banner.
        $alert = collect($stats)->first(fn ($s) => isset($s['href']) && $s['value'] > 0);
    @endphp

    <div class="space-y-6 px-4 py-6 sm:px-6 lg:px-8">

        {{-- Needs-attention banner --}}
        @if ($alert)
            <a href="{{ $alert['href'] }}" class="flex flex-wrap items-center gap-4 rounded-card border border-warning-200 bg-warning-50 px-5 py-4 transition hover:bg-warning-100">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-control bg-warning-100 text-warning-700">
                    <x-icon name="warning" class="size-5" />
                </span>
                <div class="min-w-0 flex-1">
                    <div class="font-extrabold text-warning-900">{{ number_format($alert['value']) }} {{ \Illuminate\Support\Str::lower($alert['label']) }} waiting for your review</div>
                    <div class="text-sm text-warning-800">New dentist and employee accounts can't log in until you approve them.</div>
                </div>
                <span class="text-sm font-extrabold text-warning-800">Review &rarr;</span>
            </a>
        @endif

        {{-- Summary cards --}}
        <div class="grid grid-cols-2 gap-3 sm:gap-4 {{ count($stats) > 4 ? 'xl:grid-cols-5' : 'xl:grid-cols-4' }}">
            @foreach ($stats as $stat)
                @php $highlight = isset($stat['href']) && $stat['value'] > 0; @endphp

                @if (isset($stat['href']))
                    <a href="{{ $stat['href'] }}" class="block rounded-card border border-line bg-surface p-4 shadow-sm sm:p-5 transition hover:border-primary-200 hover:shadow-md">
                @else
                    <div class="rounded-card border border-line bg-surface p-4 shadow-sm sm:p-5">
                @endif
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-xs font-bold text-slate-600 sm:text-sm">{{ $stat['label'] }}</span>
                        <span class="flex size-9 shrink-0 items-center sm:size-10 justify-center rounded-control {{ $highlight ? 'bg-warning-100 text-warning-700' : 'bg-primary-50 text-primary-700' }}">
                            <x-icon :name="$stat['icon']" class="size-5" />
                        </span>
                    </div>
                    <div class="mt-4 font-display text-[2rem] font-extrabold leading-none text-slate-900">{{ number_format($stat['value']) }}</div>
                @if (isset($stat['href']))
                    </a>
                @else
                    </div>
                @endif
            @endforeach
        </div>

        <div class="grid grid-cols-1 gap-6 {{ $user->isAdmin() ? 'xl:grid-cols-3' : '' }}">
            {{-- Upcoming appointments --}}
            <x-card :title="$user->isDentist() ? 'My Upcoming Appointments' : 'Upcoming Appointments'" :padding="false" class="{{ $user->isAdmin() ? 'xl:col-span-2' : '' }}">
                @if (Route::has('appointments.index'))
                    <x-slot name="actions">
                        <a href="{{ route('appointments.index') }}" class="text-sm font-bold text-primary-700 hover:text-primary-900">View all</a>
                    </x-slot>
                @endif

                @if ($upcoming->isEmpty())
                    <x-empty-state icon="calendar" title="No upcoming appointments" message="Scheduled appointments will appear here." />
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach ($upcoming as $appointment)
                            <li class="flex items-center gap-4 px-4 py-4 sm:px-6">
                                <div class="flex w-14 shrink-0 flex-col items-center rounded-control bg-primary-50 py-1.5 text-primary-700">
                                    <span class="text-[11px] font-extrabold uppercase">{{ $appointment->appointment_date->format('M') }}</span>
                                    <span class="font-display text-xl font-extrabold leading-none">{{ $appointment->appointment_date->format('d') }}</span>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="truncate font-extrabold text-slate-800">{{ $appointment->patient->patient_name ?? 'Unknown patient' }}</div>
                                    <div class="truncate text-sm text-slate-500">
                                        {{ $appointment->purpose_of_appointment }}
                                        @if ($appointment->dentist)
                                            · {{ $appointment->dentist->dentist_name }}
                                        @endif
                                    </div>
                                </div>
                                <div class="hidden text-sm font-bold text-slate-700 sm:block">{{ $appointment->appointment_date->format('g:i A') }}</div>
                                @php [$tag, $color] = $appointment->statusTag(); @endphp
                                <div class="flex shrink-0 flex-col items-end gap-2 sm:flex-row sm:items-center">
                                    <x-badge :color="$color">{{ $tag }}</x-badge>
                                    <x-appointment-done :appointment="$appointment" />
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-card>

            {{-- Recent activity (admin only) --}}
            @if ($user->isAdmin())
                <x-card title="Recent Activity" :padding="false">
                    @if (Route::has('logs.index'))
                        <x-slot name="actions">
                            <a href="{{ route('logs.index') }}" class="text-sm font-bold text-primary-700 hover:text-primary-900">View all</a>
                        </x-slot>
                    @endif

                    @if ($recentLogs->isEmpty())
                        <x-empty-state icon="list" title="No activity yet" />
                    @else
                        <ol class="space-y-4 px-4 py-5 sm:px-6">
                            @foreach ($recentLogs as $log)
                                <li class="flex items-start gap-3">
                                    <span class="mt-1.5 size-2 shrink-0 rounded-full bg-accent-500"></span>
                                    <div class="min-w-0 flex-1">
                                        <div class="text-sm text-slate-700"><span class="font-extrabold">{{ $log->user->name ?? 'Deleted user' }}</span> · {{ $log->action }}</div>
                                        <div class="text-xs text-slate-500">{{ $log->date_time->diffForHumans() }}</div>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </x-card>
            @endif
        </div>
    </div>
</x-app-layout>
