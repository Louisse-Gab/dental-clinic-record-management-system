{{-- Shared add / edit appointment form. Expects $appointment, $patients, $dentists. --}}
<div class="space-y-6">
    <x-card step="1" title="Patient and Dentist">
        <div class="grid gap-5 sm:grid-cols-2">
            <x-form-field label="Patient" name="patient_id" required>
                <x-select id="patient_id" name="patient_id" :options="$patients" :selected="old('patient_id', $appointment->patient_id)" placeholder="Choose a patient" />
                @if ($patients->isEmpty())
                    <p class="mt-1.5 text-xs text-warning-800">No patients yet. <a href="{{ route('patients.create') }}" class="font-bold underline">Add a patient first</a>.</p>
                @endif
            </x-form-field>

            <x-form-field label="Dentist" name="dentist_id" required>
                <x-select id="dentist_id" name="dentist_id" :options="$dentists" :selected="old('dentist_id', $appointment->dentist_id)" placeholder="Choose a dentist" />
            </x-form-field>
        </div>
    </x-card>

    <x-card step="2" title="Schedule" subtitle="Clinic hours are 8:00 AM to 6:00 PM. A dentist can't be booked twice within 30 minutes.">
        <div class="grid gap-5 sm:grid-cols-2">
            <x-form-field label="Date and Time" name="appointment_date" required>
                <x-input id="appointment_date" name="appointment_date" type="datetime-local" step="900" class="block w-full"
                         :min="$appointment->exists ? null : now()->startOfDay()->format('Y-m-d\TH:i')"
                         :value="old('appointment_date', $appointment->appointment_date?->format('Y-m-d\TH:i'))" />
            </x-form-field>

            <x-form-field label="Purpose of Appointment" name="purpose_of_appointment" required class="sm:col-span-2">
                <x-textarea id="purpose_of_appointment" name="purpose_of_appointment" rows="3" placeholder="e.g. Dental check-up and cleaning">{{ old('purpose_of_appointment', $appointment->purpose_of_appointment) }}</x-textarea>
            </x-form-field>
        </div>
    </x-card>
</div>
