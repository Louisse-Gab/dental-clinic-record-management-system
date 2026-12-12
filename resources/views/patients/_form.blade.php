{{-- Shared add / edit patient form. Expects $patient (Patient) and $genders. --}}
<div class="space-y-6">
    <x-card step="1" title="Personal Information">
        <div class="grid gap-5 sm:grid-cols-2">
            <x-form-field label="Full Name" name="patient_name" required class="sm:col-span-2">
                <x-input id="patient_name" name="patient_name" type="text" class="block w-full" :value="old('patient_name', $patient->patient_name)" placeholder="Juan Dela Cruz" autofocus />
            </x-form-field>

            <x-form-field label="Date of Birth" name="date_of_birth" required>
                <x-input id="date_of_birth" name="date_of_birth" type="date" class="block w-full" :max="now()->toDateString()"
                         :value="old('date_of_birth', $patient->date_of_birth?->toDateString())" />
            </x-form-field>

            <x-form-field label="Gender" name="gender" required>
                <x-select id="gender" name="gender" :options="array_combine($genders, $genders)" :selected="old('gender', $patient->gender)" placeholder="Select gender" />
            </x-form-field>
        </div>
    </x-card>

    <x-card step="2" title="Contact Details" subtitle="Optional, but helps the clinic reach the patient.">
        <div class="grid gap-5 sm:grid-cols-2">
            <x-form-field label="Contact Number" name="contact_information" hint="e.g. 0917 123 4567">
                <x-input id="contact_information" name="contact_information" type="tel" class="block w-full" :value="old('contact_information', $patient->contact_information)" placeholder="0917 123 4567" />
            </x-form-field>

            <x-form-field label="Address" name="address" class="sm:col-span-2">
                <x-textarea id="address" name="address" rows="3" placeholder="House no., street, barangay, city">{{ old('address', $patient->address) }}</x-textarea>
            </x-form-field>
        </div>
    </x-card>
</div>
