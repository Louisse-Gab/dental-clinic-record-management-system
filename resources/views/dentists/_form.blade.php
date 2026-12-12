{{-- Shared add / edit dentist form. Expects $dentist. The <form> needs enctype="multipart/form-data" for the photo. --}}
@php $linked = (bool) $dentist->user_id; @endphp

<x-card title="Dentist Details" :subtitle="$linked ? 'Linked to the login account @'.$dentist->user->username.'.' : 'This dentist has no login account.'">
    <div class="grid gap-5 sm:grid-cols-2">
        <x-form-field label="Name" name="dentist_name" :required="! $linked" class="sm:col-span-2"
                      :hint="$linked ? 'The name follows the login account. Change it in Users.' : 'Include the title, e.g. Dr. Ana Cruz.'">
            <x-input id="dentist_name" name="dentist_name" type="text" class="block w-full {{ $linked ? 'bg-slate-50' : '' }}"
                     :value="old('dentist_name', $dentist->dentist_name)" placeholder="Dr. Ana Cruz" :disabled="$linked" />
        </x-form-field>

        <x-form-field label="Specialization" name="specialization" required>
            <x-combobox name="specialization" :options="config('clinic.specializations')"
                        :value="old('specialization', $dentist->specialization)" placeholder="e.g. Orthodontics" />
        </x-form-field>

        <x-form-field label="Contact Number" name="contact_information">
            <x-input id="contact_information" name="contact_information" type="tel" class="block w-full"
                     :value="old('contact_information', $dentist->contact_information)" placeholder="0917 123 4567" />
        </x-form-field>
    </div>
</x-card>

<x-card title="Photo" subtitle="Shown on the dentists list and on the dentist's account. JPG, PNG or WEBP, up to 2 MB." class="mt-6">
    <div class="flex flex-col gap-5 sm:flex-row sm:items-center"
         x-data="{ preview: null, remove: {{ old('remove_photo') ? 'true' : 'false' }} }">
        {{-- Current photo / preview of the newly chosen file --}}
        <div class="shrink-0">
            <template x-if="preview">
                <img x-bind:src="preview" alt="New photo preview" class="size-28 rounded-full object-cover ring-4 ring-primary-50">
            </template>
            <div x-show="! preview">
                <div x-show="! remove">
                    <x-avatar :dentist="$dentist->exists ? $dentist : null" class="size-28 text-2xl ring-4 ring-primary-50" />
                </div>
                <div x-show="remove" x-cloak class="flex size-28 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                    <x-icon name="user" class="size-10" />
                </div>
            </div>
        </div>

        <div class="min-w-0 flex-1 space-y-3">
            <x-form-field label="Upload a photo" name="photo">
                <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp"
                       x-on:change="const f = $event.target.files[0]; preview = f ? URL.createObjectURL(f) : null; if (f) remove = false"
                       class="block w-full rounded-control border border-slate-300 bg-surface text-sm text-slate-700 file:mr-3 file:border-0 file:bg-primary-50 file:px-4 file:py-2.5 file:text-sm file:font-bold file:text-primary-700 hover:file:bg-primary-100 focus:outline-none focus:ring-4 focus:ring-primary-100">
            </x-form-field>

            @if ($dentist->photo_path)
                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remove_photo" value="1" x-model="remove"
                           class="rounded border-slate-300 text-danger-600 focus:ring-danger-200">
                    Remove the current photo
                </label>
            @endif
        </div>
    </div>
</x-card>
