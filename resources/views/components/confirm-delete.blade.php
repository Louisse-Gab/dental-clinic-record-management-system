{{--
    Trash button that opens a confirmation pop-up, then sends a DELETE request.
    <x-confirm-delete :action="route('patients.destroy', $patient)" :item="$patient->patient_name" />
--}}
@props(['action', 'item' => 'this record'])

<div x-data="{ confirming: false }" class="inline-block">
    <button type="button" x-on:click="confirming = true" class="flex size-9 items-center justify-center rounded-control border border-line bg-surface text-danger-600 hover:border-danger-200 hover:bg-danger-50 hover:text-danger-700" title="Delete" aria-label="Delete {{ $item }}">
        <x-icon name="trash" class="size-[18px]" />
    </button>

    <template x-teleport="body">
        <div x-show="confirming" x-transition.opacity x-on:keydown.escape.window="confirming = false" class="fixed inset-0 z-[60] flex items-center justify-center bg-slate-900/50 p-4" x-cloak>
            <div x-on:click.outside="confirming = false" class="w-full max-w-md rounded-2xl bg-surface p-6 text-left shadow-2xl" role="dialog" aria-modal="true">
                <div class="flex items-start gap-4">
                    <span class="flex size-11 shrink-0 items-center justify-center rounded-full bg-danger-100 text-danger-600">
                        <x-icon name="warning" class="size-6" />
                    </span>
                    <div>
                        <h3 class="font-display text-lg font-extrabold text-slate-900">Delete record?</h3>
                        <p class="mt-1 text-sm text-slate-600">
                            You are about to delete <span class="font-bold text-slate-800">{{ $item }}</span>. This cannot be undone.
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ $action }}" class="mt-6 flex justify-end gap-2">
                    @csrf
                    @method('DELETE')
                    <button type="button" x-on:click="confirming = false" class="rounded-control border border-slate-300 bg-surface px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="rounded-control bg-danger-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-danger-700">Yes, delete</button>
                </form>
            </div>
        </div>
    </template>
</div>
