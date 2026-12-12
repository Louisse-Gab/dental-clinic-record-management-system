{{-- Shared add / edit treatment form. Expects $record, $patients, $dentists, $types, $lockDentist. --}}
<div class="space-y-6">
    <x-card step="1" title="Patient and Dentist">
        <div class="grid gap-5 sm:grid-cols-2">
            <x-form-field label="Patient" name="patient_id" required>
                <x-select id="patient_id" name="patient_id" :options="$patients" :selected="old('patient_id', $record->patient_id)" placeholder="Choose a patient" />
            </x-form-field>

            <x-form-field label="Dentist" name="dentist_id" required :hint="$lockDentist ? ($record->exists ? 'The dentist of a saved record cannot be changed.' : 'Treatments you add are recorded under your name.') : null">
                @if ($lockDentist)
                    <x-input id="dentist_id" type="text" class="block w-full bg-slate-50" :value="$dentists[$record->dentist_id] ?? 'Not linked to a dentist record'" disabled />
                @else
                    <x-select id="dentist_id" name="dentist_id" :options="$dentists" :selected="old('dentist_id', $record->dentist_id)" placeholder="Choose a dentist" />
                @endif
            </x-form-field>
        </div>
    </x-card>

    <x-card step="2" title="Treatment">
        <div class="grid gap-5 sm:grid-cols-2">
            <x-form-field label="Treatment" name="treatment_type" required hint="Pick a suggestion or type your own.">
                <x-combobox name="treatment_type" :options="$types"
                            :value="old('treatment_type', $record->treatment_type)" placeholder="e.g. Oral Prophylaxis" />
            </x-form-field>

            <x-form-field label="Date" name="treatment_date" required>
                <x-input id="treatment_date" name="treatment_date" type="date" class="block w-full" :max="now()->toDateString()"
                         :value="old('treatment_date', $record->treatment_date?->toDateString())" />
            </x-form-field>

            <x-form-field label="Details" name="treatment_details" required class="sm:col-span-2" hint="Teeth involved, findings, materials used, follow-up advice.">
                <x-textarea id="treatment_details" name="treatment_details" rows="5" placeholder="e.g. Class II composite restoration on tooth #36. Follow-up in 6 months.">{{ old('treatment_details', $record->treatment_details) }}</x-textarea>
            </x-form-field>
        </div>
    </x-card>
</div>
