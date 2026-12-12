{{-- Primary button (submit by default). <x-button>Save</x-button> --}}
<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center gap-2 rounded-control border border-transparent bg-primary-700 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-primary-800 focus:outline-none focus:ring-4 focus:ring-primary-300 active:bg-primary-900 disabled:opacity-50']) }}>
    {{ $slot }}
</button>
