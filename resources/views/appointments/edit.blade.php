<x-app-layout>
    @php $back = \App\Support\BackLink::resolve(route('appointments.index'), 'Appointments'); @endphp

    <x-slot name="title">Edit Appointment</x-slot>

    <x-slot name="header">
        <x-page-header title="Edit Appointment" :subtitle="($appointment->patient->patient_name ?? 'Patient').' · '.$appointment->appointment_date->format('l, F j, Y g:i A')">
            <x-slot name="actions">
                <x-link-button :href="$back['url']" variant="secondary" icon="arrow-left">Back to {{ $back['label'] }}</x-link-button>
            </x-slot>
        </x-page-header>
    </x-slot>

    <form method="POST" action="{{ route('appointments.update', $appointment) }}" class="mx-auto max-w-4xl px-4 py-6 sm:px-6 lg:px-8" novalidate>
        @csrf
        <input type="hidden" name="_back" value="{{ $back['url'] }}">
        @method('PUT')

        @include('appointments._form')

        <div class="mt-6 flex justify-end gap-2">
            <x-link-button :href="$back['url']" variant="secondary">Cancel</x-link-button>
            <x-button>
                <x-icon name="check" class="size-4" />
                Save Changes
            </x-button>
        </div>
    </form>
</x-app-layout>
