{{--
    "Complete Visit" / "Reopen Visit" button for one appointment.
    Shown only to the admin and to the appointment's own dentist, from the appointment day onward.
    <x-appointment-done :appointment="$appointment" />
--}}
@props(['appointment'])

@php $user = auth()->user(); @endphp

@if ($user && $appointment->canBeCompletedBy($user))
    @if ($appointment->isCompleted())
        <form method="POST" action="{{ route('appointments.reopen', $appointment) }}" class="inline">
            @csrf
            @method('PATCH')
            <button type="submit"
                    class="inline-flex h-9 items-center gap-1.5 whitespace-nowrap rounded-control border border-line bg-surface px-3 text-xs font-bold text-slate-600 transition hover:border-slate-300 hover:bg-slate-50 hover:text-slate-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-primary-100"
                    title="Set this visit back to scheduled"
                    aria-label="Reopen the visit of {{ $appointment->patient->patient_name ?? 'this patient' }}">
                <x-icon name="arrow-left" class="size-4" />
                Reopen Visit
            </button>
        </form>
    @else
        <form method="POST" action="{{ route('appointments.complete', $appointment) }}" class="inline">
            @csrf
            @method('PATCH')
            <button type="submit"
                    class="inline-flex h-9 items-center gap-1.5 whitespace-nowrap rounded-control border border-success-200 bg-success-50 px-3 text-xs font-bold text-success-700 transition hover:border-success-300 hover:bg-success-100 hover:text-success-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-success-100"
                    aria-label="Complete the visit of {{ $appointment->patient->patient_name ?? 'this patient' }}">
                <x-icon name="check-circle" class="size-[18px]" />
                Complete Visit
            </button>
        </form>
    @endif
@endif
