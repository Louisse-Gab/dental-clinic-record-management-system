{{--
    View / Edit / Delete buttons for a table row. Pass only the URLs the user is allowed to use.
    <x-table-actions
        :view="route('patients.show', $patient)"
        :edit="route('patients.edit', $patient)"
        :delete="route('patients.destroy', $patient)"
        :item="$patient->patient_name" />
--}}
@props(['view' => null, 'edit' => null, 'delete' => null, 'item' => 'this record'])

<div class="flex items-center justify-end gap-1.5">
    @if ($view)
        <a href="{{ $view }}" class="flex size-9 items-center justify-center rounded-control border border-line bg-surface text-slate-600 hover:border-primary-200 hover:bg-primary-50 hover:text-primary-700" title="View" aria-label="View {{ $item }}">
            <x-icon name="eye" class="size-[18px]" />
        </a>
    @endif
    @if ($edit)
        <a href="{{ $edit }}" class="flex size-9 items-center justify-center rounded-control border border-line bg-surface text-slate-600 hover:border-primary-200 hover:bg-primary-50 hover:text-primary-700" title="Edit" aria-label="Edit {{ $item }}">
            <x-icon name="pencil" class="size-[18px]" />
        </a>
    @endif
    @if ($delete)
        <x-confirm-delete :action="$delete" :item="$item" />
    @endif
</div>
