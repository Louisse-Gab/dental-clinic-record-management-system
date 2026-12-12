{{-- Secondary button. <x-secondary-button>Cancel</x-secondary-button> --}}
<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center gap-2 rounded-control border border-slate-300 bg-surface px-4 py-2.5 text-sm font-bold text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-primary-100 disabled:opacity-50']) }}>
    {{ $slot }}
</button>
