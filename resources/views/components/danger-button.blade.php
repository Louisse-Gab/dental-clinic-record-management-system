{{-- Danger button. <x-danger-button>Delete</x-danger-button> --}}
<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center gap-2 rounded-control border border-transparent bg-danger-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-danger-700 focus:outline-none focus:ring-4 focus:ring-danger-300 active:bg-danger-800 disabled:opacity-50']) }}>
    {{ $slot }}
</button>
