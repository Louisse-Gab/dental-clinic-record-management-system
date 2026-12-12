{{--
    Shown when a list has no records.
    <x-empty-state icon="users" title="No patients yet" message="Add your first patient to get started.">
        <x-link-button href="..." icon="plus">Add Patient</x-link-button>
    </x-empty-state>
--}}
@props(['icon' => 'inbox', 'title' => 'Nothing here yet', 'message' => null])

<div class="flex flex-col items-center justify-center px-6 py-14 text-center">
    <span class="flex size-14 items-center justify-center rounded-2xl bg-primary-50 text-primary-600">
        <x-icon :name="$icon" class="size-7" />
    </span>
    <h3 class="mt-4 font-display text-lg font-extrabold text-slate-800">{{ $title }}</h3>
    @if ($message)
        <p class="mt-1 max-w-sm text-sm text-slate-500">{{ $message }}</p>
    @endif
    @if (trim($slot) !== '')
        <div class="mt-5">{{ $slot }}</div>
    @endif
</div>
